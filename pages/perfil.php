<?php
session_start();

// Redireciona se não estiver logado
if (!isset($_SESSION['usuario_logado']) || !$_SESSION['usuario_logado']) {
    header('Location: login.php');
    exit;
}

include_once('../conexao.php'); // Conexão com PDO

// Inicializa variáveis
$mensagem_sucesso = '';
$mensagem_erro = '';

// Busca dados do usuário
try {
    $stmt = $conn->prepare("SELECT nome, email FROM tb_usuario WHERE id_usuario = :id");
    $stmt->bindParam(':id', $_SESSION['usuario_id']);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $mensagem_erro = "Usuário não encontrado!";
        $usuario = ['nome' => '', 'email' => ''];
    }
} catch (PDOException $e) {
    $mensagem_erro = "Erro ao acessar o banco: " . $e->getMessage();
}

include '../includes/header.php';
?>

<main class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <?php if ($mensagem_erro): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $mensagem_erro ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h4><i class="bi bi-person-check"></i> Área do Usuário</h4>
                </div>
                <div class="card-body">
                    <h5>Bem-vindo, <?= htmlspecialchars($usuario['nome']) ?>!</h5>
                    <p class="text-muted">Email: <?= htmlspecialchars($usuario['email']) ?></p>

                    <div class="text-center mt-4">
                        <a href="perfil_editar.php" class="btn btn-success">
                            <i class="bi bi-person-gear"></i> Editar Perfil
                        </a>
                        <a href="login.php?logout=1" class="btn btn-danger">
                            <i class="bi bi-box-arrow-right"></i> Sair
                        </a>
                        <a href="../index.php" class="btn btn-primary ms-2">
                            <i class="bi bi-house"></i> Voltar à Loja
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
