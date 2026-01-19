<?php
require_once 'dbhelper.php';

$error = "";

if (isset($_POST['do_login'])) {
    // ვიყენებთ $db ობიექტს და fetchOne მეთოდს, რომელიც dbhelper-ში გვაქვს
    $user = $db->fetchOne("SELECT * FROM user WHERE username = ?", [$_POST['user']], "s");

    if ($user && password_verify($_POST['pass'], $user['password'])) {
        $_SESSION['user_id'] = $user['UserID'];
        $_SESSION['name'] = $user['name'];
        header("Location: index.php");
        exit();
    } else {
        $error = "მომხმარებელი ან პაროლი არასწორია!";
    }
}
?>
<!DOCTYPE html>
<html lang="ka">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>NeoStore | შესვლა</title>
</head>

<body>
    <div class="form-wrapper">
        <h2 style="text-align:center; margin-bottom:30px;">ავტორიზაცია</h2>

        <?php if ($error): ?>
            <p style="color: var(--error); text-align: center; margin-bottom: 15px; font-size: 14px;">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="post">
            <label style="font-size: 14px; margin-bottom: 5px; display: block;">მომხმარებელი</label>
            <input type="text" name="user" placeholder="Username" required>

            <label style="font-size: 14px; margin-bottom: 5px; display: block;">პაროლი</label>
            <input type="password" name="pass" placeholder="Password" required>

            <button name="do_login" class="btn" style="width:100%; margin-top:10px;">შესვლა</button>
        </form>

        <p style="text-align:center; margin-top:20px; font-size:14px;">
            არ გაქვს ანგარიში? <a href="register.php" style="color:var(--accent); text-decoration: none;">რეგისტრაცია</a>
        </p>
    </div>
</body>

</html>