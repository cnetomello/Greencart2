<?php
include('connexion.php');

$email = $_POST['login'];
$senha = $_POST['senha'];

// Busca pelo usuário normal
$sql = "SELECT * FROM infos WHERE email='$email'";
$result = $conn->query($sql);

// Busca pelo produtor
$sql_prod = "SELECT * FROM infos_prod WHERE email_prod='$email'";
$result_prod = $conn->query($sql_prod);

session_start();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hashBanco = $row['pass'];

    // Verifica se a senha digitada confere com o hash
    if (password_verify($senha, $hashBanco)) {
        $array_info = array(
            "id" => $row['id'],
            "first_name" => $row['first_name'],
            "last_name" => $row['last_name'],
            "email" => $row['email'], 
            "phone" => $row['phone'],
            "pass" => $row['pass'],   // cuidado: talvez nem precise salvar o hash na sessão
            "genero" => $row['genero'],
            "balance" => $row['balance']
        );
        $_SESSION['infos_pessoa'] = $array_info;
        $_SESSION['is_produtor'] = false;
        header('Location: index.php');
        exit;
    }
}

// Caso não seja usuário normal, tenta produtor
if ($result_prod->num_rows > 0) {
    $row = $result_prod->fetch_assoc();
    $hashBanco = $row['pass_prod'];

    if (password_verify($senha, $hashBanco)) {
        $array_info_prod = array(
            "id" => $row['id_prod'],
            "nome_empresa" => $row['nome_empresa'],
            "cnpj" => $row['cnpj'],
            "email_prod" => $row['email_prod'],
            "fone_prod" => $row['fone_prod'],
            "pass_prod" => $row['pass_prod'], // idem: hash não precisa ir pra sessão
        );
        $_SESSION['infos_pessoa_prod'] = $array_info_prod;
        $_SESSION['is_produtor'] = true;
        header('Location: index.php');
        exit;
    }
}

// Se chegou até aqui, falhou login
$_SESSION['message'] = True;
header('Location: Login_test.php');
exit;
?>
