<?php
session_start();
$_SESSION = []; // unsets all session variables
session_destroy();

header("Location: index.php");

exit();
?>