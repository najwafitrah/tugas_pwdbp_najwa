<?php
session_start();
session_destroy();

header("Location: /db_tiket/login.php");
exit;
?>
