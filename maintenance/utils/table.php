<?php 
namespace XBlog\MainTenance;

$tableRow = [
    // 用户表
    'users' => [
        'id' => 'SERIAL PRIMARY KEY',
        'username' => 'VARCHAR(50) UNIQUE',
        'password' => 'VARCHAR(255)',
        'email' => 'VARCHAR(255)',
        'status' => 'SMALLINT NOT NULL DEFAULT 1'
    ],
    // 文章表
    'article' => [
        'id' => 'SERIAL PRIMARY KEY',
        'title' => 'VARCHAR(255) NOT NULL UNIQUE',
        'content' => 'TEXT NOT NULL',
        'description' => 'TEXT NOT NULL',
        'author' => 'VARCHAR(50) NOT NULL',
        'length' => 'INT NOT NULL',
        'created_at' => 'TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
        'is_it_deleted' => 'SMALLINT NOT NULL DEFAULT 0',
    ],
    // 标签表
    'tags' => [
        'id' => 'SERIAL PRIMARY KEY',
        'name' => 'TEXT NOT NULL UNIQUE',
    ],
    // 文章对应标签表
    'article_tags' => [
        'article_id' => 'INTEGER NOT NULL',
        'tag_id' => 'INTEGER NOT NULL, PRIMARY KEY (article_id, tag_id),
        FOREIGN KEY (article_id) REFERENCES article(id) ON DELETE CASCADE,
        FOREIGN KEY (tag_id) REFERENCES tags(id) ON DELETE CASCADE'
    ],
    // 日志表
    'logs' => [
        'id' => 'SERIAL PRIMARY KEY',
        'level' => 'INTEGER NOT NULL',
        'channel' => 'TEXT NOT NULL',
        'message' => 'TEXT NOT NULL',
        'content' => 'TEXT NOT NULL',
        'time' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ],
    // 权限表
    'groups' => [
        'user_id' => 'INTEGER NOT NULL',
        'permissions_groups' => 'TEXT NOT NULL'
    ],
    'session' => [
        'sid' => 'CHAR(64) NOT NULL',
        'user_id' => 'INTEGER NOT NULL',
        'value' => 'TEXT NOT NULL',
        'expires_at' => 'TIMESTAMP NOT NULL',
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
    ]
];

$tableList = [
    'user' => 'CREATE TABLE IF NOT EXISTS users (' . sqlConcatenation($tableRow['users']) . ');',
    'article'=> 'CREATE TABLE IF NOT EXISTS article (' . sqlConcatenation($tableRow['article']) . ');',
    'tags'=> 'CREATE TABLE IF NOT EXISTS tags (' . sqlConcatenation($tableRow['tags']) . ');',
    'article_tags'=> 'CREATE TABLE IF NOT EXISTS article_tags (' . sqlConcatenation($tableRow['article_tags']) . ');',
    'logs' => 'CREATE TABLE IF NOT EXISTS logs (' . sqlConcatenation($tableRow['logs']) . ');',
    'groups' => 'CREATE TABLE IF NOT EXISTS groups (' . sqlConcatenation($tableRow['groups']) . ');',
    'session' => 'CREATE TABLE IF NOT EXISTS session (' . sqlConcatenation($tableRow['session']) . ');'
];