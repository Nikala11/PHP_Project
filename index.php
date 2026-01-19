<?php require_once 'dbhelper.php';
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <header>
            <h2>NEO<span>STORE</span></h2>
            <nav>
                <a href="cart.php" style="color:white; margin-right:15px;">🛒 (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>)</a>
                <a href="admin.php" class="btn">ადმინი</a>
            </nav>
        </header>
        <div class="grid">
            <?php foreach ($db->fetchAll("SELECT * FROM products") as $p): ?>
                <div class="card">
                    <img src="<?= $p['productimg'] ?>">
                    <div style="padding:20px;">
                        <h3><?= $p['productname'] ?></h3>
                        <p style="color:var(--accent); font-weight:bold; margin:10px 0;"><?= $p['productprice'] ?> ₾</p>
                        <a href="?add=<?= $p['productid'] ?>" class="btn">კალათაში</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>

</html>