<?php
/**
 * 初始化管理员用户
 * @param XBlog\DB\Sql $DB
 * @param string $username
 * @param string $password
 * @param string $email
 * @return bool
 */
function newAdminUser(\XBlog\DB\Sql &$DB, $username, $password, $email='') {
    if (empty($username) || empty($password)) {
        return false;
    }

    $result = $DB->query('users', \XBlog\DB\Sql::COUNT, as:'user_count')->where('username', $username)->exe();

    if ($result[0]['user_count'] !== 0) {
        echo "用户已存在\n";
        return false;
    }

    echo "正在创建管理员用户...\n";

    $options = [
        'memory_cost' => 128 * 1024,
        'time_cost'   => 4,
        'threads'     => 2,
    ];

    $userPasswordHash = password_hash($password, PASSWORD_ARGON2ID, $options);

    try {
        $DB->add('users',[
            'username' => $username,
            'password' => $userPasswordHash,
            'email' => $email,
            'status' => '1'
        ])->exe();
        return true;
    }
    catch (\Exception $e) {
        echo $e->getMessage();
        return false;
    }
}