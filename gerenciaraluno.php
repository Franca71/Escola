<?php
// index.php (Página de Listagem de Alunos)
include 'conexao.php'; 

// ... (Resto do PHP permanece o mesmo) ...

$sql = "SELECT 
            A.id_aluno, 
            A.nome_aluno, 
            A.data_nascimento, 
            T.nome_turma 
        FROM 
            tb_aluno A
        LEFT JOIN 
            tb_turma T ON A.turma_id = T.id_turma
        ORDER BY 
            A.nome_aluno";

$resultado = mysqli_query($conexao, $sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <header>
        <h1> Gerenciamento de Alunos</h1>
        </header>

    <main class="listagem">
        <h2>Lista de Alunos Cadastrados</h2>     
        <?php 
        // Mensagem de feedback de exclusão (se vier do crud.php)
        if (isset($_GET['status']) && $_GET['status'] == 'excluido'): ?>
            <div class="message success">✅ Aluno excluído com sucesso!</div>
        <?php endif; ?>

        <?php if (mysqli_num_rows($resultado) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Data de Nasc.</th>
                    <th>Turma</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while($aluno = mysqli_fetch_assoc($resultado)): 
                ?>
                <tr>
                    <td><?php echo $aluno['id_aluno']; ?></td>
                    <td><?php echo htmlspecialchars($aluno['nome_aluno']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($aluno['data_nascimento'])); ?></td>
                    <td><?php echo htmlspecialchars($aluno['nome_turma'] ?? 'N/A'); ?></td>
                    <td class="acoes">
                        <a href="crud.php?acao=editar&id=<?php echo $aluno['id_aluno']; ?>" class="btn-editar">Editar</a>
                        <a href="crud.php?acao=excluir&id=<?php echo $aluno['id_aluno']; ?>" 
                           class="btn-excluir" 
                           onclick="return confirm('Tem certeza que deseja EXCLUIR o aluno <?php echo $aluno['nome_aluno']; ?>?');">Excluir</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="message error" style="text-align: center;">Nenhum aluno cadastrado no momento.</div>
        <?php endif; ?>
         <div class="action-bar">
            <a href="index.html" class="btn-acao btn-voltar"> Menu Principal</a>
            <a href="cadastro.php" class="btn-acao btn-novo"> Cadastrar Novo</a>
        </div>
    </main>
    
    <?php mysqli_close($conexao); // Fecha a conexão ?>
</body>
</html>