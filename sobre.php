<?php
session_start();
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cssgrid.css">
    
</head>
<header>
    <?php include 'header.php' ?>
</header>

<section class="bloco-estilizado" style="text-align: center; padding: 50px;">
    <img src="style/sobrebd.png" alt="Bloco Imagem" style="width: 50%; height: auto;">
    <div style="width: 50%">
    <h1>Base de dados</h1>
    <h2>Decisões tecnicas e estrutura</h2>
    <p>barbeiros: associa um utilizador à sua função de barbeiro e à tabela de localizacoes.</p>


<p>barbearia_tipos: define os serviços (nome, descrição, duração, preço, tipo de cabelo).</p>

<p>barbearia_tipos_imagens: armazena imagens e metadados associados a cada serviço.</p>

    <h2>
Tipos de dados:</h2>
    <p>enum → estados e papéis de utilizador.</p>
<p>varchar → textos curtos (nomes, emails, telefones).</p>
<p>text → descrições longas de serviços.</p>
<p>decimal → valores monetários.</p>
<p>datetime → gestão de datas de marcações.</p>

       <h3>Tecnologias</h3>
      <p>Base de dados relacional pensada para MySQL/MariaDB.</p>
<p>Estrutura preparada para escalabilidade (um barbeiro pode ter vários serviços, um serviço pode ter vários barbeiros).</p>
<p>Possibilidade de expansão futura (relatórios, pagamentos online, sistema de notificações).</p>

</section>

<div class="sobre-mid-text">
    <h2> Acessos</h2>
    <img src="style/sobreacessos.png" alt="Bloco Imagem">
    <p>Poderá exprimentar o pov de cada utilizador!</p>
</div>
</body>
</html>