<?php
session_start();
if (!isset($_SESSION['userName']) || $_SESSION['role'] != 'seller') {
    header("Location: index.php");
    exit;
}
require 'db.php';
$me = $_SESSION['userName'];

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 4;
$offset = ($page - 1) * $limit;

$total = $pdo->prepare("SELECT COUNT(*) FROM goods WHERE userName = ?");
$total->execute([$me]);
$total = $total->fetchColumn();
$maxPage = ceil($total / $limit);

$stmt = $pdo->prepare("SELECT * FROM goods WHERE userName = ? ORDER BY id DESC LIMIT $offset, $limit");
$stmt->execute([$me]);
$myGoods = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Goods</title>
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:url(campus.jpg);background-size:cover;padding:20px}

.back-btn{
    position:fixed;top:10px;left:10px;
    background:#007bff;color:white;
    padding:10px 14px;border-radius:6px;
    text-decoration:none;z-index:999999
}

/* 订单按钮样式 */
.order-btn{
    display:inline-block;
    background:#28a745;
    color:white;
    padding:12px 20px;
    border-radius:6px;
    text-decoration:none;
    font-size:16px;
    margin-bottom:15px;
}

.container{
    max-width:900px;margin:0 auto;
    background:rgba(255,255,255,0.95);
    padding:30px;border-radius:10px
}

.goods-card{
    display:flex;align-items:center;
    gap:20px;padding:18px;
    background:#fff;border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    margin-bottom:15px
}

.goods-img{
    width:130px;height:130px;
    object-fit:cover;border-radius:8px;
    background:#f5f5f5;
    cursor:pointer; /* 鼠标变手型 */
}

.goods-info{flex:1}
.sold-label{color:red;font-size:16px;font-weight:bold}
.goods-info h3{font-size:19px;margin-bottom:8px}
.goods-info p{color:#666;margin:4px 0}

.action-buttons{display:flex;gap:8px;flex-direction:column}
.edit-btn{padding:8px 12px;background:#007bff;color:white;border-radius:6px;text-decoration:none}
.del-btn{padding:8px 12px;background:#dc3545;color:white;border-radius:6px;border:none;cursor:pointer}

.pagination{margin-top:25px;text-align:center}
.pagination a{display:inline-block;padding:9px 15px;background:#007bff;color:white;border-radius:6px;margin:0 5px;text-decoration:none}

/* 图片放大样式 */
.img-modal{
    display:none;position:fixed;top:0;left:0;
    width:100%;height:100%;background:rgba(0,0,0,0.85);
    z-index:9999999;align-items:center;justify-content:center
}
.img-modal img{max-width:90%;max-height:90%}
</style>
</head>
<body>

<a href="index.php?clear=1" class="back-btn">← Select Identity</a>

<div class="container">
    <h2>My Goods</h2>

    <!-- ✅ 订单按钮 已加在这里 -->
    <a href="seller_orders.php" class="order-btn">📦 My Orders</a>

    <?php foreach ($myGoods as $g): ?>
    <div class="goods-card">
        <?php 
        if (!empty($g['img'])) {
            if (strpos($g['img'], 'uploads/') === 0) $imgSrc = $g['img'];
            else $imgSrc = 'uploads/' . $g['img'];
        ?>
            <!-- 点击放大 -->
            <img src="<?= $imgSrc ?>" class="goods-img" onclick="openImg('<?= $imgSrc ?>')">
        <?php } else { ?>
            <img src="noimg.svg" class="goods-img">
        <?php } ?>

        <div class="goods-info">
            <?php if($g['sold']): ?><div class="sold-label">✅ SOLD</div><?php endif; ?>
            <h3><?= $g['goodsName'] ?></h3>
            <p>Price: ¥<?= $g['price'] ?></p>
            <p>Description: <?= $g['content'] ?></p>
        </div>

        <div class="action-buttons">
            <a href="edit_goods.php?id=<?= $g['id'] ?>" class="edit-btn">edit</a>
            <a href="delete_goods.php?id=<?= $g['id'] ?>" class="del-btn" onclick="return confirm('Delete?')">delete</a>
        </div>
    </div>
    <?php endforeach; ?>

    <div class="pagination">
        <?php if($page>1): ?><a href="?page=<?= $page-1 ?>">Previous</a><?php endif; ?>
        <span>Page <?= $page ?> / <?= $maxPage ?></span>
        <?php if($page<$maxPage): ?><a href="?page=<?= $page+1 ?>">Next</a><?php endif; ?>
    </div>
</div>

<!-- 放大窗口 -->
<div class="img-modal" id="imgModal" onclick="closeImg()">
    <img id="bigImg">
</div>

<script>
function openImg(src){
    document.getElementById('bigImg').src = src;
    document.getElementById('imgModal').style.display = 'flex';
}
function closeImg(){
    document.getElementById('imgModal').style.display = 'none';
}
</script>
</body>
</html>