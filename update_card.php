<?php
// Mostrar erros (apenas para ambiente de desenvolvimento)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db_connect.php'; // Certifique-se que este ficheiro define $conn e conecta à DB



// --- INICIALIZAÇÃO DAS VARIÁVEIS DE MENSAGEM ---
$status_message = '';
$status_type = '';
// --- FIM DA INICIALIZAÇÃO ---

// Recebe dados do formulário via POST
$id = $_POST['id'] ?? null;
$nome = $_POST['nome'] ?? '';
$descricao = $_POST['descricao'] ?? '';
$tipo_cabelo = $_POST['tipo_cabelo'] ?? '';
$duracao_estimada = $_POST['duracao_estimada'] ?? '';
$preco = $_POST['preco'] ?? '';
$imagem_url = $_POST['imagem_url'] ?? '';
$barbeiros_selecionados = $_POST['barbeiros'] ?? []; // Array de IDs de barbeiros selecionados (checkboxes)

// Validação mínima
if (empty($nome) || empty($tipo_cabelo) || empty($duracao_estimada) || empty($preco)) {
    $status_message = "Todos os campos obrigatórios (Nome, Tipo de Cabelo, Duração, Preço) devem ser preenchidos.";
    $status_type = 'error';
} else {
    // Iniciar uma transação para garantir a consistência dos dados
    $conn->begin_transaction();
    try {
        if ($id) { // Modo de ATUALIZAÇÃO (UPDATE)
            // 1. Atualizar a tabela 'barbearia_tipos'
            $stmt_update_tipo = $conn->prepare("UPDATE barbearia_tipos SET nome = ?, descricao = ?, tipo_cabelo = ?, duracao_estimada = ?, preco = ? WHERE id = ?");
            if (!$stmt_update_tipo) {
                throw new Exception("Erro na preparação da query de atualização de barbearia_tipos: " . $conn->error);
            }
            // 's' para string, 's' para string, 's' para string, 'i' para int, 'd' para double/decimal, 'i' para int (ID)
            $stmt_update_tipo->bind_param("sssidi", $nome, $descricao, $tipo_cabelo, $duracao_estimada, $preco, $id);
            if (!$stmt_update_tipo->execute()) {
                throw new Exception("Erro na execução da query de atualização de barbearia_tipos: " . $stmt_update_tipo->error);
            }
            $stmt_update_tipo->close();

            // 2. Atualizar/Inserir na tabela 'barbearia_tipos_imagens'
            if (!empty($imagem_url)) {
                // Primeiro, verificar se já existe uma imagem para este barbearia_tipo_id
                $stmt_check_img = $conn->prepare("SELECT id FROM barbearia_tipos_imagens WHERE barbearia_tipo_id = ? LIMIT 1");
                $stmt_check_img->bind_param("i", $id);
                $stmt_check_img->execute();
                $res_check_img = $stmt_check_img->get_result();

                if ($res_check_img->num_rows > 0) {
                    // Já existe, então atualiza o URL da primeira imagem encontrada
                    $stmt_update_img = $conn->prepare("UPDATE barbearia_tipos_imagens SET url_imagem = ? WHERE barbearia_tipo_id = ? LIMIT 1");
                    $stmt_update_img->bind_param("si", $imagem_url, $id);
                    if (!$stmt_update_img->execute()) {
                        throw new Exception("Erro ao atualizar imagem: " . $stmt_update_img->error);
                    }
                    $stmt_update_img->close();
                } else {
                    // Não existe, então insere uma nova imagem
                    $stmt_insert_img = $conn->prepare("INSERT INTO barbearia_tipos_imagens (barbearia_tipo_id, url_imagem, ordem) VALUES (?, ?, 1)");
                    $stmt_insert_img->bind_param("is", $id, $imagem_url);
                    if (!$stmt_insert_img->execute()) {
                        throw new Exception("Erro ao inserir imagem: " . $stmt_insert_img->error);
                    }
                    $stmt_insert_img->close();
                }
                $stmt_check_img->close();
            } else {
                // Se a URL da imagem for vazia, apaga as imagens existentes para este barbearia_tipo_id
                $stmt_delete_img = $conn->prepare("DELETE FROM barbearia_tipos_imagens WHERE barbearia_tipo_id = ?");
                $stmt_delete_img->bind_param("i", $id);
                $stmt_delete_img->execute();
                $stmt_delete_img->close();
            }

            // 3. Atualizar a tabela 'servico_barbeiro' (relações com barbeiros)
            // Primeiro, apagar todas as associações existentes para este serviço
            $stmt_delete_sb = $conn->prepare("DELETE FROM servico_barbeiro WHERE barbearia_tipo_id = ?");
            if (!$stmt_delete_sb) {
                throw new Exception("Erro na preparação da query DELETE em servico_barbeiro: " . $conn->error);
            }
            $stmt_delete_sb->bind_param("i", $id);
            if (!$stmt_delete_sb->execute()) {
                throw new Exception("Erro na execução da query DELETE em servico_barbeiro: " . $stmt_delete_sb->error);
            }
            $stmt_delete_sb->close();

            // Depois, inserir as novas associações (apenas se houver barbeiros selecionados)
            if (!empty($barbeiros_selecionados)) {
                $stmt_insert_sb = $conn->prepare("INSERT INTO servico_barbeiro (barbeiro_id, barbearia_tipo_id) VALUES (?, ?)");
                if (!$stmt_insert_sb) {
                    throw new Exception("Erro na preparação da query INSERT em servico_barbeiro: " . $conn->error);
                }
                foreach ($barbeiros_selecionados as $barbeiro_id) {
                    $stmt_insert_sb->bind_param("ii", $barbeiro_id, $id);
                    if (!$stmt_insert_sb->execute()) {
                        throw new Exception("Erro ao inserir associação em servico_barbeiro para barbeiro ID " . $barbeiro_id . ": " . $stmt_insert_sb->error);
                    }
                }
                $stmt_insert_sb->close();
            }

            $status_message = "Estilo de barba/cabelo atualizado com sucesso!";
            $status_type = 'success';

        } else { // Modo de INSERÇÃO (NOVO REGISTO)

            // 1. Inserir na tabela 'barbearia_tipos'
            $stmt_insert_tipo = $conn->prepare("INSERT INTO barbearia_tipos (nome, descricao, tipo_cabelo, duracao_estimada, preco) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt_insert_tipo) {
                throw new Exception("Erro na preparação da query de inserção de barbearia_tipos: " . $conn->error);
            }
            // 's' para string, 's' para string, 's' para string, 'i' para int, 'd' para double/decimal
            $stmt_insert_tipo->bind_param("sssid", $nome, $descricao, $tipo_cabelo, $duracao_estimada, $preco);
            if (!$stmt_insert_tipo->execute()) {
                throw new Exception("Erro na execução da query de inserção de barbearia_tipos: " . $stmt_insert_tipo->error);
            }
            $new_barbearia_tipo_id = $conn->insert_id; // Obtém o ID do novo registo inserido
            $stmt_insert_tipo->close();

            // 2. Inserir na tabela 'barbearia_tipos_imagens' se houver URL
            if (!empty($imagem_url)) {
                $stmt_insert_img = $conn->prepare("INSERT INTO barbearia_tipos_imagens (barbearia_tipo_id, url_imagem, ordem) VALUES (?, ?, 1)");
                if (!$stmt_insert_img) {
                    throw new Exception("Erro na preparação da query de inserção de imagem: " . $conn->error);
                }
                $stmt_insert_img->bind_param("is", $new_barbearia_tipo_id, $imagem_url);
                if (!$stmt_insert_img->execute()) {
                    throw new Exception("Erro ao inserir imagem: " . $stmt_insert_img->error);
                }
                $stmt_insert_img->close();
            }

            // 3. Inserir na tabela 'servico_barbeiro' (relações com barbeiros)
            if (!empty($barbeiros_selecionados)) {
                $stmt_insert_sb = $conn->prepare("INSERT INTO servico_barbeiro (barbeiro_id, barbearia_tipo_id) VALUES (?, ?)");
                if (!$stmt_insert_sb) {
                    throw new Exception("Erro na preparação da query INSERT em servico_barbeiro: " . $conn->error);
                }
                foreach ($barbeiros_selecionados as $barbeiro_id) {
                    $stmt_insert_sb->bind_param("ii", $barbeiro_id, $new_barbearia_tipo_id);
                    if (!$stmt_insert_sb->execute()) {
                        throw new Exception("Erro ao inserir associação em servico_barbeiro para barbeiro ID " . $barbeiro_id . ": " . $stmt_insert_sb->error);
                    }
                }
                $stmt_insert_sb->close();
            }

            $status_message = "Novo estilo de barba/cabelo adicionado com sucesso!";
            $status_type = 'success';
            // Não é necessário definir $id aqui se for redirecionar, mas mantive por consistência

        }
        $conn->commit(); // Confirma todas as operações se tudo correu bem

    } catch (Exception $e) {
        $conn->rollback(); // Reverte todas as operações se algo deu errado
        $status_message = "Erro na operação: " . $e->getMessage();
        $status_type = 'error';
    }
}

$conn->close();

// --- REDIRECIONAMENTO AUTOMÁTICO ---
// URL para onde redirecionar (Barbeiro.php conforme solicitado)
$redirect_url = 'card_admin.php';

// Adiciona parâmetros de status à URL para exibir a mensagem na página de destino
$redirect_url .= '?status_type=' . urlencode($status_type) . '&status_message=' . urlencode($status_message);

header('Location: ' . $redirect_url);
exit(); // Importante para garantir que o script para de executar aqui
?>