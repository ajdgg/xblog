<?php
namespace XBlog\Api;

class XBlogApi {
    public static $State = [
        'code' => 2010,
        'method' => 'GET',
    ];

    public static function init($q) {
        return [];
    }

    public static function exe($q) {
        $data = static::init($q);
        return [
            ...self::$State,
            'data' => $data,
        ];
    }
}
