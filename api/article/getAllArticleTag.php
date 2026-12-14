<?php

use XBlog\Api\XBlogApi;

class GetAllArticleTag extends XBlog\Api\XBlogApi {
    public static function init($q) {
        global $DB;
        $allTags = $DB->query('tags')->exe();
        return $allTags;
    }
}