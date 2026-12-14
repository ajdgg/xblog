<?php
namespace XBlog;

class LoadRouter {
    public function run() {
        $uri = parse_url($_SERVER['REQUEST_URI']);

        str_starts_with($uri['path'], '/index.php') ? $uri['path'] = str_replace('/index.php', '', $uri['path']) : null;
        $httpdata = [];
        $httpdata['path'] = $uri['path'] === '/' ? $uri['path'] : preg_replace('/\/$/', '', $uri['path']);
        $httpdata['query'] = $_GET;
        $httpdata['post'] = $_POST;
        $httpdata['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'];

        $types = $this->path($uri['path']);
        switch ($types) {
            case "API":
                \XBlog\Core\Header::header("API");
                echo json_encode((new \XBlog\Api\LoadApi())->run($httpdata));
                break;
            case "PAGE":
                (new \XBlog\Page\LoadPage())->run($httpdata);
                break;

        }
    }

    private function path($UrlPath) {
        if (str_starts_with($UrlPath, '/api/')) return "API";
        
        // if (str_starts_with($UrlPath, '/load/')) return "LOAD";
        
        return "PAGE";
    }
}