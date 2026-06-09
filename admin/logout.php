<?php
include "autoloader.php";
$session = new Admin\Lib\Session();

$session->logout();
header("Location: ../login.php");