<?php 
namespace XBlog\DB;

use PDO;

class Sql {
    /**
     * 数据库句柄
     * @var PDO
     */
    private $handle;

    /**
     * 预处理SQL
     * @var string
     */
    private $inAdvanceSql = '';

    // 管线
    // public $pipeline = [];

    /**
     * 插入参数
     * @var array
     */
    private $params = [];

    /**
     * 状态
     * @var string "DEFAULT" | "REPEAT"
     */
    private $state = "DEFAULT";

    // sql关键字
    private $sqlKeywords = [
        'AND',
        'OR',
        'IN',
        '<=',
        '>=',
        '<',
        '>',
        '=',
        '!=',
        '<>'
    ];


    public const COUNT = 'COUNT(*)';

    /**
     * 初始化数据库
     */
    public function __construct($dbUser, $dbPass, $dbType, $dbHost, $dbName, $dbPort = 3306) {
        $dpoLinkStr = $this->pdoDSN($dbType, $dbHost, $dbName, $dbPort);

        $this->handle = new PDO($dpoLinkStr, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
    }


    /**
     * 执行查询
     * 
     * 返回查询结果
     * 
     * @return array
     */
    public function exe() {
        $stmt = $this->handle->prepare($this->inAdvanceSql);

        // switch ($this->state) {
        //     case "REPEAT":
        //         $maxCount = 0;
        //         foreach ($this->params as $key => $value) {
        //             if (\is_array($value)) {
        //                 $maxCount = max($maxCount, \count($value));
        //             }
                    
        //         }
        //         $query = [];
        //         for ($i = 0; $i < $maxCount; $i++) {
        //             $item = [];
        //             foreach ($this->params as $key => $value) {
        //                 $item[$key] = \is_array($value) ? ($value[$i] ?? null) : $value;
        //             }
        //             $query[] = $item;
        //         }

        //         break;
        //     default:
        //         $success = $stmt->execute($this->params);
        //         break;
        // }
        $success = $stmt->execute($this->params);
        $this->clearState();
        
        if (!$success) {
            throw new \Exception('Prepare statement failed');
        }

        return $stmt->fetchAll();
    }


    private function pdoDSN($dbType, $dbHost, $dbName, $dbPort) {
        return match ($dbType) {
            'sqlite' => "$dbType:$dbHost",
            'mysql' => "$dbType:host=$dbHost;dbname=$dbName;charset=utf8",
            'pgsql' => "pgsql:host=$dbHost;dbname=$dbName;options='--client_encoding=UTF8'",
            default => ''
        };
    }


    /**
     * 构建查询前置sql
     * 
     * 向$inAdvanceSql推入 SELECT $ListName FROM $tableName
     * 
     * @param string $tableName 表名
     * @param string|array $listName 列名传入空[]时查询所有字段 
     * @return $this
     */
    public function query(string $tableName, string|array $listName = '*', string $as = '') {
        $this -> clearState();
        if (!$tableName) {
            throw new \Exception('Table name is required');
        }

        $QueryListName = (\is_array($listName) && \count($listName) >= 1)  
            ? implode(', ', array_map('strval', $listName)) 
            : $listName;

        $asstr = $as ? " AS $as" : '';
        $this -> inAdvanceSql = "SELECT $QueryListName $asstr FROM $tableName";

        return $this;
    }

    /**
     * 构建删除前置sql
     * 
     * 向$inAdvanceSql推入 DELETE FROM $tableName
     * 
     * @param string $tableName 表名
     * @return $this
     */
    public function del(String $tableName) {
        $this -> clearState();
        if (!$tableName) {
            throw new \Exception('Table name is required');
        }

        $this -> inAdvanceSql = "DELETE FROM $tableName ";

        return $this;
    }

    /**
     * 构建更新前置SQL
     * 
     * 向$inAdvanceSql推入UPDATE $tableName SET
     * 
     * @param string $tableName
     * @param array $data
     * @throws \Exception
     * @return static
     */
    public function update(String $tableName, array $data) {        
        $this -> clearState();
        if (!$tableName) {
            throw new \Exception('Table name is required');
        }

        $this -> inAdvanceSql = "UPDATE $tableName SET ";
        // $this -> value($data);
        $valuesplaceholder = '';
        foreach ($data as $key => $value) {
            $valuesplaceholder .= "$key = :$key,";
            $this->params[":$key"] = $value;
        }

        $this -> inAdvanceSql .= rtrim($valuesplaceholder, ',');

        return $this;
    }

    /**
     * 构建查询前置sql
     * 
     * 向$inAdvanceSql推入 SELECT $QueryListName FROM $tableName
     * 
     * @param string $tablename 表名
     * @param array $data 查询字段列表
     * @return $this
     */
    public function add(string $tablename, array $data) {
        $this -> clearState();
        if (!$tablename) {
            throw new \Exception('Table name is required');
        }

        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tablename)) {
            throw new \Exception('Invalid table name format');
        }

        if (empty($data)) {
            throw new \Exception('Data cannot be empty');
        }

        $this->inAdvanceSql = "INSERT INTO $tablename ";

        $this->value($data);

        return $this;
    }

    public function join(string $tablename, string $key, string $value) {
        if (!$tablename) {
            $this -> clearState();
            throw new \Exception('Table name and ON condition are required');
        }

        $this->inAdvanceSql .= " JOIN $tablename ON $key = $value";

        return $this;
    }

    /**
     * 构建查询条件
     * 
     * 向$inAdvanceSql推入 WHERE $key $op $value
     * 
     * @param string $key 查询字段
     * @param string $value 查询值
     * @param string $op 查询操作符
     * @return $this
     */
    public function where(string $key, string|array $value, string $op = '=') {
        if (!$key || !$value) {
            $this -> clearState();
            throw new \Exception('Key, op and value are required');
        }

        if (!\in_array($op, $this->sqlKeywords)) {
            $this -> clearState();
            throw new \Exception('非法操作符');
        }

        if ($op == 'IN' && \is_array($value)) {
            $this -> inAdvanceSql .= " WHERE $key $op ( ";
            $Qstr = '';
            foreach ($value as $inValue) {
                $tkey = ":" . str_replace('.', '_', $inValue);
                $this -> params[$tkey] = $inValue;
                $Qstr .= " $tkey,";
            }
            $this->inAdvanceSql .= rtrim($Qstr, ',') . " )";

            return $this;
        }

        $tkey = ":" . str_replace('.', '_', $key);

        $this -> params[$tkey] = $value;
        $this -> inAdvanceSql .= " WHERE $key $op $tkey";

        return $this;
    }


    /**
     * 构建查询条件
     * 
     * 向$inAdvanceSql推入 OR $key $op $value
     * 
     * @param string $key 查询字段
     * @param string $value 查询值
     * @param string $op 查询操作符
     * @return $this
     */
    public function orWhere(string $key, string $value, string $op = '=') {
        if (!$key || !$value) {
            $this -> clearState();
            throw new \Exception('Key, op and value are required');
        }

        if (!\in_array($op, $this->sqlKeywords)) {
            $this -> clearState();
            throw new \Exception('非法操作符');
        }

        $tkey = ":" . str_replace('.', '_', $key);
        $this -> params[$tkey] = $value;
        $this -> inAdvanceSql .= " OR $key $op $tkey";

        return $this;
    }


    /**
     * 构建查询条件
     * 
     * 向$inAdvanceSql推入 AND $key $op $value
     * 
     * @param string $key 查询字段
     * @param string $value 查询值
     * @param string $op 查询操作符
     * @return $this
     */
    public function andWhere(string $key, string $value, string $op = '=') {
        if (!$key || !$value) {
            $this -> clearState();
            throw new \Exception('Key, op and value are required');
        }

        if (!\in_array($op, $this->sqlKeywords)) {
            $this -> clearState();
            throw new \Exception('非法操作符');
        }

        $tkey = ":" . str_replace('.', '_', $key);
        $this -> params[$tkey] = $value;
        $this -> inAdvanceSql .= " AND $key $op $tkey";

        return $this;
    }

    public function orderBy($terms) {
        $this -> inAdvanceSql .= ' ORDER BY ' . ($terms[0] ?? '') . ' ' . ($terms[1] ?? '');
        return $this;
    }

    public function limit($terms=10) {
        $this -> inAdvanceSql .= " LIMIT $terms";
        return $this;
    }

    public function offset($terms) {
        $this -> inAdvanceSql .= " OFFSET $terms";
        return $this;
    }

    public function newDatabase($dbName) {
        $this -> clearState();
        $this -> inAdvanceSql = "CREATE DATABASE $dbName";

        return $this;
    }

    /**
     * 获取数据库实例连接
     * @return PDO
     */
    public function getHandle(): PDO {
        return $this->handle;
    }

    /**
     * 获取调用时已经构建的查询语句
     * 
     * @return array
     */
    public function getInAdvanceSql(): array {
        // echo print_r($this->params, true) . "<br>";
        return [
            'sql' => $this->inAdvanceSql,
            'params' => $this->params
        ];
    }

    public function printInAdvanceSql() {
        echo print_r($this->params, true);
        echo $this->inAdvanceSql;
        return $this;
    }

    private function clearState() {
        // $this->pipeline = [];
        $this->inAdvanceSql = '';
        $this->params = [];
    }

    /**
     * 构建 VALUES
     * 
     * @param array $item
     */
    private function value(array $item) {
        $listname = '';
        $valuesplaceholder = '';
        $list = [];

        foreach ($item as $key => $value) {
            $listname .= "$key,";

            if (\is_array($value)) {
                $this->state = "REPEAT";
                foreach ($value as $k => $vl) {
                    $list[$k][] = ":$vl$key$k";
                    $this -> params[":$vl$key$k"] = $vl;
                }
            }
            else {
                $valuesplaceholder .= ":$key,";
                $this->params[":$key"] = $value;
            }
        }

        if ($this->state === "REPEAT") {
            foreach ($list as $v) {
                $valuesplaceholder .= "( " . implode(' ,', $v) . " ),";
            }
        } else {
            $valuesplaceholder = "( " . rtrim($valuesplaceholder, ',') . " )";
        }

        $this->inAdvanceSql .= "(" . rtrim($listname, ',') . ") VALUES " . rtrim($valuesplaceholder, ',');
    }
}