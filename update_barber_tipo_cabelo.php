<?php

if (!isset($_SESSION['utilizadores_tipo_utilizador']) || $_SESSION['utilizadores_tipo_utilizador'] != 'barbeiro') {
    header("Location: login.php?feedback_status=error&feedback_msg=" . urlencode("Acesso não autorizado para esta ação."));
    exit();
}

//id do barbeiro
$id_barbeiro_logado = isset($_SESSION['utilizadores_id']) ? intval($_SESSION['utilizadores_id']) : 0;
if ($id_barbeiro_logado === 0) {
    header("Location: login.php?feedback_status=error&feedback_msg=" . urlencode("ID do barbeiro não encontrado na sessão. Por favor, faça login novamente."));
    exit();
}


$redirect_url = isset($_POST['redirect_url']) ? htmlspecialchars($_POST['redirect_url']) : 'barber.php';
$id_servico_tipo = isset($_POST['id_servico_tipo']) ? filter_var($_POST['id_servico_tipo'], FILTER_VALIDATE_INT) : false;
$id_barbeiro_from_post = isset($_POST['id_barbeiro']) ? filter_var($_POST['id_barbeiro'], FILTER_VALIDATE_INT) : false;
$acao = isset($_POST['acao']) ? $_POST['acao'] : '';

// --- VALIDAÇÕES DE SEGURANÇA E CONSISTÊNCIA ---
if ($id_barbeiro_from_post === false || $id_barbeiro_from_post !== $id_barbeiro_logado) {
    header("Location: " . $redirect_url . "?feedback_status=error&feedback_msg=" . urlencode("Erro de segurança: ID do barbeiro inconsistente."));
    exit();
}
if ($id_servico_tipo === false || !in_array($acao, ['adicionar', 'remover'])) {
    header("Location: " . $redirect_url . "?feedback_status=error&feedback_msg=" . urlencode("Dados inválidos para a operação."));
    exit();
}

// --- EXECUTAR OPERAÇÃO NA BASE DE DADOS ---
    if ($acao === 'adicionar') {
        $stmt = $conn->prepare("INSERT IGNORE INTO servico_barbeiro (barbeiro_id, barbearia_tipo_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $id_barbeiro_logado, $id_servico_tipo);
        $stmt->execute();
        
    } elseif ($acao === 'remover') {
        $stmt = $conn->prepare("DELETE FROM servico_barbeiro WHERE barbeiro_id = ? AND barbearia_tipo_id = ?");
        $stmt->bind_param("ii", $id_barbeiro_logado, $id_servico_tipo);
        $stmt->execute();
    }
    $stmt->close(); // Fecha o prepared statement após o uso.
    $conn->close();

// --- REDIRECIONAR DE VOLTA PARA A PÁGINA ANTERIOR COM FEEDBACK ---
header("Location: " . $redirect_url );
exit();
?>