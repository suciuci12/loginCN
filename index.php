<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN PAGE</title>
</head>
<body>
    <H1>LOGIN DISINI</H1>
    <form action="proses_login.php">
        <label>Isi username disini:</label><br><br>
        <input type="text" name="username" placeholder="Username" required><br><br>
        <label>Isi password disini:</label><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <input type="submit" value="LOGIN">

    </form>
</body>
</html>