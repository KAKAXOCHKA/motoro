<?php
require_once 'inc/funkcje.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
