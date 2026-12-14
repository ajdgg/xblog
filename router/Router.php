<?php

use \XBlog\Page\PageRouter;


PageRouter::add('/', function() {
    global $blade, $footerList;
    $doc = \XBlog\Api\Request::api('/api/article/getArticleList?len=5');
    $doc = $doc['data']['list'];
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
    return $blade->run('friends');
});

PageRouter::add('/doc/[id]', function($data) {
    global $blade, $Parsedown, $purifier;

    $doc = \XBlog\Api\Request::api('/api/article/getArticle/' . $data['params']['id']);
    if ($doc['data'] === []) {
        return $blade->run('pageguide', ['id' => $data['params']['id']]);
    }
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