<?php 
session_start();

// Verificar se é administrador
if (!isset($_SESSION['admin_logado']) || !$_SESSION['admin_logado']) {
    header('Location: login.php');
    exit;
}

include 'includes/header.php'; 
?>

<main class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-graph-up"></i> Relatórios e Estatísticas</h1>
                <div>
                    <button class="btn btn-success" onclick="exportarRelatorio()">
                        <i class="bi bi-download"></i> Exportar PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtros de período -->
    <div class="row mb-4">
        <div class="col-md-3">
            <label for="dataInicio" class="form-label">Data Início:</label>
            <input type="date" class="form-control" id="dataInicio" value="2024-01-01">
        </div>
        <div class="col-md-3">
            <label for="dataFim" class="form-label">Data Fim:</label>
            <input type="date" class="form-control" id="dataFim" value="2024-01-31">
        </div>
        <div class="col-md-3">
            <label for="tipoRelatorio" class="form-label">Tipo de Relatório:</label>
            <select class="form-select" id="tipoRelatorio">
                <option value="vendas">Vendas</option>
                <option value="produtos">Produtos</option>
                <option value="usuarios">Usuários</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">&nbsp;</label>
            <button class="btn btn-primary w-100" onclick="atualizarRelatorio()">
                <i class="bi bi-arrow-clockwise"></i> Atualizar
            </button>
        </div>
    </div>
    
    <!-- Cards de resumo -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>R$ 12.847,50</h4>
                            <p class="mb-0">Receita Total</p>
                        </div>
                        <i class="bi bi-currency-dollar fs-1"></i>
                    </div>
                    <small class="mt-2 d-block">
                        <i class="bi bi-arrow-up"></i> +15% vs mês anterior
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>342</h4>
                            <p class="mb-0">Pedidos</p>
                        </div>
                        <i class="bi bi-cart-check fs-1"></i>
                    </div>
                    <small class="mt-2 d-block">
                        <i class="bi bi-arrow-up"></i> +8% vs mês anterior
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>R$ 37,56</h4>
                            <p class="mb-0">Ticket Médio</p>
                        </div>
                        <i class="bi bi-graph-up fs-1"></i>
                    </div>
                    <small class="mt-2 d-block">
                        <i class="bi bi-arrow-up"></i> +3% vs mês anterior
                    </small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>89</h4>
                            <p class="mb-0">Novos Clientes</p>
                        </div>
                        <i class="bi bi-people fs-1"></i>
                    </div>
                    <small class="mt-2 d-block">
                        <i class="bi bi-arrow-up"></i> +22% vs mês anterior
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Gráficos -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-bar-chart"></i> Vendas por Dia</h5>
                </div>
                <div class="card-body">
                    <canvas id="graficoVendas" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-pie-chart"></i> Produtos Mais Vendidos</h5>
                </div>
                <div class="card-body">
                    <canvas id="graficoProdutos" width="200" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tabelas de dados -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-trophy"></i> Top 5 Produtos</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Produto</th>
                                    <th>Vendas</th>
                                    <th>Receita</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Bolo de Laranja</td>
                                    <td>45</td>
                                    <td>R$ 1.165,50</td>
                                </tr>
                                <tr>
                                    <td>Brownie Tradicional</td>
                                    <td>38</td>
                                    <td>R$ 703,00</td>
                                </tr>
                                <tr>
                                    <td>Torta de Morango</td>
                                    <td>22</td>
                                    <td>R$ 770,00</td>
                                </tr>
                                <tr>
                                    <td>Cupcake de Baunilha</td>
                                    <td>67</td>
                                    <td>R$ 596,30</td>
                                </tr>
                                <tr>
                                    <td>Pão de Açúcar</td>
                                    <td>31</td>
                                    <td>R$ 372,00</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-star"></i> Top 5 Clientes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Cliente</th>
                                    <th>Pedidos</th>
                                    <th>Total Gasto</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Ana Oliveira</td>
                                    <td>8</td>
                                    <td>R$ 456,80</td>
                                </tr>
                                <tr>
                                    <td>João Silva</td>
                                    <td>5</td>
                                    <td>R$ 234,50</td>
                                </tr>
                                <tr>
                                    <td>Maria Santos</td>
                                    <td>3</td>
                                    <td>R$ 189,70</td>
                                </tr>
                                <tr>
                                    <td>Carlos Ferreira</td>
                                    <td>2</td>
                                    <td>R$ 156,40</td>
                                </tr>
                                <tr>
                                    <td>Pedro Costa</td>
                                    <td>1</td>
                                    <td>R$ 89,90</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Métricas adicionais -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="bi bi-speedometer2"></i> Métricas de Performance</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h4 class="text-primary">94.5%</h4>
                            <p class="mb-0">Taxa de Satisfação</p>
                            <small class="text-muted">Baseado em avaliações</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-success">2.3 dias</h4>
                            <p class="mb-0">Tempo Médio de Entrega</p>
                            <small class="text-muted">Meta: 3 dias</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-info">12.5%</h4>
                            <p class="mb-0">Taxa de Retorno</p>
                            <small class="text-muted">Clientes que voltaram</small>
                        </div>
                        <div class="col-md-3 text-center">
                            <h4 class="text-warning">1.2%</h4>
                            <p class="mb-0">Taxa de Cancelamento</p>
                            <small class="text-muted">Pedidos cancelados</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Incluir Chart.js para os gráficos -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Gráfico de vendas por dia
const ctxVendas = document.getElementById('graficoVendas').getContext('2d');
const graficoVendas = new Chart(ctxVendas, {
    type: 'line',
    data: {
        labels: ['01/01', '02/01', '03/01', '04/01', '05/01', '06/01', '07/01'],
        datasets: [{
            label: 'Vendas (R$)',
            data: [450, 620, 380, 890, 750, 920, 680],
            borderColor: '#007bff',
            backgroundColor: 'rgba(0, 123, 255, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Gráfico de produtos mais vendidos
const ctxProdutos = document.getElementById('graficoProdutos').getContext('2d');
const graficoProdutos = new Chart(ctxProdutos, {
    type: 'doughnut',
    data: {
        labels: ['Bolo de Laranja', 'Brownie', 'Torta de Morango', 'Cupcake', 'Outros'],
        datasets: [{
            data: [45, 38, 22, 67, 28],
            backgroundColor: [
                '#007bff',
                '#28a745',
                '#ffc107',
                '#dc3545',
                '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

function atualizarRelatorio() {
    const dataInicio = document.getElementById('dataInicio').value;
    const dataFim = document.getElementById('dataFim').value;
    const tipo = document.getElementById('tipoRelatorio').value;
    
    alert(`Atualizando relatório de ${tipo} de ${dataInicio} até ${dataFim}`);
    // Aqui seria feita a atualização dos dados via AJAX
}

function exportarRelatorio() {
    alert('Exportando relatório em PDF...');
    // Aqui seria implementada a exportação
}
</script>

<?php include 'includes/footer.php'; ?>

