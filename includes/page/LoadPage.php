<?php
namespace XBlog\Page;

$r = new \XBlog\Page\PageRouter();

global $serverRouter;
include_once "$serverRouter/router/Router.php";

class LoadPage extends \XBlog\Core\Router {
    public function run($httpdata) {
        echo '<!DOCTYPE html><html lang="en">';

        $content = $this->pageContent($httpdata);

        echo "<head>";
        global $page_title;
        echo <<<HTML
        <title>$page_title</title>
        <meta name='viewport' content='width=device-width, initial-scale=1'>
        <script>
            const savedTheme = localStorage.getItem('theme') || null;
            const systemTheme = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
            if (savedTheme) {
                document.documentElement.dataset.theme = savedTheme === 'system' ? systemTheme : savedTheme;
            }
            else {
                localStorage.setItem('theme', 'system');
                document.documentElement.dataset.theme = systemTheme;
            }
            document.documentElement.dataset.vtheme = localStorage.getItem('theme');
        </script>
        HTML;

        global $xenv;
        $envdata = [];
        foreach ($xenv as $value) {
            if (isset($GLOBALS[$value])) {
                $envdata[$value] = $GLOBALS[$value];
            }
        }
        $env = json_encode($envdata);

        echo <<<HTML
        <script>window.\$awajie = $env;</script>
        HTML;

        $this->assets($httpdata['path']);

        echo <<<HTML
        </head><body>
        HTML;

        echo $content;

        echo <<<HTML
        </body></html>
        HTML;
    }

    public function pageContent($httpdata) {
        global $blade;
        $content = '';

        $router = parent::routeMatching(\XBlog\Page\PageRouter::route(), $httpdata['path']);

        if (!$router['p'] || !is_callable($router['fn'])) {
            return $blade->run('error', ['error' => '页面不存在']);
        }

        global $serverRouter;
        include_once "$serverRouter/includes/InitMdE.php";

        $httpdata['params'] = $router['params'] ?? [];
        try {
            $content = $router['fn']($httpdata);
        }
        catch (\Exception $e) {
            $content = $blade->run('error', ['error' => $e->getMessage()]);
        }

        return $content;
    }

    public function assets($path) {
        global $dev;
        echo $dev ?  "<script type='module' src='http://localhost:5173/@vite/client'></script>" : '';
        global $serverRouter, $server, $viteServer;

        $viteServer = isset($viteServer) ? $viteServer : 'http://localhost:5173';

        $path = $dev ? $viteServer : "$server/dist/";


        if (!$dev) {
            $skinc = file_get_contents("$serverRouter/dist/.vite/manifest.json");
            $skinConfig = json_decode($skinc, true);
        }

        global $vitef;
        foreach ($vitef as $value) {
            $assetspath = $dev ? 
            $value['path'] :
                ($value['type'] !== 'js-url' && $value['type'] !== 'css-url' ? $skinConfig[$value['path']]['file'] : '')
            ;
            switch ($value['type']) {
                case 'css':
                    echo "<link rel='stylesheet' href='$path$assetspath'>";
                    break;
                case 'js':
                    echo "<script type='module' src='$path$assetspath'></script>";
                    break;
                case 'js-url':
                    echo "<script src='" . $value['path'] . "'></script>";
                    break;
            }

        }
    }
    
}