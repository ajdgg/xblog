<?php

use XBlog\User\Session;

global $dbUser, $dbPass, $dbType, $dbHost, $dbName, $dbPort;
try {
    $DB = new XBlog\DB\Sql($dbUser, $dbPass, $dbType, $dbHost, $dbName, $dbPort);
}
catch (\Exception $e) {
    echo "DB servor error";
    exit;
}

// init session

$A_SESSION = new XBlog\User\Session();

try {
    $A_SESSION->start();
}
catch (\Exception $e) {
    echo $e->getMessage();
}

// init root router
$serverRouter = dirname(__DIR__);

$vitef = [];
$xenv = [];
// $xdata = [];
$page_title = '小杰和珩屿?';

$views = dirname(__DIR__) . '/views';
$cache = dirname(__DIR__) . '/cache/blade';
$blade = new XBlog\BladeOneMethod($views, $cache, eftec\bladeone\BladeOne::MODE_DEBUG);