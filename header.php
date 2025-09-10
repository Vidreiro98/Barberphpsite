<?php
// header.php
require_once 'db_connect.php';


// Determinar link do logo
$logoLink = 'index.php';
if (basename($_SERVER['PHP_SELF']) == 'index.php') {
    $logoLink = 'Marcacao.php';
} else {
    $logoLink = 'index.php';
}

// Determinar link do usuário
$userLink = isset($_SESSION['utilizadores_tipo_utilizador']) ? 'user.php' : 'login.php';
?>

<header>
    <!-- Coluna Esquerda -->
    <div class="header-left">
        <a id="menu-toggle"><img class="header-menu-icon" src="style/togglemenu.png" alt="menu"></a>
        <div id="header-menu" class="header-menu">
    <ul>
        <?php if (!isset($_SESSION['utilizadores_tipo_utilizador'])): ?>
            <li><a href="sobre.php">Sobre</a></li>
            <li><a href="Marcacao.php">Marcar Já</a></li>
            <li><a href="style.php">Estilos</a></li>
        <?php else: ?>
            <?php switch ($_SESSION['utilizadores_tipo_utilizador']):
                case 'cliente': ?>
                    <li><a href="Marcacao.php">Marcar Já</a></li>
                    <li><a href="style.php">Estilos</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    <?php break;
                case 'barbeiro': ?>
                    <li><a href="calendario.php">Meu Horário</a></li>
                    <li><a href="Barber.php">Lista de Cortes</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    <?php break;
                case 'admin': ?>
                    <li><a href="Marcacao.php">Marcação</a></li>
                    <li><a href="style.php">Estilos</a></li>
                    <li><a href="Barbeiro.php">Lista de Cortes / Editar</a></li>
                    <li><a href="logout.php">Logout</a></li>
                    <?php break;
            endswitch; ?>
        <?php endif; ?>
    </ul>
</div>
    </div>

    <!-- Coluna Centro -->
    <div class="header-center">
        <a href="<?= $logoLink ?>"><img class="logo" src="style/logotipo.jpg" alt="Home"></a>
    </div>

    <!-- Coluna Direita -->
    <div class="header-right">
        <a href="<?= $userLink ?>"><img src="style/user.png" class="dropdown-user-icon" alt="User"></a>
    </div>
</header>

<!-- Menu Mobile -->


<script>
document.getElementById("menu-toggle").addEventListener("click", function() {
    document.getElementById("header-menu").classList.toggle("active");
});
</script>