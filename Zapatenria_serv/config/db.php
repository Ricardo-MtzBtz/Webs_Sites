<?php
// Ajusta estos valores según tu WAMP
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = '';           // si tu root tiene contraseña, ponla aquí
$DB_NAME = 'zapateria';  // tu BD

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('Error de conexión MySQL: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');
