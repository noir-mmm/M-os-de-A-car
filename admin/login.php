<?php 
session_start();

// Processar login do admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    
    // Simulação de verificação de login do admin (em um projeto real, isso seria feito com banco de dados)
    if ($email == 'admin@maosdeacucar.com' && $senha == 'admin123') {
        $_SESSION['admin_logado'] = true;
        $_SESSION['admin_nome'] = 'Administrador';
        $_SESSION['admin_email'] = $email;
        header('Location: index.php');
        exit;
    } else {
        $mensagem_erro = "Email ou senha incorretos!";
    }
}

// Processar logout do admin
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Se já estiver logado, redirecionar para o painel
if (isset($_SESSION['admin_logado']) && $_SESSION['admin_logado']) {
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Mãos de Açúcar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a434e 0%, #2c5f6b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.95);
        }
        .login-header {
            background: linear-gradient(135deg, #1a434e 0%, #2c5f6b 100%);
            color: white;
            border-radius: 15px 15px 0 0;
            padding: 2rem;
            text-align: center;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #1a434e;
            box-shadow: 0 0 0 0.2rem rgba(26, 67, 78, 0.25);
        }
        .btn-admin {
            background: linear-gradient(135deg, #1a434e 0%, #2c5f6b 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card login-card">
                    <div class="login-header">
                        <i class="bi bi-shield-lock display-4 mb-3"></i>
                        <h3>Painel Administrativo</h3>
                        <p class="mb-0">Mãos de Açúcar</p>
                    </div>
                    <div class="card-body p-4">
                        <?php if (isset($mensagem_erro)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?php echo $mensagem_erro; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email do Administrador:
                                </label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <small class="form-text text-muted">Teste: admin@maosdeacucar.com</small>
                            </div>
                            
                            <div class="mb-4">
                                <label for="senha" class="form-label">
                                    <i class="bi bi-lock"></i> Senha:
                                </label>
                                <input type="password" class="form-control" id="senha" name="senha" required>
                                <small class="form-text text-muted">Teste: admin123</small>
                            </div>
                            
                            <div class="d-grid mb-3">
                                <button type="submit" name="login" class="btn btn-admin">
                                    <i class="bi bi-box-arrow-in-right"></i> Entrar no Painel
                                </button>
                            </div>
                        </form>
                        
                        <div class="text-center">
                            <a href="../index.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Voltar ao Site
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

