<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mãos de Açúcar</title>
    <!-- Incluir Bootstrap CSS e Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <header class="bg-dark text-white">
        <div class="container">
            <div class="row align-items-center py-3">
                <div class="col-2">
                    <button class="btn btn-link text-white p-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                </div>
                <div class="col-8 text-center">
                    <a href="../index.php" class="text-decoration-none text-white">
                        <img src="../public/images/logo.png" alt="mainlogo" class="header-logo mb-0">
                    </a>
                </div>
                <div class="col-2 text-end">
                    <div class="dropdown d-inline">
                        <button class="btn btn-link text-white p-0 me-2" type="button" data-bs-toggle="dropdown">
                            <?php if (isset($_SESSION['usuario_avatar']) && $_SESSION['usuario_avatar']): ?>
    <img src="<?php echo $_SESSION['usuario_avatar']; ?>" alt="avatar" class="rounded-circle" style="width:28px;height:28px;object-fit:cover;">
<?php else: ?>
    <i class="bi bi-person-circle fs-4"></i>
<?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if (isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado']): ?>
                                <li><span class="dropdown-item-text">Olá, <?php echo $_SESSION['usuario_nome']; ?>!</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="/maos_acucar_site/pages/perfil.php">Meu Perfil</a></li>
                                <li><a class="dropdown-item" href="/maos_acucar_site/pages/login.php?logout=1">Sair</a></li>
                            <?php else: ?>
                                <li><a class="dropdown-item" href="/maos_acucar_site/pages/login.php">Fazer Login</a></li>
                                <li><a class="dropdown-item" href="/maos_acucar_site/pages/cadastro.php">Cadastrar-se</a></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <a href="/maos_acucar_site/pages/cart.php" class="btn btn-link text-white p-0 position-relative">
                        <i class="bi bi-cart fs-4"></i>
                        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?php echo count($_SESSION['cart']); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Offcanvas para a barra lateral -->
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="sidebarMenuLabel">Menu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <a href="/maos_acucar_site/index.php" class="text-decoration-none">
                    <i class="bi bi-house"></i> Página Inicial
                </a>
            </li>
            <li class="list-group-item">
                <a href="/maos_acucar_site/pages/login.php" class="text-decoration-none">
                    <i class="bi bi-person"></i> Login/Cadastro
                </a>
            </li>
            <li class="list-group-item">
                <a href="/maos_acucar_site/pages/cart.php" class="text-decoration-none">
                    <i class="bi bi-cart"></i> Meu Carrinho
                </a>
            </li>
            <li class="list-group-item">
                <a href="#" class="text-decoration-none" onclick="alert('Funcionalidade em desenvolvimento!')">
                    <i class="bi bi-bag-check"></i> Meus Pedidos
                </a>
            </li>
            <li class="list-group-item">
                <a href="#" class="text-decoration-none" onclick="alert('Funcionalidade em desenvolvimento!')">
                    <i class="bi bi-gear"></i> Configurações
                </a>
            </li>
            <li class="list-group-item">
                <a href="#" class="text-decoration-none" onclick="alert('Funcionalidade em desenvolvimento!')">
                    <i class="bi bi-info-circle"></i> Sobre Nós
                </a>
            </li>
        </ul>
    </div>
</div>



