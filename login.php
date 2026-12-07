<?php

session_start();

require_once "koneksi.php";

if (isset($_SESSION["user_id"])) {
    header("location: data.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form login anggota</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input{ width: 320px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 320px; }
        .gagal { background: #e6f4ea; border-left: 5px solid #ff7777; padding: 10px; width: 320px; }
    </style>
</head>
<body>
    <h1>Form Login Anggota</h1>

    <form action="proses_login.php" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password"><br>

        <button type="submit">Login</button>
    </form>
</body>
</html>
