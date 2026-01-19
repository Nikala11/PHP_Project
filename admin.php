<?php
require_once 'dbhelper.php';

// უსაფრთხოების შემოწმება
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 1. პროდუქტის წაშლის ლოგიკა
if(isset($_GET['del_p'])) {
    $db->query("DELETE FROM products WHERE productid = ?", [$_GET['del_p']], "i");
    header("Location: admin.php");
    exit();
}

// 2. შეკვეთის წაშლის ლოგიკა
if(isset($_GET['del_order'])) {
    $db->query("DELETE FROM orders WHERE order_id = ?", [$_GET['del_order']], "i");
    header("Location: admin.php");
    exit();
}

// 3. ახალი პროდუქტის დამატების ლოგიკა
if(isset($_POST['add_product'])) {
    $img_path = "IMG/" . time() . "_" . $_FILES['pic']['name'];
    if(move_uploaded_file($_FILES['pic']['tmp_name'], $img_path)) {
        $db->query("INSERT INTO products (productname, productprice, productimg) VALUES (?, ?, ?)", 
                  [$_POST['name'], $_POST['price'], $img_path], "sds");
        header("Location: admin.php");
        exit();
    }
}

$products = $db->fetchAll("SELECT * FROM products ORDER BY productid DESC");
$orders = $db->fetchAll("SELECT * FROM orders ORDER BY order_id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>ადმინ პანელი</title>
</head>
<body>
    <div class="container">
        <header>
            <h2>ადმინ <span>პანელი</span></h2>
            <nav>
                <a href="index.php" class="btn" style="background:#475569;">🏠 მთავარი</a>
                <a href="logout.php" style="color:var(--error); margin-left:15px; text-decoration:none;">გასვლა</a>
            </nav>
        </header>

        <div class="card" style="padding:25px; margin-top:20px; background: var(--glass);">
            <h3>📦 ახალი პროდუქტის დამატება</h3>
            <form method="post" enctype="multipart/form-data" style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 15px; margin-top: 15px; align-items: end;">
                <div>
                    <label style="font-size: 12px; display:block; margin-bottom:5px;">დასახელება</label>
                    <input type="text" name="name" placeholder="მაგ: iPhone" required style="margin:0;">
                </div>
                <div>
                    <label style="font-size: 12px; display:block; margin-bottom:5px;">ფასი</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required style="margin:0;">
                </div>
                <div>
                    <label style="font-size: 12px; display:block; margin-bottom:5px;">სურათი</label>
                    <input type="file" name="pic" required style="margin:0; padding:7px;">
                </div>
                <button name="add_product" class="btn">დამატება</button>
            </form>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1.5fr; gap: 20px; margin-top: 30px;">
            
            <div class="card" style="padding:20px;">
                <h3>📦 პროდუქტები</h3>
                <table>
                    <thead>
                        <tr>
                            <th>სახელი</th>
                            <th>მოქმედება</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['productname']) ?></td>
                            <td>
                                <a href="editproduct.php?id=<?= $p['productid'] ?>" style="color:var(--accent); text-decoration:none; margin-right:10px;">✏️</a>
                                <a href="?del_p=<?= $p['productid'] ?>" onclick="return confirm('წავშალოთ პროდუქტი?')" style="color:var(--error); text-decoration:none;">🗑️</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="card" style="padding:20px;">
                <h3>🛒 შეკვეთები</h3>
                <table>
                    <thead>
                        <tr>
                            <th>კლიენტი</th>
                            <th>ჯამი</th>
                            <th>მოქმედება</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($orders as $o): ?>
                        <tr>
                            <td><?= htmlspecialchars($o['user_name']) ?></td>
                            <td style="color:var(--accent)"><?= $o['total_price'] ?> ₾</td>
                            <td>
                                <a href="?del_order=<?= $o['order_id'] ?>" onclick="return confirm('წავშალოთ შეკვეთა?')" style="color:var(--error); text-decoration:none;">🗑️ წაშლა</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</body>
</html>