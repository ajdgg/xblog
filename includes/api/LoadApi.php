<?php
namespace XBlog\Api;

class LoadApi extends \XBlog\Core\Router {
    public function run($httpdata) {
        $apiDir = \XBlog\Api\GetApiDirectoryFilePath::getApiDirectoryFilePath();

        $router = parent::routeMatching($apiDir, $httpdata['path']);

        if (!$router['p']) {
            http_response_code(404);
            return [
                'code' => 404,
                'data' => ['error' => 'Not Found']
            ];
        }

        include_once $router['path'];

        if (!class_exists($router['name']) && !class_exists('xApi')) {
            return [
                'code' => 404,
                'message' => 'Not Found'
            ];
        }

        $fun_str = class_exists($router['name']) ? $router['name'] : 'xApi';

        $httpdata['params'] = $router['params'] ?? [];

        $apidata = [$fun_str, 'exe']($httpdata);

        // 判断请求方法是否匹配
        if ($httpdata['REQUEST_METHOD'] !== $apidata['method']) {
            http_response_code(405);
            $apidata['code'] = 405;
            $apidata['data'] = ['error' => 'Method Not Allowed'];
        }

        return [
            'code' => $apidata['code'],
            'data' => $apidata['data']
        ];
    }
    

}
