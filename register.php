<?php
session_start();
require 'db.php';
require 'User.class.php';

// 创建用户对象
$userObj = new User($pdo);
$error = "";
$success = "";

// 注册表单处理
if (isset($_POST['regBtn'])) {
    $userName = trim($_POST['userName']);
    $studentID = trim($_POST['studentID']);
    $password = trim($_POST['password']);

    // 简单验证
    if (empty($userName)) {
        $error = "Name cannot be empty";
    } 
    elseif (strlen($studentID) != 10) {
        $error = "Student ID must be 10 digits";
    }
    elseif (empty($password)) {
        $error = "Password cannot be empty";
    }
    // 检查学号是否已被注册
    elseif ($userObj->studentExists($studentID)) {
        $error = "Student ID already exists";
    }
    else {
        // 关键：密码加密！！（作业必须要）
        $hash_pwd = password_hash($password, PASSWORD_DEFAULT);
        
        // 插入数据库
        $stmt = $pdo->prepare("INSERT INTO users (userName, studentID, password) VALUES (?,?,?)");
        $stmt->execute([$userName, $studentID, $hash_pwd]);
        
        $success = "Register success! Please login.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{
    background:url(campus.jpg);
    background-size:cover;
    display:flex;
    min-height:100vh;
    align-items:center;
    justify-content:center
}
.box{
    width:400px;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:10px;
}
input{
    width:100%;
    padding:10px;
    margin:6px 0;
    border:1px solid #ccc;
    border-radius:5px;
}
button{
    width:100%;
    padding:10px;
    background:#428bca;
    color:white;
    border:none;
    border-radius:5px;
    margin-top:10px;
    cursor:pointer;
}
.error{color:red;text-align:center; margin:5px 0;}
.success{color:green;text-align:center; margin:5px 0;}
a{
    color:#428bca;
    text-decoration:none;
    margin-right:15px;
}
</style>
</head>
<body>
<div class="box">
    <a href="javascript:history.back()">← Go Back</a>
    <a href="index.php">← Back to Home</a>
    <h2 style="text-align:center; margin:15px 0;">Register</h2>
    
    <p class="error"><?=$error?></p>
    <p class="success"><?=$success?></p>
    
    <form method="post">
        <input name="userName" placeholder="Name" required>
        <input name="studentID" placeholder="10-digit Student ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="regBtn">Register</button>
    </form>
</div>
</body>
</html>