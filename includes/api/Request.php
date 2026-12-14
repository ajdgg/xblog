<?php
namespace XBlog\Api;

class Request {
    public static function api($path) {
        $url = parse_url($path);
        parse_str($url['query'] ?? '', $query);
        $httpdata = [
            'path' => $url['path'],
            'query' => $query,
        ];
        $httpdata['REQUEST_METHOD'] = "GET";
        return (new \XBlog\Api\LoadApi())->run($httpdata);
    }
}