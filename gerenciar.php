<?php
// gerenciarprofessor.php (Gerencia Professores E Turmas)
include 'conexao.php';

// Ativar a exibição de erros (Útil para depuração)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// 1. Determina a entidade (Professor ou Turma)
$entidade = $_GET['entidade'] ?? 'professor'; // Padrão: professor

if ($entidade != 'professor' && $entidade != 'turma') {
    die("Entidade inválida.");
}

// Variáveis de controle e feedback
$mensagem_feedback = '';
$acao = $_GET['acao'] ?? '';
$id = (int)($_GET['id'] ?? 0);
$dados_edicao = null; // Armazena dados do item a ser editado

// --- 2. Lógica de EXCLUSÃO (DELETE) ---
if ($acao == 'excluir' && $id > 0) {
    $tabela = ($entidade == 'professor') ? 'tb_professor' : 'tb_turma';
    $campo_id = ($entidade == 'professor') ? 'id_professor' : 'id_turma';
    
    // ATENÇÃO: Se for excluir uma Turma, deve-se verificar se há alunos ligados a ela
    if ($entidade == 'turma') {
        $sql_verificar_alunos = "SELECT COUNT(*) AS total FROM tb_aluno WHERE turma_id = $id";
        $resultado_verificar = mysqli_query($conexao, $sql_verificar_alunos);
        $dados_contagem = mysqli_fetch_assoc($resultado_verificar);

        if ($dados_contagem['total'] > 0) {
            $mensagem_feedback = "❌ Erro: Não é possível excluir esta Turma. Existem {$dados_contagem['total']} alunos cadastrados nela.";
        } else {
            $sql_delete = "DELETE FROM $tabela WHERE $campo_id = $id";
            if (mysqli_query($conexao, $sql_delete)) {
                $tipo = ($entidade == 'professor') ? 'Professor' : 'Turma';
                header("Location: gerenciar.php?entidade=$entidade&status=$tipo Excluído");
                exit;
            } else {
                $mensagem_feedback = "❌ Erro ao excluir: " . mysqli_error($conexao);
            }
        }
    } else {
        // Exclusão de Professor ou Turma sem alunos
        $sql_delete = "DELETE FROM $tabela WHERE $campo_id = $id";
        if (mysqli_query($conexao, $sql_delete)) {
            $tipo = ($entidade == 'professor') ? 'Professor' : 'Turma';
            header("Location: gerenciar.php?entidade=$entidade&status=$tipo Excluído");
            exit;
        } else {
            $mensagem_feedback = "❌ Erro ao excluir: " . mysqli_error($conexao);
        }
    }
}

// --- 3. Lógica para buscar dados para EDIÇÃO (SELECT) ---
if ($acao == 'editar' && $id > 0) {
    if ($entidade == 'professor') {
        $sql = "SELECT id_professor, nome_professor, disciplina FROM tb_professor WHERE id_professor = $id";
        $resultado = mysqli_query($conexao, $sql);
        if (mysqli_num_rows($resultado) == 1) {
            $dados_edicao = mysqli_fetch_assoc($resultado);
        }
    } elseif ($entidade == 'turma') {
        $sql = "SELECT id_turma, nome_turma, ano_letivo, professor_id FROM tb_turma WHERE id_turma = $id";
        $resultado = mysqli_query($conexao, $sql);
        if (mysqli_num_rows($resultado) == 1) {
            $dados_edicao = mysqli_fetch_assoc($resultado);
        }
        // Também carrega professores para o campo SELECT
        $sql_professores = "SELECT id_professor, nome_professor FROM tb_professor ORDER BY nome_professor";
        $resultado_professores = mysqli_query($conexao, $sql_professores);
    }
}

// --- 4. Lógica de ATUALIZAÇÃO (Processar POST do formulário de Edição) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_atualizar'])) {
    
    // REDEFININDO A ENTIDADE, POIS O POST NÃO TRAZ O PARÂMETRO URL
    $entidade = $_POST['entidade_atual'] ?? 'professor'; 

    if ($entidade == 'professor') {
        $id_professor = (int)$_POST['id_professor'];
        $nome = mysqli_real_escape_string($conexao, $_POST['nome_professor']);
        $disciplina = mysqli_real_escape_string($conexao, $_POST['disciplina']);
        
        $sql_update = "UPDATE tb_professor SET 
                        nome_professor = '$nome', 
                        disciplina = '$disciplina' 
                       WHERE id_professor = $id_professor";
        
        if (mysqli_query($conexao, $sql_update)) {
            header("Location: gerenciar.php?entidade=professor&status=Professor Atualizado");
            exit;
        } else {
            $mensagem_feedback = "❌ Erro ao atualizar professor: " . mysqli_error($conexao);
        }
    } elseif ($entidade == 'turma') {
        $id_turma = (int)$_POST['id_turma'];
        $nome = mysqli_real_escape_string($conexao, $_POST['nome_turma']);
        $ano_letivo = (int)$_POST['ano_letivo'];
        $professor_id = (int)$_POST['professor_id'];
        
        $sql_update = "UPDATE tb_turma SET 
                        nome_turma = '$nome', 
                        ano_letivo = $ano_letivo, 
                        professor_id = $professor_id
                       WHERE id_turma = $id_turma";
        
        if (mysqli_query($conexao, $sql_update)) {
            header("Location: gerenciar.php?entidade=turma&status=Turma Atualizada");
            exit;
        } else {
            $mensagem_feedback = "❌ Erro ao atualizar turma: " . mysqli_error($conexao);
        }
    }
}

// --- 5. Prepara os dados para a LISTAGEM ---
if ($entidade == 'professor') {
    $titulo = 'Professores';
    $icone = '🧑‍🏫';
    $sql_listagem = "SELECT id_professor, nome_professor, disciplina FROM tb_professor ORDER BY nome_professor";
    $resultado_listagem = mysqli_query($conexao, $sql_listagem);
} elseif ($entidade == 'turma') {
    $titulo = 'Turmas';
    $icone = '🏫';
    $sql_listagem = "SELECT 
                        T.id_turma, 
                        T.nome_turma, 
                        T.ano_letivo, 
                        P.nome_professor 
                     FROM 
                        tb_turma T
                     LEFT JOIN 
                        tb_professor P ON T.professor_id = P.id_professor
                     ORDER BY 
                        T.nome_turma";
    $resultado_listagem = mysqli_query($conexao, $sql_listagem);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar <?php echo $titulo; ?></title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1>Gerenciamento de Professores e Turma</h1>
    </header>

    <main class="listagem">
        <h2><?php echo $icone; ?> Gerenciar <?php echo $titulo; ?></h2>

        <div class="action-bar" style="margin-bottom: 30px; justify-content: start;">
            <a href="gerenciar.php?entidade=professor" 
               class="btn-acao <?php if ($entidade == 'professor') echo 'btn-novo'; ?>"
               style="background-color: <?php echo ($entidade == 'professor' ? '#2ecc71' : '#3498db'); ?>;">
               🧑‍🏫 Professores
            </a>
            <a href="gerenciar.php?entidade=turma" 
               class="btn-acao <?php if ($entidade == 'turma') echo 'btn-novo'; ?>"
               style="background-color: <?php echo ($entidade == 'turma' ? '#2ecc71' : '#3498db'); ?>;">
               🏫 Turmas
            </a>
        </div>
        
        <?php 
        // Exibe mensagem de feedback (exclusão, atualização, etc.)
        if (!empty($mensagem_feedback)): ?>
            <div class="message error"><?php echo $mensagem_feedback; ?></div>
        <?php elseif (isset($_GET['status'])): ?>
             <div class="message success">✅ <?php echo htmlspecialchars($_GET['status']); ?>!</div>
        <?php endif; ?>

        <?php if ($acao == 'editar' && $dados_edicao): ?>
            <div class="form-section" style="margin-bottom: 40px;">
                <h3>✏️ Editando <?php echo ($entidade == 'professor' ? 'Professor' : 'Turma'); ?></h3>
                
                <form action="gerenciar.php?entidade=<?php echo $entidade; ?>" method="POST">
                    <input type="hidden" name="form_atualizar" value="1">
                    <input type="hidden" name="entidade_atual" value="<?php echo $entidade; ?>"> 
                    
                    <?php if ($entidade == 'professor'): ?>
                        <input type="hidden" name="id_professor" value="<?php echo $dados_edicao['id_professor']; ?>">
                        <div class="form-group">
                            <label for="nome_professor">Nome:</label>
                            <input type="text" id="nome_professor" name="nome_professor" value="<?php echo htmlspecialchars($dados_edicao['nome_professor']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="disciplina">Disciplina:</label>
                            <input type="text" id="disciplina" name="disciplina" value="<?php echo htmlspecialchars($dados_edicao['disciplina']); ?>" required>
                        </div>

                    <?php elseif ($entidade == 'turma'): ?>
                        <input type="hidden" name="id_turma" value="<?php echo $dados_edicao['id_turma']; ?>">
                        <div class="form-group">
                            <label for="nome_turma">Nome da Turma:</label>
                            <input type="text" id="nome_turma" name="nome_turma" value="<?php echo htmlspecialchars($dados_edicao['nome_turma']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="ano_letivo">Ano Letivo:</label>
                            <input type="number" id="ano_letivo" name="ano_letivo" value="<?php echo htmlspecialchars($dados_edicao['ano_letivo']); ?>" required>
                        </div>
                         <div class="form-group">
                            <label for="professor_id">Professor Responsável:</label>
                            <select id="professor_id" name="professor_id" required>
                                <option value="">-- Selecione --</option>
                                <?php // Recarrega os professores
                                if (!isset($resultado_professores)) {
                                    $sql_professores = "SELECT id_professor, nome_professor FROM tb_professor ORDER BY nome_professor";
                                    $resultado_professores = mysqli_query($conexao, $sql_professores);
                                }
                                mysqli_data_seek($resultado_professores, 0); 
                                while($prof = mysqli_fetch_assoc($resultado_professores)): ?>
                                    <option value="<?php echo $prof['id_professor']; ?>"
                                        <?php if (isset($dados_edicao['professor_id']) && $dados_edicao['professor_id'] == $prof['id_professor']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($prof['nome_professor']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                    <?php endif; ?>

                    <button type="submit">Atualizar <?php echo ($entidade == 'professor' ? 'Professor' : 'Turma'); ?></button>
                    <a href="gerenciar.php?entidade=<?php echo $entidade; ?>" class="btn-excluir" style="padding: 10px; margin-left: 10px; border-radius: 4px; display: inline-block;">Cancelar</a>
                </form>
            </div>
        <?php endif; ?>
        
        <?php if (mysqli_num_rows($resultado_listagem) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <?php if ($entidade == 'professor'): ?>
                        <th>Disciplina</th>
                    <?php elseif ($entidade == 'turma'): ?>
                        <th>Ano Letivo</th>
                        <th>Professor Responsável</th>
                    <?php endif; ?>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while($item = mysqli_fetch_assoc($resultado_listagem)): ?>
                <tr>
                    <?php if ($entidade == 'professor'): ?>
                        <td><?php echo $item['id_professor']; ?></td>
                        <td><?php echo htmlspecialchars($item['nome_professor']); ?></td>
                        <td><?php echo htmlspecialchars($item['disciplina']); ?></td>
                        <?php $id_item = $item['id_professor']; ?>
                    <?php elseif ($entidade == 'turma'): ?>
                        <td><?php echo $item['id_turma']; ?></td>
                        <td><?php echo htmlspecialchars($item['nome_turma']); ?></td>
                        <td><?php echo htmlspecialchars($item['ano_letivo']); ?></td>
                        <td><?php echo htmlspecialchars($item['nome_professor'] ?? 'N/A'); ?></td>
                        <?php $id_item = $item['id_turma']; ?>
                    <?php endif; ?>

                    <td class="acoes">
                        <a href="gerenciar.php?entidade=<?php echo $entidade; ?>&acao=editar&id=<?php echo $id_item; ?>" class="btn-editar">Editar</a>
                        <a href="gerenciar.php?entidade=<?php echo $entidade; ?>&acao=excluir&id=<?php echo $id_item; ?>" 
                           class="btn-excluir" 
                           onclick="return confirm('Tem certeza que deseja EXCLUIR este registro?');">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="message error" style="text-align: center;">Nenhum registro encontrado.</div>
        <?php endif; ?>
        
        <div class="action-bar" style="margin-top: 25px;">
            <a href="index.html" class="btn-acao btn-voltar">Menu Principal</a>
            <a href="cadastro.php" class="btn-acao btn-novo">Cadastrar Novo</a> 
        </div>
    </main>
    <?php mysqli_close($conexao); ?>
</body>
</html>