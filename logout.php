<?php
session_start();
session_destroy();

$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index';

if ($redirect == 'vulnerable') {
    header("Location: login_vulnerable.php");
} elseif ($redirect == 'secure') {
    header("Location: login_secure.php");
} else {
    header("Location: index.php");
}
exit();
?>