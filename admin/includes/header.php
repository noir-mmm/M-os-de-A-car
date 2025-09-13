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
            background-color: #f8f9fa;
        }
        .admin-header {
            background: linear-gradient(135deg, #1a434e 0%, #2c5f6b 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .admin-sidebar {
            background: white;
            min-height: calc(100vh - 76px);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar-item {
            padding: 15px 20px;
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .sidebar-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }
        .sidebar-item a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
        }
        .sidebar-item.active {
            background-color: #e3f2fd;
            border-left: 4px solid #1a434e;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <header class="admin-header text-white">
        <div class="container-fluid">
            <div class="row align-items-center py-3">
                <div class="col-6">
                    <h4 class="mb-0">
                        <i class="bi bi-shield-check"></i> 
                        Admin - Mãos de Açúcar
                    </h4>
                </div>
                <div class="col-6 text-end">
                    <div class="dropdown d-inline">
                        <button class="btn btn-link text-white dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo $_SESSION['admin_nome']; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="../index.php" target="_blank">
                                <i class="bi bi-globe"></i> Ver Site
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="login.php?logout=1">
                                <i class="bi bi-box-arrow-right"></i> Sair
                            </a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 p-0">
                <div class="admin-sidebar">
                    <div class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <a href="index.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </div>
                    <div class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'produtos.php' ? 'active' : ''; ?>">
                        <a href="produtos.php">
                            <i class="bi bi-box-seam"></i> Produtos
                        </a>
                    </div>
                    <div class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'pedidos.php' ? 'active' : ''; ?>">
                        <a href="pedidos.php">
                            <i class="bi bi-cart-check"></i> Pedidos
                        </a>
                    </div>
                    <div class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
                        <a href="usuarios.php">
                            <i class="bi bi-people"></i> Usuários
                        </a>
                    </div>
                    <div class="sidebar-item <?php echo basename($_SERVER['PHP_SELF']) == 'relatorios.php' ? 'active' : ''; ?>">
                        <a href="relatorios.php">
                            <i class="bi bi-graph-up"></i> Relatórios
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-10">

