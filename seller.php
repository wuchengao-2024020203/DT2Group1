<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$me = $_SESSION['userName'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $goodsName = $_POST['goodsName'];
    $price = $_POST['price'];
    $content = $_POST['content'];
    $imgName = '';

    if (isset($_FILES['img']) && $_FILES['img']['error'] == 0) {
        $imgName = time() . '.' . pathinfo($_FILES['img']['name'], PATHINFO_EXTENSION);
        move_uploaded_file($_FILES['img']['tmp_name'], 'uploads/' . $imgName);
    }

    $stmt = $pdo->prepare("INSERT INTO goods (goodsName, price, content, img, userName, seller, sold) VALUES (?,?,?,?,?,?,0)");
    $stmt->execute([$goodsName, $price, $content, $imgName, $me, $me]);

    // 修复：上传成功跳回商品列表
    echo "<script>alert('Upload success!');location.href='view_my_goods.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Goods</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;display:flex;align-items:center;justify-content:center;min-height:100vh}
.back-btn{position:fixed;top:10px;left:10px;background:#007bff;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;z-index:999999}
.form-box{width:500px;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
input, textarea, button{width:100%;padding:10px;margin:6px 0;border:1px solid #ddd;border-radius:6px}
button{background:#28a745;color:white;border:none;cursor:pointer}
</style>
</head>
<body>

<a href="view_my_goods.php" class="back-btn">← Back</a>

<div class="form-box">
    <h2>Upload New Goods</h2>
    <form method="post" enctype="multipart/form-data">
        <input type="text" name="goodsName" placeholder="Goods Name" required>
        <input type="text" name="price" placeholder="Price" required>
        <textarea name="content" placeholder="Description" required></textarea>
        <input type="file" name="img">
        <button type="submit">Upload</button>
    </form>
</div>

</body>
</html>