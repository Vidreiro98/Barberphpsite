<?php
session_start(); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('db_connect.php');


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];



    // Verifica as credenciais do jogador
    $sql = "SELECT * FROM utilizadores WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $_SESSION['utilizadores_id'] = $row['id'];
        $_SESSION['utilizadores_email'] = $row['email'];  // Definir o email na sessão
        $_SESSION['utilizadores_username'] = $row['username'];
        $_SESSION['utilizadores_tipo_utilizador'] = $row['tipo_utilizador'];
        header("Location: index.php");
        exit();
    } else {
        echo "Email ou password incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssgrid.css">
    <title>Login</title>
</head>
<body>
    <?php include('header.php'); ?>
    <div class="login-container">

    <h2>Login </h2>
    <form method="POST" action="login.php" class="login-form">
        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br>

        <input type="submit" value="Login">
    </form>
    <a href="registar.php" class="login-registar"><h2>Registar</h2></a>
</div>
</body>
</html>


