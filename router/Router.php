<?php

use \XBlog\Page\PageRouter;


PageRouter::add('/', function() {
    global $blade, $footerList;
    $doc = \XBlog\Api\Request::api('/api/article/getArticleList?len=5');
    $doc = $doc['data']['list'];
    PageRouter::setSEO([
        ['name' => 'keywords', 'content' => "小杰 珩屿 小杰和珩屿 小杰和珩屿的网站 小杰珩屿 小杰和珩屿的博客 awajie awesomeajie 顶呱呱的阿杰"],
        ['property' => 'og:description', 'content' => "小杰和珩屿的朋友们"],
    ]);
    return $blade->run('index', [
        'doc' => $doc, 
        'footerList' => $footerList ?? []
    ]);
});

PageRouter::add('/error', function() {
    global $blade;
    return $blade->run('error');
});

PageRouter::add('/friends', function($data) {
    global $blade;
    PageRouter::setSEO([
        ['name' => 'keywords', 'content' => "小杰 珩屿 小杰和珩屿 小杰和珩屿的网站 小杰珩屿 小杰和珩屿的博客 awajie awesomeajie 顶呱呱的阿杰"],
        ['property' => 'og:description', 'content' => "欢迎来到小杰和珩屿的网站，愿这个网站能帮助到你，Welcome to my website"],
    ]);
    return $blade->run('friends');
});

PageRouter::add('/doc/[id]', function($data) {
    global $blade, $Parsedown, $purifier;

    $doc = \XBlog\Api\Request::api('/api/article/getArticle/' . $data['params']['id']);
    if ($doc['data'] === []) {
        return $blade->run('pageguide', ['id' => $data['params']['id']]);
    }
    PageRouter::setSEO([
        ['name' => 'keywords', 'content' => $doc['data']['title']],
        ['property' => 'og:description', 'content' => $doc['data']['description']],
    ]);
    $doc['data']['content'] = $Parsedown->text($doc['data']['content']);
    $doc['data']['content'] = $purifier->purify($doc['data']['content']);;
    return $blade->run('doc', ['doc' => $doc]);
});

PageRouter::add('/edit/[docid]', function($data) {
    global $blade, $A_SESSION;
    if (!$A_SESSION->getUserLoginState()) {
        return $blade->run('error', ['error' => '401']);
    }

    $k = \XBlog\Page\Article::doesTheArticleExist($data['params']['docid']);

    $content = '';
    if ($k) {
        $content = \XBlog\Api\Request::api('/api/article/getArticle/' . $data['params']['docid']);
        $content = $content['data']['content'];
    }
    return $blade->run('edit', ['data' => $data, 'state' => ($k ? '更新' : '新建'), 'content' => $content]);
});

PageRouter::add('/login', function() {
    global $blade;
    return $blade->run('login');
});