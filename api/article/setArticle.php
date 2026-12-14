<?php

class setArticle extends XBlog\Api\XBlogApi {
    public static function init($q) {
        static::$State['method'] = 'POST';

        global $A_SESSION;

        if (!$A_SESSION->getUserLoginState()) {
            static::$State['code'] = 401;
            return [
                'status' => 'error',
                'message' => '用户未登录'
            ];
        }

        $postData = $q['post'];

        if (
            !isset($postData['title'])   || 
            !isset($postData['content']) ||
            !isset($postData['cf-turnstile-response'])
        ) {
            static::$State['code'] = 400;
            return [
                'status' => 'error',
                'message' => '缺少必要参数'
            ];
        }

        $cfTurnstileResponse = $postData["cf-turnstile-response"];

        global $privateTurnstileKey;
        $cf = XBlog\cloudflare\Turnstile::validateTurnstile($cfTurnstileResponse, $privateTurnstileKey);

        if (!$cf['success']) {
            static::$State['code'] = 403;
            return ['error' => 'Invalid captcha'];
        }

        global $DB;

        $doesItExist = $DB->query("article", 'id')->where('title', $postData['title'])->exe();

        return $doesItExist !== [] ? static::updateArticle($postData) : static::createArticle($postData);
    }

    private static function createArticle($postData): array {
        global $DB, $A_SESSION;

        $articleData = [
            'title'   => $postData['title'],
            'content' => $postData['content'],
            'description' => static::rexDescription($postData['content']),
            'author'  => $A_SESSION->user->getUserName(),
            'length' => mb_strlen($postData['content'], 'UTF-8'),
            'created_at' => $postData['created_at'] ?? date('Y-m-d H:i:s'),
            'updated_at' => $postData['updated_at'] ?? date('Y-m-d H:i:s'),
        ];

        $articleId = 0;
        try {
            // 写入文章获取写入文章在数据库中的id
            $DB->add('article', $articleData)->exe();
            $articleData = $DB->query('article', ['id', 'title'])->where('title', $articleData['title'])->exe();
            $articleId = $articleData[0]['id'];
        } 
        catch (\Exception $e) {
            static::$State['code'] = 500;
            return [
                'status' => 'error',
                'message' => '写入文章失败'
            ];
        }

        if (!$articleId) {
            static::$State['code'] = 500;
            return [
                'status' => 'error',
                'message' => '写入文章失败'
            ];
        }


        // 写入文章标签, 如果有的话
        if (isset($postData['tags']) && \is_array($postData['tags'])) {
            $tags = self::AddArticleTag($postData['tags']);

            $articleTagsData = [];
            foreach ($tags as $tag) {
                $articleTagsData['article_id'][] = $articleId;
                $articleTagsData['tag_id'][] = $tag['id'];
            }

            try {
                $DB->add('article_tags', $articleTagsData)->exe();
            }
            catch (\Exception $e) {
                static::$State['code'] = 500;
                return [
                    'status' => 'error',
                    'message' => '写入文章标签失败'
                ];
            }
        }

        static::$State['code'] = 200;
        return [
            'status' => '',
            'message' => '文章添加成功',
        ];
    }

    private static function updateArticle($postData): array {
        global $DB, $A_SESSION;
        $articleData = [
            'content' => $postData['content'],
            'description' => static::rexDescription($postData['content']),
            'updated_at' => date('Y-m-d H:i:s'),
            'length' => mb_strlen($postData['content'], 'UTF-8'),
        ];

        $DB->update('article', $articleData)->where('title', $postData['title'])->exe();
        $articleData = $DB->query('article', ['id', 'title'])->where('title', $postData['title'])->exe();
        $articleId = $articleData[0]['id'];

        $tg = $DB->query('article_tags')->where('article_id', $articleId)->exe();

        if (isset($postData['tags']) && \is_array($postData['tags'])) {
            $tags = self::AddArticleTag($postData['tags']);
            $notAddedTag = static::lTag($tags, 'id', $tg, 'tag_id');
            $notDelTag = static::lTag($tg, 'tag_id', $tags, 'id');

            $articleTagsData = [];

            try {
                // 添加
                if (count($notAddedTag) > 0) {
                    foreach ($notAddedTag as $tag) {
                        $articleTagsData['article_id'][] = $articleId;
                        $articleTagsData['tag_id'][] = $tag['id'];
                    }
                    $DB->add('article_tags', $articleTagsData)->exe();
                }

                // 删除
                if (count($notDelTag) > 0) {
                    foreach ($notDelTag as $tag) {
                        $DB->del('article_tags')->where('article_id', $articleId)->andWhere('tag_id', $tag['tag_id'])->exe();
                    }
                }
            }
            catch (\Exception $e) {
                return [
                    'status' => 'error',
                    'message' => '写入文章标签失败'
                ];
            }
        }

        return [
            'status' => '',
            'message' => '文章修改成功',
        ];
    }

    private static function rexDescription(string $text): string {
        $pattern = '/<!--\s*{{\s*description:(.*?)}}\s*-->/su';

        if (preg_match($pattern, $text, $matches)) {
            $description = trim($matches[1]); 
            
            return $description;
        }
        
        return static::getSummaryOptimized($text);
    }

    private static function lTag(array $tagList, string $tagIdKey, array $tgList, string $tgIdKey): array
    {
        if (empty($tagList) || empty($tgList)) {
            return [];
        }

        $existTagIds = array_flip(array_column($tgList, $tgIdKey));

        $k = [];
        foreach ($tagList as $value) {
            $id = $value[$tagIdKey] ?? null;
            if ($id !== null && !isset($existTagIds[$id])) {
                $k[] = $value;
            }
        }

        return $k;
    }

    public static function testd($text) {
        return static::rexDescription($text);
    }


    private static function getSummaryOptimized($markdown, $length = 500) {
        $text = preg_replace('/<!--.*?-->\s*\n?/s', '', $markdown);
        $extracted = '';
        $S = "INIT";
        $ex = explode("\n", $text);
        $i = 0;
        foreach ($ex as $line) {
            if ($i > 5) break;
            if ($line === '' || $line === ' ') continue;

            if (preg_match('/^#/', $line, $a)) {
                if ($extracted !== '') {
                    break;
                }
                if ($S === 'GIB') {
                    break;
                }

                $S = 'GIB';
                continue;
            }

            $extracted .= "$line\n";
            $i++;
        }
        return trim($extracted);
    }


    /**
     * 向数据库中写入没有的标签，并返回所有标签的数据库id和name
     * 
     * @param array $tagNameList
     * @throws Exception
     * @return array
     */
    private static function AddArticleTag(array $tagNameList) {
        if (!\is_array($tagNameList)) throw new \Exception('传参错误');

        if (\count($tagNameList) === 0) return [];

        global $DB;
        $tagList = [];
        try {
            $existingTags = $DB->query('tags')
                ->where('name', $tagNameList, 'IN')
                ->exe();

            $tagList = $existingTags;
            $noExistingTagsNameList = [];

            $existingTagsNameList = array_column($existingTags, 'name');
            foreach ($tagNameList as $tagName) {
                if (!in_array($tagName, $existingTagsNameList)) {
                    $noExistingTagsNameList[] = $tagName;
                }
            }

            if (\count($noExistingTagsNameList) > 0) {
                foreach ($noExistingTagsNameList as $tag) {
                    $DB ->add('tags', ['name' => $tag])->exe();
                    $d = $DB ->query('tags')->where('name', $tag)->exe();
                    $tagList[] =$d[0];
                }
            }

        } catch (\Exception $e) {
            throw new \Exception('插入tag错误');
        }
        return $tagList;
    }
}