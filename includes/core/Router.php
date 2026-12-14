<?php
namespace XBlog\Core;

class Router {
    protected function routeMatching($RouterObj, $path) {
        foreach ($RouterObj as $RouterConfig) {
            $exp = $RouterConfig['router'];
            if (preg_match("#$exp$#", $path)) {
                preg_match_all("#$exp#", $path, $matches);
                $params = $this->urlData($RouterConfig['l'], $matches[1] ?? []);
                return [
                    'p' => true,
                    'params' => $params,
                    ...$RouterConfig
                ];
            }
        }

        return [
            'p' => false
        ];
    }

    protected function urlData($keyArray, $urlValueArray): Array {

        if (!isset($keyArray) || !isset($urlValueArray)) {
            return [];
        }

        $data = [];
        foreach ($keyArray as $key => $value) {
            $data[$value] = isset($urlValueArray[$key]) ? urldecode($urlValueArray[$key]) : '';
        }
        return $data;
    }
}