<?php 
namespace XBlog\MainTenance;

include __DIR__ . '/../../includes/db/Sql.php';

use XBlog\DB\Sql;

// 防止非法调用
if (php_sapi_name() !== 'cli') {
    header("HTTP/1.1 500 Not Found");
    die("非法调用\n");
}

$backtrace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
if (count($backtrace) > 0 && isset($backtrace[0]['file'])) {
    $caller = basename($backtrace[0]['file']);
    if ($caller !== basename(__FILE__)) {
        die("非法调用.\n");
    }
}

$options = getopt("u:p:e:", ['config', 'nopage', 'db:', 'host:', 'port:', 'user:', 'password:', 'dbname:']);
if (!isset($options['u']) || !isset($options['p'])) {
    die("缺少参数\n");
}
if ($options['u'] == '' || $options['p'] == '')  {
    die("参数不能为空\n");
}

// print_r($options);
// echo "\n" . dirname(dirname(__DIR__)) . '/config.php';


if (isset($options['config'])) {
    include_once dirname(dirname(__DIR__)) . '/config.php';
}
else {
    $dbType = $options['db'] ?? 'sqlite';
    $dbHost = $options['host'] ?? 'localhost';
    $dbPort = $options['port'] ?? '5432'; 
    $dbUser = $options['user'] ?? 'root';
    $dbPass = $options['password'] ?? '';
    $dbName = $options['dbname'] ?? 'date';
}

if ($dbType !== 'pgsql') {
    die("脚本调用错误，$dbType 不为pgsql\n");
}

echo "\nconfig info:" . print_r([$dbType, $dbHost, $dbUser, $dbPass, $dbName, $dbPort], true) . "\n";

try {
    $DB = new Sql($dbUser, $dbPass, $dbType, $dbHost, "postgres", $dbPort);
    $targetDatabase = $DB->query('pg_database', ["1"])->where("datname", $dbName)->getInAdvanceSql();
}
catch (\Exception $e) {
    echo $e->getMessage() . "\n";
    exit;
}


echo print_r($targetDatabase, true) . "\n";

if ($targetDatabase === []) {
    try {
        $DB->newDatabase($dbName)->exe();
        echo "创建数据库成功\n";
    }
    catch (\Exception $e) {
        echo $e->getMessage();
        exit;
    }
}

$DB = new Sql($dbUser, $dbPass, $dbType, $dbHost, $dbName, $dbPort);

include_once dirname(__DIR__) . '/utils/tool.php';
include_once dirname(__DIR__) . '/utils/table.php';
// print_r($tableList);

$dbH = $DB->getHandle();

try {
    foreach ($tableList as $tableName => $addTableSql) {
        $result = $dbH->exec($addTableSql);
        if ($result !== false) {
            echo "new $tableName table\n";
        }
    }
}
catch (\Exception $e) {
    echo $e->getMessage() . "\n";
}

include_once dirname(__DIR__) . '/utils/newUser.php';
newAdminUser($DB, $options['u'], $options['p']);

include_once dirname(__DIR__) . '/utils/newGroups.php';
newGroups($DB, $options['u']);

include_once dirname(__DIR__) . '/utils/newExampleArticle.php';
!isset($options['nopage']) && newExampleArticle($DB, $options['u']);