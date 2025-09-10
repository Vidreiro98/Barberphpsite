<?php
session_start(); 

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('db_connect.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>user</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
    <?php include('header.php'); ?>
    <h2>Bem-vindo, <?php echo $_SESSION['utilizadores_username']; ?>!</h2>
</body>
</html>