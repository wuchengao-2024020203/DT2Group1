<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'buyer') {
    header("Location: index.php");
    exit;
}
require 'db.php';

// 分页设置
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 6; // 一页显示6个
$offset = ($page - 1) * $limit;

// 总数
$total = $pdo->query("SELECT COUNT(*) FROM goods")->fetchColumn();
$maxPage = ceil($total / $limit);

// 分页查询商品
$stmt = $pdo->query("SELECT * FROM goods ORDER BY id DESC LIMIT $offset, $limit");
$goodsList = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Goods</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;padding:20px}
.back-btn{position:fixed;top:10px;left:10px;background:#007bff;color:white;padding:10px 14px;border-radius:6px;text-decoration:none;z-index:999999}
.container{max-width:1100px;margin:0 auto;background:rgba(255,255,255,0.95);padding:30px;border-radius:10px}
.top-bar{margin-bottom:20px}
.top-bar a{display:inline-block;padding:10px 16px;background:#ff7043;color:white;border-radius:6px;text-decoration:none;margin-right:10px}
.goods{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:#fff;padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1)}
.goods-img{width:100%;max-height:200px;object-fit:contain;border-radius:6px;margin-bottom:10px;background:#f5f5f5;cursor:pointer;}
.sold{color:red;font-weight:bold}
.desc{color:#666;margin:8px 0}
.btn{display:inline-block;padding:8px 14px;background:#28a745;color:white;border-radius:6px;text-decoration:none}
.btn.disabled{background:#ccc}
.pagination{margin-top:30px;text-align:center}
.pagination a{display:inline-block;padding:8px 14px;background:#007bff;color:white;border-radius:6px;margin:0 4px;text-decoration:none}
.pagination .disabled{background:#ccc}

/* 图片放大弹窗样式 */
.img-modal{
    display:none;position:fixed;top:0;left:0;
    width:100%;height:100%;background:rgba(0,0,0,0.9);
    z-index:9999999;align-items:center;justify-content:center
}
.img-modal img{max-width:90%;max-height:90%;border-radius:10px}
</style>
</head>
<body>

<a href="index.php?clear=1" class="back-btn">← Select Identity</a>

<div class="container">
    <h2>All Goods</h2>
    <div class="top-bar">
        <a href="cart.php">🛒 Cart</a>
        <a href="orders.php">📦 Orders</a>
    </div>
    <br>

    <div class="goods">
        <?php foreach ($goodsList as $row): ?>
        <div class="card">
            <?php if($row['sold']): ?>
                <div class="sold">❌ SOLD</div>
            <?php endif; ?>

            <?php if(!empty($row['img'])): ?>
                <?php
                // 自动处理图片路径
                if (strpos($row['img'], 'uploads/') === 0) {
                    $img = $row['img'];
                } else {
                    $img = 'uploads/' . $row['img'];
                }
                ?>
                <!-- 点击放大图片 -->
                <img src="<?= $img ?>" class="goods-img" onclick="openImg('<?= $img ?>')">
            <?php else: ?>
                <img src="data:image/svg+xml,%3Csvg%20xmlns=%22http://www.w3.org/2000/svg%22%3E%3Ctext%20x=50%25%20y=50%25%20text-anchor=middle%20fill=gray%3ENo%20Image%3C/text%3E%3C/svg%3E" class="goods-img">
            <?php endif; ?>

            <h3><?= $row['goodsName'] ?></h3>
            <p>¥<?= $row['price'] ?></p>
            <p class="desc"><?= $row['content'] ?></p>

            <?php if(!$row['sold']): ?>
                <a href="add_cart.php?id=<?= $row['id'] ?>" class="btn">Add to Cart</a>
            <?php else: ?>
                <span class="btn disabled">Sold Out</span>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="pagination">
        <?php if($page > 1): ?>
            <a href="?page=<?= $page-1 ?>">Previous</a>
        <?php endif; ?>

        <span>Page <?= $page ?> / <?= $maxPage ?></span>

        <?php if($page < $maxPage): ?>
            <a href="?page=<?= $page+1 ?>">Next</a>
        <?php endif; ?>
    </div>
</div>

<!-- 放大图片弹窗 -->
<div class="img-modal" id="imgModal" onclick="closeImg()">
    <img id="bigImg">
</div>

<script>
// 打开放大
function openImg(src) {
    document.getElementById('bigImg').src = src;
    document.getElementById('imgModal').style.display = "flex";
}
// 关闭放大
function closeImg() {
    document.getElementById('imgModal').style.display = "none";
}
</script>

</body>
</html>