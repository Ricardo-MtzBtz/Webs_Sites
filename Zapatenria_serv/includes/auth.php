<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Si no hay usuario en sesión, redirige al login
if (empty($_SESSION['user'])) {
    header('Location: index.php'); // funciona porque los PHP que lo incluyen viven en /public
    exit;
}
