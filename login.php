<?php
require_once "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <label>Username:</label><br>
        <input type="text" name="username" maxlength="50" required>
        <br><br>

        <label>Password:</label><br>
        <input type="password" name="password" maxlength="100" required>
        <br><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>