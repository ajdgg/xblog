<?php

function newGroups(\XBlog\DB\Sql &$DB, $username) {
    $result = $DB->query('users', 'id')->where('username', $username)->exe();

    if ($result === []) {
        echo "";
        return false;
    }

    $userId = $result[0]["id"];

    $userGroups = $DB->query('groups')->where('user_id', $userId)->exe();

    if ($userGroups !== []) {
        foreach ($userGroups as $userId => $group) {
            if ($group["permissions_groups"] === "sys_admin") {
                echo "already exists\n";
                return false;
            }
        }
    }

    try {
        $DB->add('groups',
        [
            'user_id' => $userId,
            'permissions_groups' => 'sys_admin',
        ])->exe();

        return true;
    }
    catch (\Exception $e) {
        echo $e->getMessage();
        return false;
    }
}