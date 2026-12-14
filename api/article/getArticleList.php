<?php

class getArticleList extends XBlog\Api\XBlogApi {
    public static function init($q) {
        return self::getArticleList($q);
    }

    private static function getArticleList($q) {

        $index = $q['query']['index'] ?? 0;
        $len = $q['query']['len'] ?? 10;
        global $DB;

        try {
            if ($index == 0) {
                $aindex = $DB
                    ->query('article', \XBlog\DB\Sql::COUNT,'aindex')
                    ->exe();
            }
            $datas = $DB
                ->query('article',
                [
                    'id',
                    'title',
                    'author',
                    'created_at',
                    'description'
                ])
                ->where('is_it_deleted', 1, '<>')
                ->orderBy(['id', 'DESC'])
                ->limit($len)
                ->offset($index)
                ->exe();
        }
        catch (Exception $e) {
            static::$State['code'] = 500;
            return [
                'status' => 'error',
                'msg' => '服务器错误',
                'error' => $e->getMessage()
            ];
        }

        static::$State['code'] = 200;
        return [
            'list' => $datas,
            'aindex' => $aindex[0]['aindex'] ?? 0
        ];

        // return [
        //     'articles' => $articles,
        //     'index' => $index,
        //     'len' => $len,
        //     'count' => count($articles),
        // ];
    }
}