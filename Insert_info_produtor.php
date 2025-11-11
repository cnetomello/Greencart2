<?php
include('connexion.php');

$nome_empresa = $_POST['nome_empresa'];
$cnpj         = $_POST['cnpj'];
$email        = $_POST['email'];
$phone        = $_POST['phone'];
$password     = $_POST['pass'];


// Criptografa a senha
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Verificação de email duplicado
$sql1 = "SELECT email_prod FROM infos_prod WHERE email_prod='$email'";
$result_email = $conn->query($sql1);

$sql2 = "SELECT cnpj FROM infos_prod WHERE cnpj='$cnpj'";
$result_cnpj = $conn->query($sql2);

if ($result_email->num_rows > 0) {
    session_start();
    $_SESSION['duplicate_email'] = True;
    header('Location: Cadastro_produtor.php');
} elseif ($result_cnpj->num_rows > 0) {
    session_start();
    $_SESSION['duplicate_cnpj'] = True;
    header('Location: Cadastro_produtor.php');
} else {
    // Inserindo no banco com senha criptografada
    $sql = "INSERT INTO infos_prod(nome_empresa, cnpj, email_prod, fone_prod, pass_prod) 
            VALUES ('$nome_empresa', '$cnpj', '$email', '$phone', '$passwordHash')";

    if ($conn->query($sql) === TRUE) {
        session_start();
        $_SESSION['created'] = True;
        header('Location: Login_test.php');
    }
}

$conn->close();
?>
