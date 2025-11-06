<?php
require __DIR__ . '/../db.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
?>