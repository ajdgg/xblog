<?php
namespace XBlog\Page;

class Article {
    public static function doesTheArticleExist($articleName, $id = false) {
        global $DB;
        $articleName = $DB->query('article', 'id')->where((!$id ? 'title' : 'id'), $articleName)->exe();
        return $articleName !== [];
    }
}