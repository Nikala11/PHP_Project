<?php
require_once 'dbhelper.php';
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}
if (isset($_POST['order']) && !empty($_SESSION['cart'])) {
    $details = "";
    $total = 0;
    foreach ($_SESSION['cart'] as $id => $q) {
        $p = $db->fetchOne("SELECT * FROM products WHERE productid = ?", [$id], "i");
        $details .= $p['productname'] . " (x$q), ";
        $total += $p['productprice'] * $q;
    }
    $db->query("INSERT INTO orders (user_name, product_details, total_price) VALUES (?,?,?)", [$_SESSION['name'] ?? 'სტუმარი', $details, $total], "ssd");
    unset($_SESSION['cart']);
    $msg = "შეკვეთა გაიგზავნა!";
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
            <h2>კალათა</h2> <a href="index.php" class="btn">უკან</a>
        </header>
        <?php if (isset($msg)) echo "<p style='color:var(--accent)'>$msg</p>"; ?>
        <table>
            <tr>
                <th>პროდუქტი</th>
                <th>რაოდენობა</th>
                <th>ჯამი</th>
                <th>მოქმედება</th>
            </tr>
            <?php $total_sum = 0;
            if (!empty($_SESSION['cart'])): foreach ($_SESSION['cart'] as $id => $q):
                    $p = $db->fetchOne("SELECT * FROM products WHERE productid = ?", [$id], "i");
                    if ($p): $sum = $p['productprice'] * $q;
                        $total_sum += $sum; ?>
                        <tr>
                            <td><?= $p['productname'] ?></td>
                            <td><?= $q ?></td>
                            <td><?= $sum ?> ₾</td>
                            <td><a href="?remove=<?= $id ?>" style="color:var(--error)">ამოშლა</a></td>
                        </tr>
            <?php endif;
                endforeach;
            endif; ?>
        </table>
        <h3 style="margin-top:20px;">სულ: <?= $total_sum ?> ₾</h3>
        <form method="post"><button name="order" class="btn" style="margin-top:15px;">შეკვეთა</button></form>
    </div>
</body>

</html>