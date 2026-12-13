<?php
require "../../config/config.php";
require "../../libs/App.php";

$app = new App();
$app->startingSession();
$cookie = session_get_cookie_params();
$_SESSION = [];
setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
session_destroy();

header('Location: ' . ADMINURL . '/admins/login-admins.php');
exit;
