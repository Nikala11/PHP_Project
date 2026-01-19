<?php
require_once 'dbhelper.php';
if (!isset($_SESSION['user_id'])) header("Location: login.php");

$id = $_GET['id'];
// ვიყენებთ fetchOne ფუნქციას
$product = $db->fetchOne("SELECT * FROM products WHERE productid = ?", [$id], "i");

if (!$product) die("პროდუქტი ვერ მოიძებნა!");

if (isset($_POST['save'])) {
    $db->query(
        "UPDATE products SET productname = ?, productprice = ? WHERE productid = ?",
        [$_POST['p_name'], $_POST['p_price'], $id],
        "sdi"
    );
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
    <title>რედაქტირება</title>
</head>

<body>
    <div class="form-wrapper">
        <h3 style="text-align:center; margin-bottom:25px;">პროდუქტის რედაქტირება</h3>
        <div style="text-align:center; margin-bottom:20px;">
            <img src="<?= $product['productimg'] ?>" style="width:100px; height:100px; border-radius:10px; object-fit:cover;">
        </div>
        <form method="post">
            <label style="font-size:12px; color:var(--accent);">დასახელება</label>
            <input type="text" name="p_name" value="<?= htmlspecialchars($product['productname']) ?>" required>

            <label style="font-size:12px; color:var(--accent);">ფასი (₾)</label>
            <input type="number" step="0.01" name="p_price" value="<?= $product['productprice'] ?>" required>

            <div style="display:flex; gap:10px; margin-top:10px;">
                <button name="save" class="btn" style="flex:2;">განახლება</button>
                <a href="admin.php" class="btn" style="flex:1; background:#475569; text-align:center;">უკან</a>
            </div>
        </form>
    </div>
</body>

</html>