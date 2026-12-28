<?php
// CONTROLLER: ends the session and goes back to the login page.
session_start();
$_SESSION = [];
session_destroy();

header("Location: ../view/login.php");
exit;
?>
