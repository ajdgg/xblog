<?php
namespace XBlog\User;

class User {
    private $userData;

    public function __construct($userId) {
        global $DB;
        $data = $DB->query('users')->where('id', $userId)->exe();
        $this->userData = $data[0];
    }

    public function getUserName() {
        return $this->userData['username'];
    }
}