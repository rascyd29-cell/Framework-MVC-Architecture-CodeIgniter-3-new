<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<h2>Login</h2>

<form method="post" action="<?= base_url('index.php/auth/login') ?>">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

</body>
</html>

<h2>Login</h2>

<form method="post" action="<?= base_url('auth/login') ?>">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button>Login</button>
</form>