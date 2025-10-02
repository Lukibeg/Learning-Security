<?php
session_start();
function generateCSRF()
{
    $csrf = bin2hex(random_bytes(32));
    $_SESSION['csrf'] = $csrf;
    return $csrf;
}


function deleteAccount($name, $email, $password)
{
    $falseDB['name'] = $name;
    $falseDB['email'] = $email;
    $falseDB['password'] = $password;
}
