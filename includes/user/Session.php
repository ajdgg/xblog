<?php 
namespace XBlog\User;

class Session
{
    private const SID_LENGTH      = 32;


    private $DB;
    private ?string $sid = null;

    public $user;

    public function __construct()
    {
        global $DB;
        $this->DB = $DB;
    }

    /**
     * SELECT u.*, p.permissions_groups
     * FROM "user" u
     * LEFT JOIN "groups" p ON u.id = p.user_id
     * WHERE u."user" = 'awajie';
     */
    // 开启session
    public function start()
    {
        if (isset($_COOKIE['sid'])) {
            $data = $this->DB->query('session')
                ->where('sid', $_COOKIE['sid'])
                ->exe();
            
            if ($data === []) {
                return;
            }

            if (strtotime($data[0]['expires_at']) < time()) {
                return;
            }
            

            $this->sid = $_COOKIE['sid'];
            $this->user = new \XBlog\User\User($data[0]['user_id']);
        }
    }

    public function setUserLoginState($userID) {

        $this->cleanUserResidueLoginSession($userID);

        // if (isset($_COOKIE['sid'])) {
        //     echo "Session already exists with SID: " . $this->sid;
        //     return false;
        // }

        try {
            $isid = $this->generateSid();
        } catch (\Exception $e) {
            throw new \Exception('Failed to generate session ID: ' . $e->getMessage());
        }

        $sessionData = [
            'sid' => $isid,
            'user_id' => $userID,
            'value' => '1',
            'expires_at' => date('Y-m-d H:i:s', time() + 3600 * 24 * 30), // 30天后过期
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $this->DB->add('session', $sessionData)->exe();
        
        $this->sid = $isid;
    }


    public function getUserLoginState() {
        if ($this->sid) {
            return true;
        }

        return false;
    }


    /**
     * 设置用户cookie
     * 
     */
    public function setCookie() {
        global $server;
        setcookie('sid', $this->sid, [
            'expires' => time() + 3600 * 24 * 30,
            'path' => '/',
            'domain' => parse_url($server)['host'],
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }


    private function generateSid(): string
    {
        // 256 位熵的十六进制字符串（64 字符）
        return bin2hex(random_bytes(self::SID_LENGTH));
    }

    /**
     * 清除用户在db中的所有session
     * 
     * @param String $userID
     * @return void
     */
    private function cleanUserResidueLoginSession(String $userID) {
        $this->DB->del('session')
            ->where('user_id', $userID)
            ->exe();
    }
}