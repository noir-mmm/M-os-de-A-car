<?php
session_start();
include_once('../conexao.php'); // Conexão PDO

$mensagem_erro = '';
$mensagem_sucesso = '';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Processa login
if (!empty($_POST)) {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // Login Admin fixo
    if ($email === 'admin@admin' && $senha === 'admin') {
        $_SESSION['usuario_logado'] = true;
        $_SESSION['usuario_nome'] = 'Administrador';
        $_SESSION['usuario_email'] = $email;
        $_SESSION['usuario_admin'] = true;
        $_SESSION['usuario_id'] = 0;

        header('Location: ../admin/index.php');
        exit;
    }

    try {
        // Login usuário comum
        $stmt = $conn->prepare("SELECT id_usuario, nome, email, senha FROM tb_usuario WHERE email = :email LIMIT 1");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario && $usuario['senha'] === $senha) { // Se estiver usando hash, use password_verify()
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];
            $_SESSION['usuario_admin'] = false;
            $_SESSION['usuario_id'] = $usuario['id_usuario'];

            header('Location: perfil.php');
            exit;
        } else {
            $mensagem_erro = "Email ou senha incorretos!";
        }
    } catch (PDOException $e) {
        $mensagem_erro = "Erro ao acessar o banco: " . $e->getMessage();
    }
}

include '../includes/header.php';
?>

<main class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <?php if ($mensagem_erro): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $mensagem_erro ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-box-arrow-in-right"></i> Login</h4>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email:</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha:</label>
                            <input type="password" class="form-control" id="senha" name="senha" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-3">
                        <a href="cadastro.php">Não tem conta? Cadastre-se</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a href="../index.php" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar à Loja
                </a>
            </div>

        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
