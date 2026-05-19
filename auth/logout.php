<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

session_destroy();
header('Location: /iti-project/index.php?page=home');
exit();
?>