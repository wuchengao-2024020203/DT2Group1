<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit;
}
require 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM goods WHERE id = ? AND userName = ?");
$stmt->execute([$id, $_SESSION['userName']]);
$goods = $stmt->fetch();

if (!$goods) {
    echo "No permission";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $goodsName = $_POST['goodsName'];
    $price     = $_POST['price'];
    $content   = $_POST['content'];
    $img       = $goods['img']; // 保留原来的图片

    // 如果上传了新图片
    if (!empty($_FILES['img']['name'])) {
        $new_img = time() . '_' . $_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'], 'uploads/' . $new_img);
        $img = 'uploads/' . $new_img;
    }

    $update = $pdo->prepare("UPDATE goods 
                             SET goodsName=?, price=?, content=?, img=? 
                             WHERE id=?");
    $update->execute([$goodsName, $price, $content, $img, $id]);

    echo "<script>alert('Modified successfully');location.href='view_my_goods.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit Goods</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{
    background:url(campus.jpg);
    background-size:cover;
    display:flex;
    align-items:center;
    justify-content:center;
    min-height:100vh;
    padding:20px;
}
.back-btn{
    position:fixed;
    top:10px;
    left:10px;
    background:#007bff;
    color:white;
    padding:10px 14px;
    border-radius:6px;
    text-decoration:none;
    z-index:999999;
}
.form-box{
    width:500px;
    background:rgba(255,255,255,0.95);
    padding:30px;
    border-radius:10px;
}
.form-box h2{
    margin-bottom:15px;
    text-align:center;
}
input,textarea,button{
    width:100%;
    padding:10px;
    margin:6px 0;
    border-radius:6px;
    border:1px solid #ddd;
    font-size:15px;
}
button{
    background:#28a745;
    color:white;
    border:none;
    cursor:pointer;
    font-size:16px;
}
.current-img{
    margin:10px 0;
}
.current-img img{
    max-width:120px;
    border-radius:6px;
}
</style>
</head>
<body>

<a href="index.php?clear=1" class="back-btn">← Select Identity</a>

<div class="form-box">
    <h2>Edit Goods</h2>
    
    <div class="current-img">
        <p>Current image:</p>
        <?php if ($goods['img']): ?>
            <img src="<?= $goods['img'] ?>">
        <?php else: ?>
            <p>No image</p>
        <?php endif; ?>
    </div>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="goodsName" 
               value="<?= htmlspecialchars($goods['goodsName']) ?>" required>

        <input type="text" name="price" 
               value="<?= htmlspecialchars($goods['price']) ?>" required>

        <textarea name="content" rows="4" required><?= htmlspecialchars($goods['content']) ?></textarea>

        <p>Change image (optional):</p>
        <input type="file" name="img">

        <button type="submit">Save Changes</button>
    </form>
</div>

</body>
</html>