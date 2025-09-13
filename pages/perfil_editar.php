<?php
session_start();

// Redireciona se não estiver logado
if (!isset($_SESSION['usuario_logado']) || !$_SESSION['usuario_logado']) {
    header('Location: login.php');
    exit;
}

include_once('../conexao.php');

$mensagem_sucesso = '';
$mensagem_erro = '';

try {
    // Busca dados atuais
    $stmt = $conn->prepare("SELECT nome, email FROM tb_usuario WHERE id_usuario = :id");
    $stmt->bindParam(':id', $_SESSION['usuario_id']);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $mensagem_erro = "Usuário não encontrado!";
        $usuario = ['nome' => '', 'email' => ''];
    }

    // Atualiza perfil
    if (!empty($_POST)) {
        $nome = $_POST['nome'] ?? '';
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        if (empty($nome) || empty($email)) {
            $mensagem_erro = "Nome e email são obrigatórios!";
        } else {
            if (!empty($senha)) {
                $sql = "UPDATE tb_usuario SET nome = :nome, email = :email, senha = :senha WHERE id_usuario = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':senha', $senha);
            } else {
                $sql = "UPDATE tb_usuario SET nome = :nome, email = :email WHERE id_usuario = :id";
                $stmt = $conn->prepare($sql);
            }

            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':id', $_SESSION['usuario_id']);
            $stmt->execute();

            // Atualiza sessão
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_email'] = $email;

            $mensagem_sucesso = "Perfil atualizado com sucesso!";
            $usuario['nome'] = $nome;
            $usuario['email'] = $email;
        }
    }

} catch (PDOException $e) {
    $mensagem_erro = "Erro ao acessar o banco: " . $e->getMessage();
}

include '../includes/header.php';
?>

<main class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <?php if ($mensagem_sucesso): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= $mensagem_sucesso ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($mensagem_erro): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $mensagem_erro ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-person-gear"></i> Editar Perfil</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="asd" class="form-check-label">TESTE</label><br>
                            <input type="radio" class="form-check-input" name="asd" id="asd">
                            <input type="radio" class="form-check-input" name="asd" id="asd">
                            <input type="radio" class="form-check-input" name="asd" id="asd">
                        </div>

                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome:</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Nova Senha (opcional):</label>
                            <input type="password" class="form-control" id="senha" name="senha">
                            <small class="text-muted">Deixe em branco para manter a senha atual.</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save"></i> Salvar Alterações
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="perfil.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
