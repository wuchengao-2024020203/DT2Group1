<?php
session_start();
require 'db.php';
require 'User.class.php';

// 点击按钮后，清除身份状态，回到选择界面
if (isset($_GET['clear'])) {
    unset($_SESSION['role']);
    header("Location: index.php");
    exit;
}

$userObj = new User($pdo);
$error = '';

// 登录处理
if (isset($_POST['loginBtn'])) {
    $userName = trim($_POST['userName']);
    $studentID = trim($_POST['studentID']);
    $password = trim($_POST['password']);

    if (empty($userName)) {
        $error = "Name cannot be empty";
    } elseif (empty($studentID) || strlen($studentID) != 10) {
        $error = "Student ID must be 10 digits";
    } elseif (empty($password)) {
        $error = "Password cannot be empty";
    } else {
        // 查询用户
        $stmt = $pdo->prepare("SELECT * FROM users WHERE userName=? AND studentID=?");
        $stmt->execute([$userName, $studentID]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 验证加密密码
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['userName'] = $user['userName'];
            $_SESSION['isAdmin'] = $user['isAdmin'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Incorrect information";
        }
    }
}

// 选择身份
if (isset($_GET['role'])) {
    $_SESSION['role'] = $_GET['role'];
    header("Location: index.php");
    exit();
}

// 退出
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Campus Flea Market</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;display:flex;min-height:100vh;align-items:center;justify-content:center}
.box{width:420px;background:rgba(255,255,255,0.95);padding:35px;border-radius:12px;box-shadow:0 0 10px rgba(0,0,0,0.1)}

/* 左上角按钮样式 */
.back-btn{
    position:fixed;
    top:10px;
    left:10px;
    background:#007bff;
    color:white;
    padding:10px 15px;
    border-radius:6px;
    text-decoration:none;
    z-index:999999;
}

.main-title{text-align:center;font-size:22px;color:#333;margin-bottom:10px;font-weight:bold}
h2{text-align:center;margin-bottom:20px}
input{width:100%;padding:10px;margin:6px 0;border:1px solid #ddd;border-radius:6px}
button{width:100%;padding:10px;background:#428bca;color:white;border:none;border-radius:6px;margin-top:5px;cursor:pointer}
.error{color:red;text-align:center;margin:10px 0}
.welcome{text-align:center;margin-bottom:15px}
.role-box,.seller-btns{text-align:center;margin-top:20px}
.role-box a,.seller-btns a{display:inline-block;padding:10px 16px;background:#428bca;color:white;text-decoration:none;border-radius:6px;margin:5px}
a{color:#428bca;text-align:center;display:block;margin-top:10px}
</style>
</head>
<body>

<!-- 关键：按钮放在这里，所有界面都能显示 -->
<?php if (isset($_SESSION['role'])): ?>
    <a href="index.php?clear=1" class="back-btn">← Select Identity</a>
<?php endif; ?>

<div class="box">
<div class="main-title">Campus Flea market</div>

<?php if (!isset($_SESSION['userName'])): ?>

<h2>Login</h2>
<div class="error"><?= $error ?></div>
<form method="post">
    <input type="text" name="userName" placeholder="Name">
    <input type="text" name="studentID" placeholder="10-digit Student ID">
    <input type="password" name="password" placeholder="Password">
    <button type="submit" name="loginBtn">Login</button>
</form>
<a href="register.php">Create new account</a>

<?php else: ?>

<div class="welcome">
    Welcome, <?= $_SESSION['userName'] ?><br><br>
    <a href="?logout">Logout</a>
</div>

<?php if ($_SESSION['isAdmin']): ?>
    <h2>Welcome Administrator</h2>
<?php else: ?>

    <?php if (!isset($_SESSION['role'])): ?>
        <h3 style="text-align:center">Select your identity</h3>
        <div class="role-box">
            <a href="?role=seller">I am Seller</a>
            <a href="?role=buyer">I am Buyer</a>
        </div>
    <?php else: ?>

        <?php if ($_SESSION['role'] === 'seller'): ?>
            <h3 style="text-align:center">Seller Panel</h3>
            <div class="seller-btns">
                <a href="seller.php">Upload New Goods</a>
                <a href="view_my_goods.php">View My Goods</a>
            </div>
        <?php else: ?>
            <h3 style="text-align:center">Buyer Panel</h3>
            <div class="role-box">
                <a href="buyer.php">Browse All Goods</a>
            </div>
        <?php endif; ?>

    <?php endif; ?>

<?php endif; ?>

<?php endif; ?>

</div>
</body>
</html>