<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <form action="register.php" method="post">
        <input type="text" name="email" id="email" placeholder="masukan email">
        <br>
        <input type="password" name="password" id="password" placeholder="masukan password">
        <br>
        <select name="role" id="role" required>
            <option value="admin">Admin</option>
            <option value="mekanik">Mekanik</option>
            <option value="pengguna">Pengguna</option>
        </select>
        <br>
        <br>
        <button type="submit" style="cursor: pointer;">register</button>
    </form>
</body>
</html>