<?php 
session_start();

if(!empty($_POST)){
include_once('../conexao.php');

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senhaUsu = $_POST['senha'];
    $confirmar = $_POST['confirmar_senha'];

    if ($senhaUsu !== $confirmar) {
        $mensagem_erro = "As senhas não coincidem!";
    } else {
        try {
            // Inserir usuário
            $stmt = $conn->prepare("INSERT INTO tb_usuario (nome, senha, email) 
                    VALUES (:nome, :senha, :email)");

            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':senha', $senhaUsu);

            $stmt->execute();


            // Criar sessão do usuário
            $_SESSION['usuario_logado'] = true;
            $_SESSION['usuario_nome'] = $nome;
            $_SESSION['usuario_email'] = $email;

            $mensagem_sucesso = "Cadastro realizado com sucesso! Bem-vindo, $nome.";
            $conexao = null;

        } catch (PDOException $e) {
            $mensagem_erro = "Erro ao cadastrar: " . $e->getMessage();
        }
    }
}

// Processar logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: cadastro.php');
    exit;
}

include '../includes/header.php'; 
?>

<main class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if (isset($mensagem_sucesso)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $mensagem_sucesso; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($mensagem_erro)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $mensagem_erro; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado']): ?>
                <!-- Área do usuário cadastrado -->
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-person-check"></i> Conta Criada</h4>
                    </div>
                    <div class="card-body">
                        <h5>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h5>
                        <p class="text-muted">Email: <?php echo $_SESSION['usuario_email']; ?></p>

                        <div class="text-center mt-4">
                            <a href="cadastro.php?logout=1" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Sair
                            </a>
                            <a href="../index.php" class="btn btn-primary ms-2">
                                <i class="bi bi-house"></i> Voltar à Loja
                            </a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Formulário de cadastro -->
                <div class="card">
                    <div class="card-header">
                        <h4><i class="bi bi-person-plus"></i> Cadastro</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nome" class="form-label">Nome:</label>
                                <input type="text" class="form-control" id="nome" name="nome" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email:</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="senha" class="form-label">Senha:</label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirmar_senha" class="form-label">Confirmar Senha:</label>
                                <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" name="cadastrar" class="btn btn-success">
                                    <i class="bi bi-person-plus"></i> Criar Conta
                                </button>
                            </div>
                        </form>
                        <div class="text-center mt-3">
                            <a href="login.php">Já tem uma conta? Faça login</a>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="../index.php" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar à Loja
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
