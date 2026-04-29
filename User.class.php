<?php
class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // 登录功能（支持加密密码）
    public function login($userName, $studentID, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE userName=? AND studentID=?");
        $stmt->execute([$userName, $studentID]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 正确写法：验证加密密码
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    // 检查学号是否重复
    public function studentExists($studentID) {
        $stmt = $this->pdo->prepare("SELECT id FROM users WHERE studentID=?");
        $stmt->execute([$studentID]);
        return $stmt->rowCount() > 0;
    }
}
?>