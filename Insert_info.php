<?php
include('connexion.php');

$first_name = $_POST['first_name'];
$last_name  = $_POST['last_name'];
$email      = $_POST['email'];
$phone      = $_POST['phone'];
$password   = $_POST['pass'];
$genero     = $_POST['gender'];
$balance    = 0;

// Gerar hash seguro da senha
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql1 = "SELECT email FROM infos WHERE email='$email'";
$result = $conn->query($sql1);

if ($result->num_rows > 0) {
    session_start();
    $_SESSION['duplicate'] = True;
    header('Location: Cadastro_test.php');
} else {
    $sql = "INSERT INTO infos(first_name, last_name, email, phone, pass, genero, balance) 
            VALUES ('$first_name', '$last_name', '$email', '$phone', '$passwordHash', '$genero', '$balance')";
    
    if ($conn->query($sql) === TRUE) {
        session_start();
        $_SESSION['created'] = True;
        header('Location: Login_test.php');
    }
}
$conn->close();
?>
