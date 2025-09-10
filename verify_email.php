<?php
// Mostrar erros (apenas para ambiente de desenvolvimento)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db_connect.php'; 

if (!isset($_SESSION['utilizadores_tipo_utilizador']) ){ 
    die;
}
Prepare statement de cada elemento 
if(verification="code_generator"){
  $username (prepare statement)
$email (prepare statement)
$password (prepare statement)
$tipo_utilizador= 'cliente'   
}
erro
<header registar.php ></header> //voltar ao registar.php

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
    <header>
    <?php include ="menu.php"?>
    
</body>
</html>