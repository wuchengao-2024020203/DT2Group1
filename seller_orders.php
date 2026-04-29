<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$seller = $_SESSION['userName'];

// 只查询当前卖家收到的订单
$stmt = $pdo->prepare("SELECT * FROM orders WHERE seller = ? ORDER BY id DESC");
$stmt->execute([$seller]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Seller Orders</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;padding:20px}
.back-btn{position:fixed;top:10px;left:10px;background:#007bff;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;z-index:999999}
.container{max-width:900px;margin:0 auto;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
.order-card{padding:20px;border-radius:10px;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.1);margin-bottom:15px}
.status{color:green;font-weight:bold}
</style>
</head>
<body>

<a href="seller.php" class="back-btn">← Back</a>

<div class="container">
    <h2>My Received Orders</h2>
    <br>
    <?php if(!$orders): ?>
        <h3>No orders yet</h3>
    <?php else: ?>
        <?php foreach($orders as $o): ?>
        <div class="order-card">
            <p><strong>商品：</strong> <?= $o['goodsName'] ?></p>
            <p><strong>价格：</strong> ¥<?= $o['price'] ?></p>
            <p><strong>买家账号：</strong> <?= $o['buyer'] ?></p>
            <p><strong>收货地址：</strong> <?= $o['address'] ?></p>
            <p><strong>联系电话：</strong> <?= $o['phone'] ?></p>
            <p class="status"><strong>订单状态：</strong> <?= $o['status'] ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>