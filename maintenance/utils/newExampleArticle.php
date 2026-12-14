<?php

function newExampleArticle(\XBlog\DB\Sql &$DB, $username) {
    $articleCount = $DB->query('article', \XBlog\DB\Sql::COUNT, as:'article_count')->exe();

    if ($articleCount[0]['article_count'] !== 0) {
        echo "Article already exists\n";
        return false;
    }

    try {
        $time = date('Y-m-d H:i:s');
        $DB->add('article', [
            'title' => 'Hello World',
            'content' => 'Your first article.',
            'lenght' => strlen('Your first article.'),
            'author' => $username,
            'created_at' => $time,
            'updated_at' => $time,
        ])->exe();
        echo "Article created\n";
        return true;
    }
    catch (\Exception $e) {
        echo "Error creating article: " . $e->getMessage() . "\n";
        return false;
    }

}