<?php
// Mostrar erros
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

require_once 'db_connect.php';

if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

if (isset($_SESSION['utilizadores_tipo_utilizador']) && $_SESSION['utilizadores_tipo_utilizador'] == 'admin') {
    // Obter lista única de tipos de cabelo para o filtro
    $tipos_sql = "SELECT DISTINCT tipo_cabelo FROM barbearia_tipos ORDER BY tipo_cabelo ASC";
    $tipos_result = $conn->query($tipos_sql);
    if (!$tipos_result) {
        die("Erro na consulta de tipos: " . $conn->error);
    }

    // Verificar se foi passado um tipo de cabelo pela URL
    $filtro_tipo = isset($_GET['tipo_cabelo']) ? $_GET['tipo_cabelo'] : 'Barba';

    // Montar a query principal para obter todos os dados necessários
    $sql = "SELECT
                bt.id,
                bt.nome,
                bt.descricao,
                bt.duracao_estimada,
                bt.preco,
                MIN(bti.url_imagem) AS imagem,
                GROUP_CONCAT(DISTINCT l.nome ORDER BY l.nome SEPARATOR ', ') AS localizacoes,
                GROUP_CONCAT(DISTINCT b.nome ORDER BY b.nome SEPARATOR ', ') AS barbeiros
            FROM
                barbearia_tipos AS bt
            LEFT JOIN
                barbearia_tipos_imagens AS bti ON bt.id = bti.barbearia_tipo_id
            LEFT JOIN
                servico_barbeiro AS sb ON bt.id = sb.barbearia_tipo_id
            LEFT JOIN
                barbeiros AS b ON sb.barbeiro_id = b.id
            LEFT JOIN
                localizacoes AS l ON b.localizacao_id = l.id";

    // Adiciona a cláusula WHERE para filtrar por tipo de cabelo, se existir
    $sql .= " WHERE bt.tipo_cabelo = ?";
    $sql .= " GROUP BY bt.id ORDER BY bt.nome ASC;";

    // Prepara e executa a query usando prepared statements para evitar injeção de SQL
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $filtro_tipo);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
    } else {
        die("Erro ao preparar a instrução SQL: " . $conn->error);
    }
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Estilos de Barbearia</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
    <header>
        <?php include 'header.php' ?>
    </header>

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
    <a href="add_card.php">Adicionar novo estilo</a>

    <?php
    echo "<h2>Mostrando estilos para tipo de cabelo: <em>" . htmlspecialchars($filtro_tipo) . "</em></h2>";
    ?>

    <?php if ($result && $result->num_rows > 0): ?>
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
                    <p><?php echo nl2br(htmlspecialchars($row['localizacoes'])); ?></p>

                    <h3>Barbeiros</h3>
                    <p><?php echo nl2br(htmlspecialchars($row['barbeiros'])); ?></p>
                    
                    <p>
                        Duração Estimada: <?php echo htmlspecialchars($row['duracao_estimada']); ?> min<br>
                        Preço: <?php echo htmlspecialchars($row['preco']); ?> €
                    </p>

                    <a href="add_card.php?id=<?php echo htmlspecialchars($row['id']); ?>">Editar</a> |
                    <a href="delete_card.php?id=<?php echo htmlspecialchars($row['id']); ?>" onclick="return confirm('Tem a certeza que quer eliminar este estilo?');">Eliminar</a>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Nenhum estilo encontrado para este tipo de cabelo.</p>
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
    exit();
}
?>