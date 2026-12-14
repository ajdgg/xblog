<?php 

class delArticle extends XBlog\Api\XBlogApi {
    public static function init($q) {
        static::$State['method'] = 'POST';
        return self::delArticle($q);
    }

    private static function delArticle($q) {
        global $A_SESSION;

        if (!$A_SESSION->getUserLoginState()) {
            static::$State['code'] = 401;
            return [
                'status' => 'error',
                'message' => '用户未登录'
            ];
        }
    }
}