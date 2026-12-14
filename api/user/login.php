<?php 
use XBlog\Api\Api;
use XBlog\Utils\EciesX25519Decryptor;
use XBlog\cloudflare\Turnstile;

class login extends XBlog\Api\XBlogApi {
    public static function init($q) {
        static::$State['method'] = 'POST';
        return self::UserLogin($q);
    }

    public static function UserLogin($q) {
        global $privateKey;

        if (!isset($q['post']["username"]) || !isset($q['post']["password"]) || !isset($q['post']["cf-turnstile-response"])) {
            static::$State['code'] = 404;
            return ['error' => 'Missing parameter'];
        };

        $cfTurnstileResponse = $q['post']["cf-turnstile-response"];

        global $privateTurnstileKey;
        $cf = Turnstile::validateTurnstile($cfTurnstileResponse, $privateTurnstileKey);

        if (!$cf['success']) {
            static::$State['code'] = 403;
            return ['error' => 'Invalid captcha'];
        }

        try {
            $username = EciesX25519Decryptor::decrypt($privateKey, $q['post']['username']);
            $password = EciesX25519Decryptor::decrypt($privateKey, $q['post']['password']);
        } catch (\Exception $e) {
            static::$State['code'] = 500;
            return ['error' => '服务器错误'];
        }

        // $db = Method::initDB();
        global $DB;
        $userdata = $DB
            ->query('users')
            ->where('username', $username)
            ->exe();
        // $userdata = $db->query('user', ['user' => $query['user']]);

        if ($userdata === []) {
            static::$State['code'] = 404;
            return [
                'error' => '用户不存在或密码错误',
                // '1' => $q['post']
            ];
        }

        if (!password_verify($password, $userdata[0]['password'])) {
            static::$State['code'] = 404;
            return [
                'error' => '用户不存在或密码错误'
            ];
        }

        global $A_SESSION;

        $data = null;

        if (isset($_COOKIE['sid'])) {
            // global $data;
            try {
                // $data = $A_SESSION->getUserLoginState($_COOKIE['sid'], $username);
                $data = $A_SESSION->getUserLoginState();

            }
            catch (\Exception $e) {
                static::$State['code'] = 500;
                return [
                    'error' => '服务器错误'
                ];
            }

            // 判断用户是否已经登录
            if ($data) {
                static::$State['code'] = 200;
                return [
                    'msg' => '用户已登录',
                ];
            }
        }

        $A_SESSION->setUserLoginState($userdata[0]['id']);

        // $payload = [
        //     'exp' => time() + 2592000,
        //     'user' => $userdata[0]['user'],
        //     'id' => $userdata[0]['id'],
        // ];

        // global $key;
        // $jwt = JWT::encode($payload, $key, 'HS256');

        // setcookie('token', $jwt, [
        //     'expires' => time() + 3600,
        //     'path' => '/',
        //     'domain' => 'localhost',
        //     'secure' => true,
        //     'httponly' => true,
        //     'samesite' => 'Lax'
        // ]);

        $A_SESSION->setCookie();



        static::$State['code'] = 200;
        return [
            'msg' => '登录成功',
        ];
        // return [
        //     'login' => $userdata,
        //     'token' => bin2hex(random_bytes(128)),
        //     'k' => $data
        // ];
    }
}