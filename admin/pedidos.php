<?php 
session_start();

// Verificar se é administrador
if (!isset($_SESSION['admin_logado']) || !$_SESSION['admin_logado']) {
    header('Location: login.php');
    exit;
}

// Simulação de pedidos (em um projeto real, isso viria de um banco de dados)
$pedidos = [
    ['id' => 142, 'cliente' => 'João Silva', 'data' => '2024-01-15', 'total' => 45.90, 'status' => 'Pendente', 'itens' => 3],
    ['id' => 141, 'cliente' => 'Maria Santos', 'data' => '2024-01-15', 'total' => 78.50, 'status' => 'Processando', 'itens' => 5],
    ['id' => 140, 'cliente' => 'Pedro Costa', 'data' => '2024-01-14', 'total' => 32.00, 'status' => 'Entregue', 'itens' => 2],
    ['id' => 139, 'cliente' => 'Ana Oliveira', 'data' => '2024-01-14', 'total' => 125.90, 'status' => 'Cancelado', 'itens' => 8],
    ['id' => 138, 'cliente' => 'Carlos Ferreira', 'data' => '2024-01-13', 'total' => 67.40, 'status' => 'Entregue', 'itens' => 4]
];

include 'includes/header.php'; 
?>

<main class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-cart-check"></i> Gerenciar Pedidos</h1>
                <div>
                    <button class="btn btn-success" onclick="alert('Funcionalidade de exportar será implementada!')">
                        <i class="bi bi-download"></i> Exportar
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Estatísticas rápidas -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>1</h4>
                            <p class="mb-0">Pendentes</p>
                        </div>
                        <i class="bi bi-clock fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>1</h4>
                            <p class="mb-0">Processando</p>
                        </div>
                        <i class="bi bi-gear fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>2</h4>
                            <p class="mb-0">Entregues</p>
                        </div>
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>1</h4>
                            <p class="mb-0">Cancelados</p>
                        </div>
                        <i class="bi bi-x-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-3">
            <input type="text" class="form-control" placeholder="Buscar por cliente..." id="buscarPedido">
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filtroStatus">
                <option value="">Todos os status</option>
                <option value="Pendente">Pendente</option>
                <option value="Processando">Processando</option>
                <option value="Entregue">Entregue</option>
                <option value="Cancelado">Cancelado</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" id="filtroData">
        </div>
        <div class="col-md-3">
            <button class="btn btn-outline-secondary w-100" onclick="limparFiltros()">
                <i class="bi bi-arrow-clockwise"></i> Limpar Filtros
            </button>
        </div>
    </div>
    
    <!-- Tabela de pedidos -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Lista de Pedidos</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Pedido #</th>
                                    <th>Cliente</th>
                                    <th>Data</th>
                                    <th>Itens</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($pedidos as $pedido): ?>
                                    <tr>
                                        <td><strong>#<?php echo $pedido['id']; ?></strong></td>
                                        <td><?php echo $pedido['cliente']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($pedido['data'])); ?></td>
                                        <td><?php echo $pedido['itens']; ?> itens</td>
                                        <td><strong>R$ <?php echo number_format($pedido['total'], 2, ',', '.'); ?></strong></td>
                                        <td>
                                            <?php
                                            $statusClass = '';
                                            switch($pedido['status']) {
                                                case 'Pendente': $statusClass = 'bg-warning'; break;
                                                case 'Processando': $statusClass = 'bg-info'; break;
                                                case 'Entregue': $statusClass = 'bg-success'; break;
                                                case 'Cancelado': $statusClass = 'bg-danger'; break;
                                            }
                                            ?>
                                            <span class="badge <?php echo $statusClass; ?>"><?php echo $pedido['status']; ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="Ver Detalhes" 
                                                        data-bs-toggle="modal" data-bs-target="#modalDetalhes" 
                                                        onclick="verDetalhes(<?php echo $pedido['id']; ?>)">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-success dropdown-toggle" 
                                                            data-bs-toggle="dropdown" title="Alterar Status">
                                                        <i class="bi bi-gear"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#" onclick="alterarStatus(<?php echo $pedido['id']; ?>, 'Pendente')">
                                                            <i class="bi bi-clock text-warning"></i> Pendente
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="alterarStatus(<?php echo $pedido['id']; ?>, 'Processando')">
                                                            <i class="bi bi-gear text-info"></i> Processando
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="alterarStatus(<?php echo $pedido['id']; ?>, 'Entregue')">
                                                            <i class="bi bi-check-circle text-success"></i> Entregue
                                                        </a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" onclick="alterarStatus(<?php echo $pedido['id']; ?>, 'Cancelado')">
                                                            <i class="bi bi-x-circle text-danger"></i> Cancelar
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Modal para detalhes do pedido -->
<div class="modal fade" id="modalDetalhes" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalhes do Pedido #<span id="numeroPedido"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Informações do Cliente</h6>
                        <p><strong>Nome:</strong> <span id="nomeCliente"></span></p>
                        <p><strong>Email:</strong> cliente@exemplo.com</p>
                        <p><strong>Telefone:</strong> (11) 99999-9999</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Informações do Pedido</h6>
                        <p><strong>Data:</strong> <span id="dataPedido"></span></p>
                        <p><strong>Status:</strong> <span id="statusPedido"></span></p>
                        <p><strong>Total:</strong> <span id="totalPedido"></span></p>
                    </div>
                </div>
                
                <hr>
                
                <h6>Itens do Pedido</h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço Unit.</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="itensPedido">
                            <!-- Itens serão carregados via JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary" onclick="imprimirPedido()">
                    <i class="bi bi-printer"></i> Imprimir
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function verDetalhes(pedidoId) {
    // Simulação de carregamento de detalhes
    document.getElementById('numeroPedido').textContent = pedidoId;
    document.getElementById('nomeCliente').textContent = 'João Silva';
    document.getElementById('dataPedido').textContent = '15/01/2024';
    document.getElementById('statusPedido').textContent = 'Pendente';
    document.getElementById('totalPedido').textContent = 'R$ 45,90';
    
    // Simulação de itens
    const itens = `
        <tr>
            <td>Bolo de Laranja</td>
            <td>1</td>
            <td>R$ 25,90</td>
            <td>R$ 25,90</td>
        </tr>
        <tr>
            <td>Brownie Tradicional</td>
            <td>2</td>
            <td>R$ 10,00</td>
            <td>R$ 20,00</td>
        </tr>
    `;
    document.getElementById('itensPedido').innerHTML = itens;
}

function alterarStatus(pedidoId, novoStatus) {
    if(confirm(`Alterar status do pedido #${pedidoId} para "${novoStatus}"?`)) {
        alert(`Status alterado para: ${novoStatus}`);
        // Aqui seria feita a atualização no banco de dados
        location.reload();
    }
}

function limparFiltros() {
    document.getElementById('buscarPedido').value = '';
    document.getElementById('filtroStatus').value = '';
    document.getElementById('filtroData').value = '';
}

function imprimirPedido() {
    alert('Funcionalidade de impressão será implementada!');
}
</script>

<?php include 'includes/footer.php'; ?>

