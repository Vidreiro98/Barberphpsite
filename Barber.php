<?php
// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once 'db_connect.php';

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}



if (isset($_SESSION['utilizadores_tipo_utilizador']) && $_SESSION['utilizadores_tipo_utilizador'] == 'barbeiro') {
    $tipos_sql = "SELECT DISTINCT tipo_cabelo FROM barbearia_tipos ORDER BY tipo_cabelo ASC";
    $tipos_result = $conn->query($tipos_sql);
        if (!$tipos_result) {
            die("Erro na consulta de tipos: " . $conn->error);
    }

    $filtro_tipo = isset($_GET['tipo_cabelo']) ? $conn->real_escape_string($_GET['tipo_cabelo']) : "barba";
    $id_barbeiro_logado = isset($_SESSION['utilizadores_id']) ? intval($_SESSION['utilizadores_id']) : 0;
    $servicos_do_barbeiro_ids = [];


    if ($filtro_tipo) {
        $sql = "SELECT * FROM barbearia_tipos WHERE tipo_cabelo = '$filtro_tipo' ORDER BY nome ASC";
    } else {
        $sql = "SELECT * FROM barbearia_tipos ORDER BY nome ASC";
    }
    $result = $conn->query($sql);
    if (!$result) {
        die("Erro na consulta: " . $conn->error);
    }

    
    if ($id_barbeiro_logado > 0) {
        $stmt = $conn->prepare("SELECT barbearia_tipo_id FROM servico_barbeiro WHERE barbeiro_id = ?");
        $stmt->bind_param("i", $id_barbeiro_logado);
        $stmt->execute();
        $servicos_barbeiro_result = $stmt->get_result();

        while ($row = $servicos_barbeiro_result->fetch_assoc()) {
            $servicos_do_barbeiro_ids[] = $row['barbearia_tipo_id'];
        }
        $stmt->close();
    }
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
        <?php include 'menu.php' ?>
</header>


<h1>Estilos de Barba</h1>

<hr>

<h2>Filtrar por Tipo de Cabelo</h2>
<hr>
<ul>
<?php while ($tipo = $tipos_result->fetch_assoc()): ?>
    <li>
        <a href="?tipo_cabelo=<?php echo urlencode($tipo['tipo_cabelo']); ?>">
            <?php echo htmlspecialchars($tipo['tipo_cabelo']); ?>
        </a>
    </li>
<?php endwhile; ?>
</ul>

<hr>
    
<?php
if ($filtro_tipo):
    echo "<h2>Mostrando estilos para tipo de cabelo: <em>" . htmlspecialchars($filtro_tipo) . "</em></h2>";
endif;
?>

<?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="card">
            <div class="card_image">
                <?php if (!empty($row['imagem'])): ?>
                    <img src="<?php echo htmlspecialchars($row['imagem']); ?>" alt="<?php echo htmlspecialchars($row['nome']); ?>">
                <?php endif; ?>
            </div>
            <div class="card-content">
                <h2><?php echo htmlspecialchars($row['nome']); ?></h2>
                <p><?php echo nl2br(htmlspecialchars($row['descricao'])); ?></p>

                <h3>Localizações</h3>
                <p><?php echo nl2br(htmlspecialchars($row['localizacao'])); ?></p>

                <h3>Barbeiros</h3>
                <p><?php echo nl2br(htmlspecialchars($row['barbeiros'])); ?></p>

                     <form action="update_barber_tipo_cabelo.php" method="POST">
                         <input type="hidden" name="id_servico_tipo" value="<?php echo htmlspecialchars($row['id']); ?>">

                         <input type="hidden" name="id_barbeiro" value="<?php echo htmlspecialchars($id_barbeiro_logado); ?>">

                         <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">

                         <?php
                         if (is_array($servicos_do_barbeiro_ids) && in_array($row['id'], $servicos_do_barbeiro_ids)) {
                             echo '<input type="hidden" name="acao" value="remover">'; // Define a ação como 'remover'.
                             echo '<button type="submit" class="remover">Remover da Minha Lista</button>';
                         } else {
                             echo '<input type="hidden" name="acao" value="adicionar">'; // Define a ação como 'adicionar'.
                             echo '<button type="submit" class="adicionar">Adicionar à Minha Lista</button>';
                         }
                         ?>
                 </form>
            </div>
        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p>Nenhum estilo de barba encontrado<?php echo $filtro_tipo ? " para este tipo de cabelo." : "."; ?></p>
<?php endif; ?>

<?php $conn->close(); ?>

<script>
const toggle = document.querySelector(".logo");
const menu = document.getElementById("mobile-menu");

toggle?.addEventListener("click", () => {
    menu.classList.toggle("active");
});
</script>

</body>
</html>
<?php
} else {
    header("location: login.php");
    exit(); // Sai do script se o tipo de utilizador não for 'admin' ou se a sessão não estiver definida
}
?>