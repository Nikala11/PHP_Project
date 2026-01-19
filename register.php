<?php
require_once 'dbhelper.php';
if (isset($_POST['reg'])) {
    $pass = password_hash($_POST['pass'], PASSWORD_DEFAULT);
    $db->query(
        "INSERT INTO user (name, lastname, tel, username, password) VALUES (?,?,?,?,?)",
        [$_POST['n'], $_POST['ln'], $_POST['t'], $_POST['u'], $pass],
        "sssss"
    );
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="form-wrapper">
        <h2 style="text-align:center; margin-bottom:30px;">რეგისტრაცია</h2>
        <form method="post">
            <input type="text" name="n" placeholder="სახელი" required>
            <input type="text" name="ln" placeholder="გვარი" required>
            <input type="text" name="t" placeholder="ტელეფონი" required>
            <input type="text" name="u" placeholder="მომხმარებელი" required>
            <input type="password" name="pass" placeholder="პაროლი" required>
            <button name="reg" class="btn" style="width:100%; margin-top:10px;">შექმნა</button>
        </form>
        <p style="text-align:center; margin-top:20px; font-size:14px;">გაქვთ ანგარიში? <a href="login.php" style="color:var(--accent);">შესვლა</a></p>
    </div>
</body>

</html>