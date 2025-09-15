<?php
session_start();

if ($_POST['txtUsuario'] == 'Admin' and $_POST['txtClave'] == '1')
    $_SESSION['admin'] = $_POST['txtUsuario'];
else
    $_SESSION['error'] = 'Usuario incorrecto';

header('location:/Zapateria_serv/public/dashboard.php');
?>