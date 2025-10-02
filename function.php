<?php
require_once 'csrfFunctions.php';



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    function verifyCSRF()
    {
        if (isset($_POST['csrf']) && $_POST['csrf'] == $_SESSION['csrf']) { {
                return true;
            }
        } else {
            return false;
        }
    }

    if (verifyCSRF()) {
        deleteAccount($_SESSION['name'], $_SESSION['email'], $_SESSION['password']);
        echo "<h1 style='color: green;'>Account deleted</h1>";
    } else {
        echo "<h1 style='color: red;'>Invalid CSRF token</h1>";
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
    <h1>Dashboard</h1>
    <form action="" method="post">
        <input type="hidden" name="csrf" value="<?php echo generateCSRF(); ?>">
        <input type="submit" name="submit" value="Delete Account">
    </form>
</body>

</html>