<?php
// crud.php - Processa Edição e Exclusão de Alunos

include 'conexao.php';

// Variáveis de controle
$acao = $_GET['acao'] ?? '';
$id_aluno = (int)($_GET['id'] ?? 0);
$dados_aluno = null;
$mensagem_feedback = '';

// Se a ação for um POST (atualização do formulário de edição)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_atualizar'])) {
    
    // 1. Processar ATUALIZAÇÃO (UPDATE)
    
    $id_aluno = (int)$_POST['id_aluno'];
    $nome = mysqli_real_escape_string($conexao, $_POST['nome_aluno']);
    $data_nasc = mysqli_real_escape_string($conexao, $_POST['data_nascimento']);
    $turma_id = (int)$_POST['turma_id'];
    
    // Converte a data do formato DD/MM/YYYY (do formulário) para YYYY-MM-DD (SQL)
    $data_nasc_sql = date('Y-m-d', strtotime(str_replace('/', '-', $data_nasc)));

    $sql_update = "UPDATE tb_aluno SET 
                    nome_aluno = '$nome', 
                    data_nascimento = '$data_nasc_sql', 
                    turma_id = $turma_id
                   WHERE id_aluno = $id_aluno";
    
    if (mysqli_query($conexao, $sql_update)) {
        // Redireciona para a página principal com status de sucesso
        header("Location: gerenciaraluno.php?status=atualizado");
        exit;
    } else {
        $mensagem_feedback = "❌ Erro ao atualizar aluno: " . mysqli_error($conexao);
    }
} 
// Se a ação for um GET (excluir ou abrir formulário de edição)
else {
    
    if ($acao == 'excluir' && $id_aluno > 0) {
        // 2. Processar EXCLUSÃO (DELETE)
        
        $sql_delete = "DELETE FROM tb_aluno WHERE id_aluno = $id_aluno";
        
        if (mysqli_query($conexao, $sql_delete)) {
            // Redireciona para a página principal com status de exclusão
            header("Location: gerenciaraluno.php?status=excluido");
            exit;
        } else {
            $mensagem_feedback = "❌ Erro ao excluir aluno: " . mysqli_error($conexao);
        }
    
    } elseif ($acao == 'editar' && $id_aluno > 0) {
        // 3. Processar EDIÇÃO (Preparar dados para o formulário)

        // a) Busca os dados do aluno
        $sql_aluno = "SELECT id_aluno, nome_aluno, data_nascimento, turma_id FROM tb_aluno WHERE id_aluno = $id_aluno";
        $resultado_aluno = mysqli_query($conexao, $sql_aluno);
        
        if (mysqli_num_rows($resultado_aluno) == 1) {
            $dados_aluno = mysqli_fetch_assoc($resultado_aluno);
            
            // Ajusta o formato da data para o campo input (DD/MM/YYYY)
            $dados_aluno['data_nascimento'] = date('d/m/Y', strtotime($dados_aluno['data_nascimento']));
        } else {
            die("Aluno não encontrado.");
        }

        // b) Busca todas as turmas para o campo SELECT
        $sql_turmas = "SELECT id_turma, nome_turma FROM tb_turma ORDER BY nome_turma";
        $resultado_turmas = mysqli_query($conexao, $sql_turmas);
        
    } else {
        // ID ou Ação inválida
        // Redireciona de volta para a lista de alunos
        header("Location: index.php");
        exit;
    }
}

// O restante do HTML é exibido APENAS se acao='editar'
if ($acao != 'editar') {
    mysqli_close($conexao);
    exit; // Encerra o script após exclusão ou erro
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Aluno</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1>📚 Sistema CRUD Escolar</h1>
    </header>

    <main class="listagem">
        <h2>✏️ Editando Aluno: <?php echo htmlspecialchars($dados_aluno['nome_aluno']); ?></h2>
        
        <?php if (!empty($mensagem_feedback)): ?>
            <div class="message error"><?php echo $mensagem_feedback; ?></div>
        <?php endif; ?>

        <div class="form-section">
            <form action="crud.php" method="POST">
                <input type="hidden" name="form_atualizar" value="1">
                <input type="hidden" name="id_aluno" value="<?php echo $dados_aluno['id_aluno']; ?>">
                
                <div class="form-group">
                    <label for="nome_aluno">Nome:</label>
                    <input type="text" id="nome_aluno" name="nome_aluno" value="<?php echo htmlspecialchars($dados_aluno['nome_aluno']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="data_nascimento">Data de Nascimento (DD/MM/AAAA):</label>
                    <input type="text" id="data_nascimento" name="data_nascimento" value="<?php echo htmlspecialchars($dados_aluno['data_nascimento']); ?>" required placeholder="Ex: 17/11/2001">
                </div>
                
                <div class="form-group">
                    <label for="turma_id">Turma:</label>
                    <select id="turma_id" name="turma_id" required>
                        <option value="">-- Selecione a Turma --</option>
                        <?php while($turma = mysqli_fetch_assoc($resultado_turmas)): ?>
                            <option value="<?php echo $turma['id_turma']; ?>"
                                <?php if ($dados_aluno['turma_id'] == $turma['id_turma']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($turma['nome_turma']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <button type="submit">Atualizar Aluno</button>
                <a href="index.php" class="btn-excluir" style="padding: 10px; margin-left: 10px; border-radius: 4px; display: inline-block;">Cancelar</a>
            </form>
        </div>
        
    </main>
    
    <footer>
        <p>&copy; 2024 CRUD Simples</p>
    </footer>

    <?php mysqli_close($conexao); ?>
</body>
</html>