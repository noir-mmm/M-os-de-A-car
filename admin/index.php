<?php 
session_start();

// Verificar se é administrador
if (!isset($_SESSION['admin_logado']) || !$_SESSION['admin_logado']) {
    header('Location: login.php');
    exit;
}

include 'includes/header.php'; 
?>

<main class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-speedometer2"></i> Painel Administrativo</h1>
                <div>
                    <span class="text-muted">Bem-vindo, <?php echo $_SESSION['admin_nome']; ?>!</span>
                    <a href="login.php?logout=1" class="btn btn-outline-danger btn-sm ms-2">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Cards de estatísticas -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>25</h4>
                            <p class="mb-0">Produtos</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-box-seam fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>142</h4>
                            <p class="mb-0">Pedidos</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-cart-check fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>89</h4>
                            <p class="mb-0">Usuários</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-people fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>R$ 2.847</h4>
                            <p class="mb-0">Vendas</p>
                        </div>
                        <div class="align-self-center">
                            <i class="bi bi-currency-dollar fs-1"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Menu de ações -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-box-seam"></i> Gerenciar Produtos</h5>
                </div>
                <div class="card-body">
                    <p>Adicione, edite ou remova produtos do catálogo.</p>
                    <div class="d-grid gap-2">
                        <a href="produtos.php" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Gerenciar Produtos
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-cart-check"></i> Gerenciar Pedidos</h5>
                </div>
                <div class="card-body">
                    <p>Visualize e gerencie os pedidos dos clientes.</p>
                    <div class="d-grid gap-2">
                        <a href="pedidos.php" class="btn btn-success">
                            <i class="bi bi-list-check"></i> Ver Pedidos
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-people"></i> Gerenciar Usuários</h5>
                </div>
                <div class="card-body">
                    <p>Visualize e gerencie os usuários cadastrados.</p>
                    <div class="d-grid gap-2">
                        <a href="usuarios.php" class="btn btn-warning">
                            <i class="bi bi-person-gear"></i> Gerenciar Usuários
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-graph-up"></i> Relatórios</h5>
                </div>
                <div class="card-body">
                    <p>Visualize relatórios de vendas e estatísticas.</p>
                    <div class="d-grid gap-2">
                        <a href="relatorios.php" class="btn btn-info">
                            <i class="bi bi-bar-chart"></i> Ver Relatórios
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Atividade recente -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-clock-history"></i> Atividade Recente</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Novo pedido #142</strong>
                                <br><small class="text-muted">João Silva - R$ 45,90</small>
                            </div>
                            <small class="text-muted">2 min atrás</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Produto adicionado</strong>
                                <br><small class="text-muted">Torta de Chocolate</small>
                            </div>
                            <small class="text-muted">15 min atrás</small>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Novo usuário cadastrado</strong>
                                <br><small class="text-muted">Maria Santos</small>
                            </div>
                            <small class="text-muted">1 hora atrás</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>

