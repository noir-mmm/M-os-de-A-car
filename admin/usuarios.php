<?php 
session_start();

// Verificar se é administrador
if (!isset($_SESSION['admin_logado']) || !$_SESSION['admin_logado']) {
    header('Location: login.php');
    exit;
}

// Simulação de usuários (em um projeto real, isso viria de um banco de dados)
$usuarios = [
    ['id' => 1, 'nome' => 'João Silva', 'email' => 'joao@exemplo.com', 'data_cadastro' => '2024-01-10', 'status' => 'Ativo', 'pedidos' => 5],
    ['id' => 2, 'nome' => 'Maria Santos', 'email' => 'maria@exemplo.com', 'data_cadastro' => '2024-01-12', 'status' => 'Ativo', 'pedidos' => 3],
    ['id' => 3, 'nome' => 'Pedro Costa', 'email' => 'pedro@exemplo.com', 'data_cadastro' => '2024-01-08', 'status' => 'Inativo', 'pedidos' => 1],
    ['id' => 4, 'nome' => 'Ana Oliveira', 'email' => 'ana@exemplo.com', 'data_cadastro' => '2024-01-15', 'status' => 'Ativo', 'pedidos' => 8],
    ['id' => 5, 'nome' => 'Carlos Ferreira', 'email' => 'carlos@exemplo.com', 'data_cadastro' => '2024-01-05', 'status' => 'Ativo', 'pedidos' => 2]
];

include 'includes/header.php'; 
?>

<main class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-people"></i> Gerenciar Usuários</h1>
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
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>89</h4>
                            <p class="mb-0">Total de Usuários</p>
                        </div>
                        <i class="bi bi-people fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>84</h4>
                            <p class="mb-0">Usuários Ativos</p>
                        </div>
                        <i class="bi bi-person-check fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>5</h4>
                            <p class="mb-0">Usuários Inativos</p>
                        </div>
                        <i class="bi bi-person-x fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>12</h4>
                            <p class="mb-0">Novos (7 dias)</p>
                        </div>
                        <i class="bi bi-person-plus fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Buscar por nome ou email..." id="buscarUsuario">
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filtroStatus">
                <option value="">Todos os status</option>
                <option value="Ativo">Ativo</option>
                <option value="Inativo">Inativo</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" id="filtroData" placeholder="Data de cadastro">
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100" onclick="limparFiltros()">
                <i class="bi bi-arrow-clockwise"></i> Limpar
            </button>
        </div>
    </div>
    
    <!-- Tabela de usuários -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Lista de Usuários</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Data Cadastro</th>
                                    <th>Pedidos</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($usuarios as $usuario): ?>
                                    <tr>
                                        <td><?php echo $usuario['id']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                <strong><?php echo $usuario['nome']; ?></strong>
                                            </div>
                                        </td>
                                        <td><?php echo $usuario['email']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($usuario['data_cadastro'])); ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo $usuario['pedidos']; ?> pedidos</span>
                                        </td>
                                        <td>
                                            <?php if($usuario['status'] == 'Ativo'): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="Ver Perfil" 
                                                        data-bs-toggle="modal" data-bs-target="#modalUsuario" 
                                                        onclick="verPerfil(<?php echo $usuario['id']; ?>)">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-success" title="Ver Pedidos" 
                                                        onclick="verPedidosUsuario(<?php echo $usuario['id']; ?>)">
                                                    <i class="bi bi-cart-check"></i>
                                                </button>
                                                <div class="btn-group btn-group-sm">
                                                    <button class="btn btn-outline-warning dropdown-toggle" 
                                                            data-bs-toggle="dropdown" title="Ações">
                                                        <i class="bi bi-gear"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <?php if($usuario['status'] == 'Ativo'): ?>
                                                            <li><a class="dropdown-item" href="#" onclick="alterarStatusUsuario(<?php echo $usuario['id']; ?>, 'Inativo')">
                                                                <i class="bi bi-person-x text-warning"></i> Desativar
                                                            </a></li>
                                                        <?php else: ?>
                                                            <li><a class="dropdown-item" href="#" onclick="alterarStatusUsuario(<?php echo $usuario['id']; ?>, 'Ativo')">
                                                                <i class="bi bi-person-check text-success"></i> Ativar
                                                            </a></li>
                                                        <?php endif; ?>
                                                        <li><a class="dropdown-item" href="#" onclick="enviarEmail(<?php echo $usuario['id']; ?>)">
                                                            <i class="bi bi-envelope text-info"></i> Enviar Email
                                                        </a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item" href="#" onclick="excluirUsuario(<?php echo $usuario['id']; ?>)">
                                                            <i class="bi bi-trash text-danger"></i> Excluir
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

<!-- Modal para perfil do usuário -->
<div class="modal fade" id="modalUsuario" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Perfil do Usuário</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <div class="avatar-large mb-3">
                            <i class="bi bi-person-circle display-1"></i>
                        </div>
                        <h5 id="nomeUsuarioModal"></h5>
                        <p class="text-muted" id="emailUsuarioModal"></p>
                    </div>
                    <div class="col-md-8">
                        <h6>Informações Pessoais</h6>
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td id="idUsuarioModal"></td>
                            </tr>
                            <tr>
                                <td><strong>Data de Cadastro:</strong></td>
                                <td id="dataCadastroModal"></td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td id="statusUsuarioModal"></td>
                            </tr>
                            <tr>
                                <td><strong>Total de Pedidos:</strong></td>
                                <td id="totalPedidosModal"></td>
                            </tr>
                            <tr>
                                <td><strong>Último Acesso:</strong></td>
                                <td>Hoje às 14:30</td>
                            </tr>
                        </table>
                        
                        <h6>Estatísticas</h6>
                        <div class="row">
                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h4 class="text-primary">R$ 234,50</h4>
                                        <small>Total Gasto</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-light">
                                    <div class="card-body text-center">
                                        <h4 class="text-success">R$ 46,90</h4>
                                        <small>Ticket Médio</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-primary" onclick="editarUsuario()">
                    <i class="bi bi-pencil"></i> Editar
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
}

.avatar-large {
    color: #6c757d;
}
</style>

<script>
function verPerfil(usuarioId) {
    // Simulação de carregamento de dados do usuário
    document.getElementById('nomeUsuarioModal').textContent = 'João Silva';
    document.getElementById('emailUsuarioModal').textContent = 'joao@exemplo.com';
    document.getElementById('idUsuarioModal').textContent = usuarioId;
    document.getElementById('dataCadastroModal').textContent = '10/01/2024';
    document.getElementById('statusUsuarioModal').innerHTML = '<span class="badge bg-success">Ativo</span>';
    document.getElementById('totalPedidosModal').textContent = '5 pedidos';
}

function verPedidosUsuario(usuarioId) {
    alert(`Redirecionando para pedidos do usuário ${usuarioId}`);
    // Aqui seria redirecionado para a página de pedidos com filtro do usuário
}

function alterarStatusUsuario(usuarioId, novoStatus) {
    if(confirm(`Alterar status do usuário para "${novoStatus}"?`)) {
        alert(`Status alterado para: ${novoStatus}`);
        location.reload();
    }
}

function enviarEmail(usuarioId) {
    alert(`Abrindo editor de email para usuário ${usuarioId}`);
}

function excluirUsuario(usuarioId) {
    if(confirm('Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.')) {
        alert(`Usuário ${usuarioId} excluído`);
        location.reload();
    }
}

function editarUsuario() {
    alert('Funcionalidade de edição será implementada!');
}

function limparFiltros() {
    document.getElementById('buscarUsuario').value = '';
    document.getElementById('filtroStatus').value = '';
    document.getElementById('filtroData').value = '';
}
</script>

<?php include 'includes/footer.php'; ?>

