<?php 

class xApi extends XBlog\Api\XBlogApi {
    public static function init($q) {
        static::$State['code'] = 200;
        return self::getArticle($q);
    }

    private static function getArticle($q) {
        if (!isset($q['params']["page_name"]) && !isset($q['query']['id'])) {
            static::$State['code'] = 400;
            return [
                'status' => 'error',
                'msg' => '缺少参数'
            ];
        };

        global $DB;

        $queryKey = !isset($q['query']['id']) ? "title" : "id";
        $queryValue = $q['params']["page_name"];

        try {
            $d = $DB->query('article', ['id', 'title', 'content', 'description'])->where($queryKey, $queryValue)->exe();
        }
        catch (\Exception $e) {
            static::$State['code'] = 500;
            return [
                'status' => 'error',
                'msg' => '数据库错误'
            ];
        }
        return $d[0] ?? [];
    }
}