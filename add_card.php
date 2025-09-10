<?php
// Mostrar erros (apenas para ambiente de desenvolvimento)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db_connect.php'; // Certifique-se que este ficheiro define $conn e conecta à DB

// Verificar se a conexão foi estabelecida
if ($conn->connect_error) {
    die("Falha na conexão: " . $conn->connect_error);
}

// Inicializa variáveis
$id = $_GET['id'] ?? null;
$nome = '';
$descricao = '';
$tipo_cabelo = '';
$preco = ''; // Adicionei preço, pois está na tabela barbearia_tipos
$duracao_estimada = ''; // Adicionei duracao_estimada

$current_image_url = ''; // Para a imagem existente
$current_barbeiros_ids = []; // Para os IDs dos barbeiros associados
$all_barbeiros = []; // Para popular a lista de barbeiros disponíveis

// Tipos de cabelo permitidos (se 'tipo_cabelo' for ENUM)
$allowed_tipos_cabelo = ['Barba', 'Jovem', 'Adulto_desporto', 'Adulto_formal', 'Eventos_especiais', 'Maduro', 'Esotico', 'Hipster', 'Crianca'];

// --- Carregar Dados se for um ID Existente (Modo Edição) ---
if ($id) {
    // Query para obter detalhes do tipo de barbearia E a sua imagem principal
    $stmt = $conn->prepare("
        SELECT
            bt.id,
            bt.nome,
            bt.descricao,
            bt.tipo_cabelo,
            bt.duracao_estimada,
            bt.preco,
            MIN(bti.url_imagem) AS imagem_principal -- Pega a primeira imagem associada
        FROM
            barbearia_tipos AS bt
        LEFT JOIN
            barbearia_tipos_imagens AS bti ON bt.id = bti.barbearia_tipo_id
        WHERE
            bt.id = ?
        GROUP BY
            bt.id, bt.nome, bt.descricao, bt.tipo_cabelo, bt.duracao_estimada, bt.preco
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $row = $res->fetch_assoc();
        $nome = $row['nome'];
        $descricao = $row['descricao'];
        $tipo_cabelo = $row['tipo_cabelo'];
        $duracao_estimada = $row['duracao_estimada'];
        $preco = $row['preco'];
        $current_image_url = $row['imagem_principal'] ?? ''; // Use ?? para lidar com NULL
    } else {
        // Se o ID não for encontrado, trata como adição
        $id = null;
    }
    $stmt->close();

    // Query para obter os barbeiros ATUALMENTE associados a este tipo de serviço
    if ($id) { // Apenas se o ID ainda for válido
        $stmt_barbeiros = $conn->prepare("
            SELECT
                b.id,
                b.nome
            FROM
                barbeiros AS b
            JOIN
                servico_barbeiro AS sb ON b.id = sb.barbeiro_id
            WHERE
                sb.barbearia_tipo_id = ?
        ");
        $stmt_barbeiros->bind_param("i", $id);
        $stmt_barbeiros->execute();
        $res_barbeiros = $stmt_barbeiros->get_result();
        while ($barbeiro_row = $res_barbeiros->fetch_assoc()) {
            $current_barbeiros_ids[] = $barbeiro_row['id'];
        }
        $stmt_barbeiros->close();
    }
}

// --- Carregar Todos os Barbeiros Disponíveis (para a lista de seleção) ---
$stmt_all_barbeiros = $conn->prepare("SELECT id, nome FROM barbeiros ORDER BY nome ASC");
$stmt_all_barbeiros->execute();
$res_all_barbeiros = $stmt_all_barbeiros->get_result();
while ($b_row = $res_all_barbeiros->fetch_assoc()) {
    $all_barbeiros[] = $b_row;
}
$stmt_all_barbeiros->close();

// --- Fechar Conexão ---
$conn->close();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= $id ? "Editar Estilo de Barba/Cabelo" : "Adicionar Novo Estilo de Barba/Cabelo" ?></title>
<link rel="stylesheet" href="cssgrid.css" />
<style>
    /* Algum CSS básico para melhor visualização do formulário */
    body { font-family: sans-serif; margin: 20px; }
    form { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; }
    input[type="text"],
    textarea,
    select {
        width: calc(100% - 22px); /* Ajuste para padding */
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
    }
    textarea { resize: vertical; }
    button {
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
    }
    button:hover { background-color: #0056b3; }
    .checkbox-group { margin-bottom: 15px; border: 1px solid #ddd; padding: 10px; border-radius: 4px; }
    .checkbox-group label { font-weight: normal; display: inline-block; margin-right: 10px; }
    .checkbox-group input[type="checkbox"] { margin-right: 5px; }
    .current-image { max-width: 150px; height: auto; margin-bottom: 15px; display: block; border: 1px solid #eee; }
</style>
</head>
<body>
    <?php include 'header.php'; ?>
  <h1><?= $id ? "Editar Estilo de Barba/Cabelo" : "Adicionar Novo Estilo de Barba/Cabelo" ?></h1>

  <form action="update_card.php" method="post">
  <?php if ($id): ?>
    <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>" />
  <?php endif; ?>

  <label for="nome">Nome do Serviço:</label><br/>
  <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required><br/><br/>

  <label for="descricao">Descrição:</label><br/>
  <textarea id="descricao" name="descricao" rows="5"><?= htmlspecialchars($descricao) ?></textarea><br/><br/>

    <label for="tipo_cabelo">Tipo de Cabelo:</label><br/>
    <select id="tipo_cabelo" name="tipo_cabelo" required>
        <?php foreach ($allowed_tipos_cabelo as $tc): ?>
            <option value="<?= htmlspecialchars($tc) ?>" <?= ($tc === $tipo_cabelo) ? 'selected' : '' ?>>
                <?= htmlspecialchars($tc) ?>
            </option>
        <?php endforeach; ?>
    </select><br/><br/>

    <label for="duracao_estimada">Duração Estimada (minutos):</label><br/>
    <input type="number" id="duracao_estimada" name="duracao_estimada" value="<?= htmlspecialchars($duracao_estimada) ?>" required><br/><br/>

    <label for="preco">Preço:</label><br/>
    <input type="number" step="0.01" id="preco" name="preco" value="<?= htmlspecialchars($preco) ?>" required><br/><br/>

    <label>Barbeiros que oferecem este serviço:</label><br/>
    <div class="checkbox-group">
        <?php if (!empty($all_barbeiros)): ?>
            <?php foreach ($all_barbeiros as $barbeiro): ?>
                <label>
                    <input type="checkbox"
                           name="barbeiros[]"
                           value="<?= htmlspecialchars($barbeiro['id']) ?>"
                           <?= in_array($barbeiro['id'], $current_barbeiros_ids) ? 'checked' : '' ?>>
                    <?= htmlspecialchars($barbeiro['nome']) ?>
                </label><br>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhum barbeiro registado na base de dados.</p>
        <?php endif; ?>
    </div>
    <br/>

    <label for="imagem_url">URL da Imagem Principal:</label><br/>
    <?php if ($current_image_url): ?>
        <img src="<?= htmlspecialchars($current_image_url) ?>" alt="Imagem Atual" class="current-image"><br/>
        <p>URL atual: <em><?= htmlspecialchars($current_image_url) ?></em></p>
    <?php endif; ?>
    <input type="text" id="imagem_url" name="imagem_url" value="<?= htmlspecialchars($current_image_url) ?>" placeholder="Insira a URL da imagem principal"><br/><br/>
    <small>Nota: Atualmente, só permite uma imagem principal para simplificar a edição.</small>
    <br/><br/>

  <button type="submit"><?= $id ? "Atualizar" : "Adicionar" ?></button>
</form>

</body>
</html>