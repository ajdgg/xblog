<?php 

class verifyLogin extends XBlog\Api\XBlogApi {
    public static function init($q) {
        return self::verifyLogin();
    }

    public static function verifyLogin() {
        global $A_SESSION;
        return [
            'isLogin' => $A_SESSION->getUserLoginState()
        ];
    }
}