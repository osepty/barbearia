<?php
$host = "localhost";
$user = "root"; 
$pass = "Semprejc123!";     
$db   = "barbearia_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro de conexão com o banco de dados. Verifique o XAMPP.");
}
?>