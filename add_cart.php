<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}
require 'db.php';

$goodsId = $_GET['id'] ?? 0;
$userName = $_SESSION['userName'];

// 查商品
$stmt = $pdo->prepare("SELECT * FROM goods WHERE id = ?");
$stmt->execute([$goodsId]);
$goods = $stmt->fetch();

if (!$goods) {
    echo "<script>alert('Item not found');history.back();</script>";
    exit;
}

// 查是否已在购物车
$check = $pdo->prepare("SELECT * FROM cart WHERE userName = ? AND goodsId = ?");
$check->execute([$userName, $goodsId]);

if ($check->fetch()) {
    echo "<script>alert('Already in cart!');history.back();</script>";
    exit;
}

// 加入购物车
$insert = $pdo->prepare("INSERT INTO cart (userName, goodsId, goodsName, price) VALUES (?,?,?,?)");
$insert->execute([
    $userName,
    $goodsId,
    $goods['goodsName'],
    $goods['price']
]);

echo "<script>alert('Added to cart!');location.href='cart.php';</script>";
?>