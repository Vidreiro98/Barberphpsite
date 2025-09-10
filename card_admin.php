<?php
// Mostrar erros (apenas para ambiente de desenvolvimento)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Conexão à base de dados
require_once 'db_connect.php'; // Certifique-se que este ficheiro define $conn e conecta à DB

// Verificar se a conexão foi estabelecida
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// ----------------------------------------------------
// Lógica para determinar o filtro de tipo_cabelo
// ----------------------------------------------------
// Lista de tipos de cabelo permitidos (deve corresponder aos seus dados)
$allowed_types = ['Barba', 'Jovem', 'Adulto_desporto', 'Adulto_formal', 'Eventos_especiais', 'Maduro', 'Esotico', 'Hipster', 'Crianca'];

// Define o tipo de cabelo padrão: 'Barba'
$filter_tipo_cabelo = 'Barba'; 

// Verifica se um tipo_cabelo foi passado via URL e se é um dos tipos permitidos
if (isset($_GET['tipo_cabelo']) && in_array($_GET['tipo_cabelo'], $allowed_types)) {
    $filter_tipo_cabelo = $_GET['tipo_cabelo']; // Se for válido, usa o tipo da URL
}
// Se não houver $_GET['tipo_cabelo'] OU se o valor na URL não for válido,
// $filter_tipo_cabelo permanece 'Barba' (o valor padrão que definimos no início).

// ----------------------------------------------------
// Constrói a query SQL (com filtro opcional)
// ----------------------------------------------------
$sql = "SELECT
            bt.id,
            bt.nome,
            bt.descricao,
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

// Aplica a cláusula WHERE com base no filtro determinado (que nunca será null aqui)
$sql .= " WHERE bt.tipo_cabelo = ?";

$sql .= " GROUP BY bt.id, bt.nome, bt.descricao;";

// ----------------------------------------------------
// Prepara e Executa a Query (Prepared Statement)
// ----------------------------------------------------
$result = false; // Inicializa $result

if ($stmt = $conn->prepare($sql)) {
    // Associa o parâmetro (s = string) ao marcador de posição ?
    $stmt->bind_param("s", $filter_tipo_cabelo);
    
    if ($stmt->execute()) {
        $result = $stmt->get_result(); // Obtém o conjunto de resultados
    } else {
        die("Erro na execução da consulta: " . $stmt->error);
    }
    $stmt->close();
} else {
    die("Erro ao preparar a instrução: " . $conn->error);
}

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Nossos Serviços de Barbearia</title>
    <link rel="stylesheet" href="cssgrid.css">
</head>
<body>
    <a href="add_card.php">Adicionar novo estilo de barba</a>
    <hr>

    <h1>Serviços de <?php echo htmlspecialchars($filter_tipo_cabelo); ?></h1> <nav id="mobile-menu">
        <div>
            <ul class="menu">
                <li><a href='?tipo_cabelo=Crianca' title="Corte Criança"><img src="style/baby-boy.png" alt="Criança"></a></li>
                <li><a href='?tipo_cabelo=Jovem' title="Corte Jovem"><img src="style/boy.png" alt="Jovem"></a></li>
                <li><a href='?tipo_cabelo=Barba' title="Barba"><img src="style/masculine.png" alt="Barba"></a></li>
                <li><a href='?tipo_cabelo=Adulto_desporto' title="Adulto Desporto"><img src="style/running.png" alt="Adulto Desporto"></a></li>
                <li><a href='?tipo_cabelo=Adulto_formal' title="Adulto Formal"><img src="style/formalwear.png" alt="Adulto Formal"></a></li>
                <li><a href='?tipo_cabelo=Eventos_especiais' title="Eventos Especiais"><img src="style/guest.png" alt="Eventos Especiais"></a></li>
                <li><a href='?tipo_cabelo=Maduro' title="Corte Maduro"><img src="style/tax-inspector.png" alt="Maduro"></a></li>
                <li><a href='?tipo_cabelo=Esotico' title="Corte Exótico"><img src="style/afro.png" alt="Exótico"></a></li>
                <li><a href='?tipo_cabelo=Hipster' title="Corte Hipster"><img src="style/fashion.png" alt="Hipster"></a></li>
                </ul>
        </div>
    </nav>

    <div class="cards-container"> 
        <?php if($result->num_rows > 0): ?>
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
                        <a href="add_card.php?id=<?php echo $row['id']; ?>">Editar</a> |
                        <a href="delete_card.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Tem a certeza que quer eliminar este estilo?');">Eliminar</a>
                    </div>

                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Nenhum serviço encontrado para o tipo "<?php echo htmlspecialchars($filter_tipo_cabelo); ?>".</p>
        <?php endif; ?>
    </div>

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
<?php
// Fechar a conexão à base de dados no final do script
$conn->close();
?>