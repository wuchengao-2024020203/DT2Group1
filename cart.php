<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$userName = $_SESSION['userName'];

// 删除购物车商品
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare("DELETE FROM cart WHERE id = ? AND userName = ?")->execute([$id, $userName]);
    header("Location: cart.php");
    exit;
}

// 结算逻辑（写入订单+标记商品已售）
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE userName = ?");
    $stmt->execute([$userName]);
    $cartItems = $stmt->fetchAll();
    
    foreach ($cartItems as $item) {
        // 获取商品对应的卖家
        $g = $pdo->prepare("SELECT userName FROM goods WHERE goodsName = ? AND price = ?");
        $g->execute([$item['goodsName'], $item['price']]);
        $goods = $g->fetch();
        $seller = $goods ? $goods['userName'] : '';

        // 写入订单（字段与你现在的 orders 表完全匹配）
        $pdo->prepare("INSERT INTO orders 
            (goodsName, price, seller, buyer, address, phone, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'Paid')
        ")->execute([
            $item['goodsName'],
            $item['price'],
            $seller,
            $userName,
            $address,
            $phone
        ]);

        // 标记商品为已售
        $pdo->prepare("UPDATE goods SET sold = 1 WHERE goodsName = ? AND price = ?")
            ->execute([$item['goodsName'], $item['price']]);

        // 清空购物车
        $pdo->prepare("DELETE FROM cart WHERE id = ?")->execute([$item['id']]);
    }

    echo "<script>alert('Checkout Success!');location.href='orders.php';</script>";
    exit;
}

// 读取购物车列表
$stmt = $pdo->prepare("SELECT * FROM cart WHERE userName = ?");
$stmt->execute([$userName]);
$cartItems = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Cart</title>
<style>
body{background:url(campus.jpg);background-size:cover;padding:20px}
.container{max-width:700px;margin:0 auto;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
.back-btn{position:fixed;top:15px;left:15px;background:#428bca;color:white;padding:10px 16px;border-radius:6px;text-decoration:none;z-index:9999}
.cart-item{display:flex;justify-content:space-between;align-items:center;padding:12px 15px;border-bottom:1px solid #eee}
.item-info{flex:1}
.del-btn{background:#d9534f;color:white;border:none;border-radius:6px;padding:6px 12px;cursor:pointer}
.form-group{margin:15px 0}
input{width:100%;padding:10px;border:1px solid #ddd;border-radius:6px}
.btn{padding:10px 20px;border:none;border-radius:6px;cursor:pointer;margin-top:10px}
.checkout{background:#428bca;color:white}
.continue{background:#28a745;color:white}
</style>
</head>
<body>

<a href="javascript:history.back()" class="back-btn">← Back</a>

<div class="container">
    <h2>My Cart</h2>

    <?php if (count($cartItems) == 0): ?>
        <h3 style="color:#999;text-align:center">Your cart is empty</h3>
        <a href="buyer.php" class="btn continue">Continue Shopping</a>
    <?php else: ?>

        <?php foreach ($cartItems as $item): ?>
        <div class="cart-item">
            <div class="item-info">
                <h3><?= $item['goodsName'] ?></h3>
                <p>Price: ¥<?= $item['price'] ?></p>
            </div>
            <a href="?delete=<?= $item['id'] ?>" class="del-btn" onclick="return confirm('Delete?')">Delete</a>
        </div>
        <?php endforeach; ?>

        <br>
        <h3>Shipping Info</h3>
        <form method="post">
            <div class="form-group">
                <input type="text" name="address" placeholder="Address" required>
            </div>
            <div class="form-group">
                <input type="text" name="phone" placeholder="Phone" required>
            </div>
            <button type="submit" class="btn checkout">Checkout</button>
            <a href="buyer.php" class="btn continue">Continue Shopping</a>
        </form>
    <?php endif; ?>
</div>
</body>
</html>