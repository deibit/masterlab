<?php
require_once __DIR__ . '/session.php';

$_SESSION = [];

session_destroy();

setcookie("user_info", "", time()-3600);


header("Location: index.php");
exit;
