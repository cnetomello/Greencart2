<?php

$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "greencart"; 

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

?>
