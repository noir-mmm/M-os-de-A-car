<?php 
session_start();

// Verificar se é administrador
if (!isset($_SESSION['admin_logado']) || !$_SESSION['admin_logado']) {
    header('Location: login.php');
    exit;
}

// Simulação de produtos (em um projeto real, isso viria de um banco de dados)
$produtos = [
    ['id' => 1, 'nome' => 'Bolo de Laranja', 'categoria' => 'Bolos caseiros', 'preco' => 25.90, 'status' => 'Ativo'],
    ['id' => 2, 'nome' => 'Brownie Tradicional', 'categoria' => 'Brownies', 'preco' => 18.50, 'status' => 'Ativo'],
    ['id' => 3, 'nome' => 'Torta de Morango', 'categoria' => 'Tortas', 'preco' => 35.00, 'status' => 'Ativo'],
    ['id' => 4, 'nome' => 'Cupcake de Baunilha', 'categoria' => 'Cupcakes', 'preco' => 8.90, 'status' => 'Inativo'],
    ['id' => 5, 'nome' => 'Pão de Açúcar', 'categoria' => 'Pães doces', 'preco' => 12.00, 'status' => 'Ativo']
];

include 'includes/header.php'; 
?>

<main class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1><i class="bi bi-box-seam"></i> Gerenciar Produtos</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalProduto">
                    <i class="bi bi-plus-circle"></i> Adicionar Produto
                </button>
            </div>
        </div>
    </div>
    
    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Buscar produtos..." id="buscarProduto">
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filtroCategoria">
                <option value="">Todas as categorias</option>
                <option value="Bolos caseiros">Bolos caseiros</option>
                <option value="Brownies">Brownies</option>
                <option value="Tortas">Tortas</option>
                <option value="Cupcakes">Cupcakes</option>
                <option value="Pães doces">Pães doces</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filtroStatus">
                <option value="">Todos os status</option>
                <option value="Ativo">Ativo</option>
                <option value="Inativo">Inativo</option>
            </select>
        </div>
    </div>
    
    <!-- Tabela de produtos -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5>Lista de Produtos</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Categoria</th>
                                    <th>Preço</th>
                                    <th>Status</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($produtos as $produto): ?>
                                    <tr>
                                        <td><?php echo $produto['id']; ?></td>
                                        <td><?php echo $produto['nome']; ?></td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo $produto['categoria']; ?></span>
                                        </td>
                                        <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                                        <td>
                                            <?php if($produto['status'] == 'Ativo'): ?>
                                                <span class="badge bg-success">Ativo</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Inativo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <button class="btn btn-outline-primary" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <button class="btn btn-outline-success" title="Visualizar">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-outline-danger" title="Excluir" 
                                                        onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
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

<!-- Modal para adicionar/editar produto -->
<div class="modal fade" id="modalProduto" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adicionar Produto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomeProduto" class="form-label">Nome do Produto:</label>
                            <input type="text" class="form-control" id="nomeProduto" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="categoriaProduto" class="form-label">Categoria:</label>
                            <select class="form-select" id="categoriaProduto" required>
                                <option value="">Selecione uma categoria</option>
                                <option value="Bolos caseiros">Bolos caseiros</option>
                                <option value="Brownies">Brownies</option>
                                <option value="Tortas">Tortas</option>
                                <option value="Cupcakes">Cupcakes</option>
                                <option value="Pães doces">Pães doces</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="precoProduto" class="form-label">Preço (R$):</label>
                            <input type="number" class="form-control" id="precoProduto" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="statusProduto" class="form-label">Status:</label>
                            <select class="form-select" id="statusProduto" required>
                                <option value="Ativo">Ativo</option>
                                <option value="Inativo">Inativo</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descricaoProduto" class="form-label">Descrição:</label>
                        <textarea class="form-control" id="descricaoProduto" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="imagemProduto" class="form-label">Imagem do Produto:</label>
                        <input type="file" class="form-control" id="imagemProduto" accept="image/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="alert('Funcionalidade será implementada!')">
                    Salvar Produto
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Funcionalidade de busca e filtros (simulação)
document.getElementById('buscarProduto').addEventListener('input', function() {
    // Implementar busca
    console.log('Buscar:', this.value);
});

document.getElementById('filtroCategoria').addEventListener('change', function() {
    // Implementar filtro por categoria
    console.log('Filtro categoria:', this.value);
});

document.getElementById('filtroStatus').addEventListener('change', function() {
    // Implementar filtro por status
    console.log('Filtro status:', this.value);
});
</script>

<?php include 'includes/footer.php'; ?>

