<?php
// cadastro.php
include 'conexao.php'; // Inclui seu arquivo de conexão

$mensagem_professor = '';
$mensagem_turma = '';
$mensagem_aluno = '';

// --- Lógica de Cadastro de PROFESSOR ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_professor'])) {
    $nome_professor = mysqli_real_escape_string($conexao, $_POST['nome_professor']);
    $disciplina = mysqli_real_escape_string($conexao, $_POST['disciplina']);

    if (!empty($nome_professor) && !empty($disciplina)) {
        $sql_prof = "INSERT INTO tb_professor (nome_professor, disciplina) VALUES ('$nome_professor', '$disciplina')";
        if (mysqli_query($conexao, $sql_prof)) {
            $mensagem_professor = "✅ Professor **$nome_professor** cadastrado com sucesso!";
        } else {
            $mensagem_professor = "❌ Erro ao cadastrar professor: " . mysqli_error($conexao);
        }
    } else { $mensagem_professor = "⚠️ Preencha todos os campos do Professor."; }
}

// --- Lógica de Cadastro de TURMA ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_turma'])) {
    $nome_turma = mysqli_real_escape_string($conexao, $_POST['nome_turma']);
    $ano_letivo = (int)$_POST['ano_letivo'];
    $professor_id = (int)$_POST['professor_id']; 

    if (!empty($nome_turma) && !empty($ano_letivo) && $professor_id > 0) {
        $sql_turma = "INSERT INTO tb_turma (nome_turma, ano_letivo, professor_id) 
                      VALUES ('$nome_turma', $ano_letivo, $professor_id)";

        if (mysqli_query($conexao, $sql_turma)) {
            $mensagem_turma = "✅ Turma **$nome_turma** cadastrada com sucesso!";
        } else {
            $mensagem_turma = "❌ Erro ao cadastrar turma: " . mysqli_error($conexao);
        }
    } else { $mensagem_turma = "⚠️ Preencha todos os campos da Turma."; }
}

// --- Lógica de Cadastro de ALUNO (NOVO) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['form_aluno'])) {
    $nome_aluno = mysqli_real_escape_string($conexao, $_POST['nome_aluno']);
    $data_nascimento = mysqli_real_escape_string($conexao, $_POST['data_nascimento']);
    $turma_id = (int)$_POST['turma_id']; 

    if (!empty($nome_aluno) && !empty($data_nascimento) && $turma_id > 0) {
        $sql_aluno = "INSERT INTO tb_aluno (nome_aluno, data_nascimento, turma_id) 
                      VALUES ('$nome_aluno', '$data_nascimento', $turma_id)";

        if (mysqli_query($conexao, $sql_aluno)) {
            $mensagem_aluno = "✅ Aluno **$nome_aluno** cadastrado com sucesso!";
        } else {
            $mensagem_aluno = "❌ Erro ao cadastrar aluno: " . mysqli_error($conexao);
        }
    } else { $mensagem_aluno = "⚠️ Preencha todos os campos do Aluno."; }
}


// --- Carrega dados para os SELECTs ---

// 1. Professores (para o formulário de Turma)
$sql_professores = "SELECT id_professor, nome_professor, disciplina FROM tb_professor ORDER BY nome_professor";
$resultado_professores = mysqli_query($conexao, $sql_professores);

// 2. Turmas (para o formulário de Aluno)
$sql_turmas = "SELECT id_turma, nome_turma, ano_letivo FROM tb_turma ORDER BY nome_turma";
$resultado_turmas = mysqli_query($conexao, $sql_turmas);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Professor, Turma e Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1> Cadastro Escolar</h1>
        <nav>
            <a href="index.html">Voltar ao Menu Principal</a>
        </nav>
    </header>

    <main>
        
        <div class="cadastro-container">
            
            <div class="form-section">
                <h3>🧑‍🏫 Cadastrar Professor</h3>

                <?php if (!empty($mensagem_professor)): ?>
                    <div class="message <?php echo strpos($mensagem_professor, '✅') !== false ? 'success' : 'error'; ?>">
                        <?php echo $mensagem_professor; ?>
                    </div>
                <?php endif; ?>

                <form action="cadastro.php" method="POST">
                    <input type="hidden" name="form_professor" value="1">

                    <div class="form-group">
                        <label for="nome_professor">Nome do Professor:</label>
                        <input type="text" id="nome_professor" name="nome_professor" required>
                    </div>

                    <div class="form-group">
                        <label for="disciplina">Disciplina:</label>
                        <input type="text" id="disciplina" name="disciplina" required>
                    </div>

                    <button type="submit">Salvar Professor</button>
                </form>
            </div>

            <div class="form-section">
                <h3>🏫 Cadastrar Turma</h3>

                <?php if (!empty($mensagem_turma)): ?>
                    <div class="message <?php echo strpos($mensagem_turma, '✅') !== false ? 'success' : 'error'; ?>">
                        <?php echo $mensagem_turma; ?>
                    </div>
                <?php endif; ?>

                <form action="cadastro.php" method="POST">
                    <input type="hidden" name="form_turma" value="1">

                    <div class="form-group">
                        <label for="nome_turma">Nome da Turma (Ex: 3º A):</label>
                        <input type="text" id="nome_turma" name="nome_turma" required>
                    </div>

                    <div class="form-group">
                        <label for="ano_letivo">Ano Letivo (Ex: 2025):</label>
                        <input type="number" id="ano_letivo" name="ano_letivo" min="1900" max="2100" required>
                    </div>

                    <div class="form-group">
                        <label for="professor_id">Professor Responsável:</label>
                        <select id="professor_id" name="professor_id" required>
                            <option value="">-- Selecione um Professor --</option>
                            <?php 
                            if (mysqli_num_rows($resultado_professores) > 0) {
                                // mysqli_data_seek( $resultado_professores, 0 ); // Reposiciona o ponteiro se necessário
                                while($prof = mysqli_fetch_assoc($resultado_professores)): ?>
                                    <option value="<?php echo $prof['id_professor']; ?>">
                                        <?php echo htmlspecialchars($prof['nome_professor']) . " (" . htmlspecialchars($prof['disciplina']) . ")"; ?>
                                    </option>
                                <?php endwhile;
                            } else {
                                echo '<option value="" disabled>Nenhum professor cadastrado!</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit">Salvar Turma</button>
                </form>
            </div>

            <div class="form-section">
                <h3>👨‍🎓 Cadastrar Aluno</h3>

                <?php if (!empty($mensagem_aluno)): ?>
                    <div class="message <?php echo strpos($mensagem_aluno, '✅') !== false ? 'success' : 'error'; ?>">
                        <?php echo $mensagem_aluno; ?>
                    </div>
                <?php endif; ?>

                <form action="cadastro.php" method="POST">
                    <input type="hidden" name="form_aluno" value="1">

                    <div class="form-group">
                        <label for="nome_aluno">Nome do Aluno:</label>
                        <input type="text" id="nome_aluno" name="nome_aluno" required>
                    </div>

                    <div class="form-group">
                        <label for="data_nascimento">Data de Nascimento:</label>
                        <input type="date" id="data_nascimento" name="data_nascimento" required>
                    </div>

                    <div class="form-group">
                        <label for="turma_id">Turma:</label>
                        <select id="turma_id" name="turma_id" required>
                            <option value="">-- Selecione a Turma --</option>
                            <?php 
                            if (mysqli_num_rows($resultado_turmas) > 0) {
                                while($turma = mysqli_fetch_assoc($resultado_turmas)): ?>
                                    <option value="<?php echo $turma['id_turma']; ?>">
                                        <?php echo htmlspecialchars($turma['nome_turma']) . " (" . htmlspecialchars($turma['ano_letivo']) . ")"; ?>
                                    </option>
                                <?php endwhile;
                            } else {
                                echo '<option value="" disabled>Nenhuma turma cadastrada!</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <button type="submit">Salvar Aluno</button>
                </form>
            </div>

        </div>

         <div class="action-bar">
            <a href="index.html" class="btn-acao btn-voltar"> Menu Principal</a>
            <a href="gerenciaraluno.php" class="btn-acao btn-novo"> Ver Alunos</a>
        </div>
    </main>
    <?php mysqli_close($conexao); ?>
</body>
</html>