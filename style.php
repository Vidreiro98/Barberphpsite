<?php
// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexão à base de dados
require_once 'db_connect.php';

// Verificar se a conexão foi estabelecida
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}


?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Estilos de Barba</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
<header>
    <?php include 'header.php'?>
</header>
   



<?php include 'card.php' ?>

<hr>

<script>
const toggle = document.querySelector(".logo");
const menu = document.getElementById("mobile-menu");

toggle?.addEventListener("click", () => {
    menu.classList.toggle("active");
});
</script>

</body>
</html>
