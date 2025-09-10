<?php
// Este ficheiro 'menu.php' NÃO DEVE TER session_start() aqui!
// Ele deve ser incluído por outras páginas que JÁ INICIARAM A SESSÃO.
// session_start(); // REMOVA ESTA LINHA SE EXISTIR

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'db_connect.php';
?>

<li><a href="index.php"><img class="logo"src='style/logo.png' alt="Home"></a></li>
<nav>
    <ul>
        <li><a href="index.php"><img src='style/logo.png' alt="Home"></a></li>

        <?php 
        if (isset($_SESSION['utilizadores_tipo_utilizador'])) {
            switch ($_SESSION['utilizadores_tipo_utilizador']) {
                case 'barbeiro': ?>
                    <li><a href="calendario.php" title="Agendamentos"><img src="style/agenda.png" alt="Agendamentos"> Meu horario</a></li>
                    <li><a href="Barber.php" title="Styles"><img src="style/agenda.png" alt="Agendamentos"> Lista de cortes</a></li>
                    <li><a href="logout.php" title="Sair da Conta"><img src="style/logout.png" alt="Logout"> Logout</a></li>
                    <?php
                    break;

                case 'cliente': ?>
                    <li><a href="Marcacao.php" title="Marcacao"><img src="style/agenda.png" alt="Marcação"> Marcação</a></li>
                    <li><a href="style.php" title="style"><img src="style/scissors.png" alt="Cortar"> Estilos de Barba</a></li>
                    <li><a href="contact.php" title="contactar"><img src="style/agenda.png" alt="Marcação"> contactar</a></li>
                    <li><a href="logout.php" title="Sair da Conta"><img src="style/logout.png" alt="Logout"> Logout</a></li>
                    <?php
                    break;

                case 'admin': ?>
                    <li><a href="Marcacao.php" title="Marcacao"><img src="style/agenda.png" alt="Marcação"> Marcação</a></li>
                    <li><a href="style.php" title="style"><img src="style/scissors.png" alt="Cortar"> Estilos de Barba</a></li>
                    <li><a href="Barbeiro.php" title="Editar dados"><img src="style/editing.png" alt="Editar Dados"> Editar Dados</a></li>
                    <li><a href="logout.php" title="Sair da Conta"><img src="style/logout.png" alt="Logout"> Logout</a></li>
                    <?php
                    break;
            }
        } else {
            // Default: Menu para utilizadores não logados
            ?>
            <li><a href="style.php" title="style"><img src="style/scissors.png" alt="Cortar"> Estilos de Barba</a></li>
            <li><a href="login.php" title="Login"><img src="style/user.png" alt="Login"> Login</a></li>
            <?php
        }
        ?>
    </ul>
</nav>