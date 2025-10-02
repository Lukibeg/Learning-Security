<?php
session_start();
$falseDB = [
    "name" => "John Doe",
    "email" => "john@doe.com",
    "password" => "123456"
];
require_once 'csrfFunctions.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (!isset($_POST['csrf'])) {
        echo "<h1 style='color: red;'>Invalid CSRF token</h1>";
        exit;
    }

    $name = filter_var($_POST['name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_SPECIAL_CHARS);
    $csrf = filter_var($_POST['csrf'], FILTER_SANITIZE_SPECIAL_CHARS);


    if ($name == $falseDB['name'] && $email == $falseDB['email'] && $password == $falseDB['password']) {
        echo "<h1 style='color: green;'>Login successful</h1>";
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = $password;
        $_SESSION['csrf'] = $csrf;
        header('Location: function.php', true, 302);
    } else {
        echo "<h1 style='color: red;'>Login failed</h1>";
    }
}


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CSRF</title>
</head>

<body>

    <form action="" method="post">
        <input type="hidden" name="csrf" value="<?php echo generateCSRF(); ?>">
        <input type="text" name="name" placeholder="Name" value="John Doe">
        <input type="email" name="email" placeholder="Email" value="john@doe.com">
        <input type="password" name="password" placeholder="Password" value="123456">
        <input type="submit" name="submit" value="Login">
    </form>

</body>

</html>