<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit;
}
require 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user = $_SESSION['userName'];

    // 只允许删除自己的商品
    $stmt = $pdo->prepare("DELETE FROM goods WHERE id = ? AND userName = ?");
    $stmt->execute([$id, $user]);
}

header("Location: view_my_goods.php");
exit;
?>