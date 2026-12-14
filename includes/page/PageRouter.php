<?php
namespace XBlog\Page;

class PageRouter {
    private static $pages = [];

    private static $RE = [];

    public static function add(string $path, callable $callback, $r=false) {
        preg_match_all('/\[([^]]+)\]/', $path, $urlDataKey);
        $re_router = preg_replace('/\[([^]]+)\]/', '([^\/]*)', $path);
        static::$pages[] = [
            "fn" => $callback,
            // 'url' => $file_path,
            'router' => $re_router,
            'l' => $urlDataKey[1],
            // 'path' => $d->getRealPath(),
        ];
    }

    public static function REDIRECT($path) {
        $url = parse_url($path);
        parse_str($url['query'] ?? '', $query);
        $httpData = [
            'path' => $url['path'],
            'query' => $query,
        ];
        return (new \XBlog\Page\LoadPage())->pageContent($httpData);
    }

    public static function setSEO($seolist) {
        
        foreach ($seolist as $p) {
            if (!\is_array($p)) {
                continue;
            }

            $mate = "<meta ";
            foreach ($p as $k => $v) {
                $mate .= "$k='$v' ";
            }
            $mate .= ">";
            echo $mate;
        }
    }

    public static function route() {
        return static::$pages;
    }
}