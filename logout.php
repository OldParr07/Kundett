<?php
include 'config.php';

// Clear session
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;
?>
