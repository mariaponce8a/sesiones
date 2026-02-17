<?php
require 'config.php';

if (isset($_COOKIE['remember_token'])) {
    setcookie("remember_token", "", time() - 3600, "/");
}

session_unset();
session_destroy();

header("Location: login.php");
exit;
?>