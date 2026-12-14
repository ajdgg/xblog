<?php
include_once __DIR__ . '/vendor/autoload.php';
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/includes/Init.php';

$XBlog = new XBlog\LoadRouter();
$XBlog->run();
