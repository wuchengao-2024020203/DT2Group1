<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$buyer = $_SESSION['userName'];

// 假设你的购物车数据存在 session 里，这里先写一个基础结算页
// 你可以根据自己的 cart 逻辑修改
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 结算逻辑：写入订单表、清空购物车
    echo "<script>alert('订单提交成功！');location.href='orders.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Checkout</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;padding:20px}
.back-btn{position:fixed;top:10px;left:10px;background:#007bff;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;z-index:999999}
.container{max-width:600px;margin:0 auto;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
button{width:100%;padding:12px;background:#28a745;color:white;border:none;border-radius:6px;cursor:pointer}
</style>
</head>
<body>
<a href="javascript:history.back()" class="back-btn">← Back</a>

<div class="container">
    <h2>Checkout</h2>
    <br>
    <p>点击下方按钮提交订单：</p>
    <br>
    <form method="post">
        <button type="submit">确认结算</button>
    </form>
</div>
</body>
</html>