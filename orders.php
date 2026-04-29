<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$user = $_SESSION['userName'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE buyer = ? ORDER BY id DESC");
$stmt->execute([$user]);
$orders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Orders</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;padding:20px}
.back-btn{position:fixed;top:10px;left:10px;background:#007bff;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;z-index:999999}
.container{max-width:900px;margin:0 auto;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
.order-card{padding:20px;border-radius:10px;background:#fff;box-shadow:0 2px 6px rgba(0,0,0,0.1);margin-bottom:15px}
.order-card h3{margin-bottom:10px}
.status{color:green;font-weight:bold}
</style>
</head>
<body>

<a href="javascript:history.back()" class="back-btn">← Back</a>

<div class="container">
    <h2>My Orders</h2>
    <br>
    <?php if(!$orders): ?>
        <h3>No orders</h3>
    <?php else: ?>
        <?php foreach($orders as $o): ?>
        <div class="order-card">
            <h3><?= $o['goodsName'] ?></h3>
            <p>Price: <?= $o['price'] ?></p>
            <p>Address: <?= $o['address'] ?></p>
            <p>Phone: <?= $o['phone'] ?></p>
            <p class="status">Status: <?= $o['status'] ?></p>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>