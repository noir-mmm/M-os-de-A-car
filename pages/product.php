<?php 
session_start();
include '../includes/header.php'; 

// Simulação de produtos (em um projeto real, isso viria de um banco de dados)
$produtos = [
    1 => ['id' => 1, 'nome' => 'Bolo de Laranja', 'categoria' => 'Bolos caseiros', 'descricao' => 'Delicioso bolo de laranja feito com ingredientes frescos e naturais. Massa fofinha com sabor cítrico marcante.', 'preco' => 25.90, 'imagem' => 'avatar2.svg'],
    2 => ['id' => 2, 'nome' => 'Brownie Tradicional', 'categoria' => 'Brownies', 'descricao' => 'Brownie cremoso com chocolate belga de primeira qualidade. Textura perfeita entre crocante e cremoso.', 'preco' => 18.50, 'imagem' => 'avatar2.svg'],
    3 => ['id' => 3, 'nome' => 'Torta de Morango', 'categoria' => 'Tortas', 'descricao' => 'Torta fresca com morangos da estação e creme especial da casa. Perfeita para ocasiões especiais.', 'preco' => 35.00, 'imagem' => 'avatar2.svg'],
    4 => ['id' => 4, 'nome' => 'Cupcake de Baunilha', 'categoria' => 'Cupcakes', 'descricao' => 'Cupcake fofo com cobertura de baunilha e decoração artesanal. Ideal para festas e comemorações.', 'preco' => 8.90, 'imagem' => 'avatar2.svg'],
    5 => ['id' => 5, 'nome' => 'Pão de Açúcar', 'categoria' => 'Pães doces', 'descricao' => 'Pão doce tradicional da casa, receita de família passada por gerações. Sabor único e inconfundível.', 'preco' => 12.00, 'imagem' => 'avatar2.svg']
];

$produto_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$produto = isset($produtos[$produto_id]) ? $produtos[$produto_id] : $produtos[1];

// Processar adição ao carrinho
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    $quantidade = (int)$_POST['quantidade'];
    $item_existente = false;
    
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $produto['id']) {
            $item['quantidade'] += $quantidade;
            $item_existente = true;
            break;
        }
    }
    
    if (!$item_existente) {
        $_SESSION['cart'][] = [
            'id' => $produto['id'],
            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => $quantidade
        ];
    }
    
    $mensagem = "Produto adicionado ao carrinho com sucesso!";
}
?>

<main class="container mt-4">
    <?php if (isset($mensagem)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $mensagem; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-6">
            <div class="product-image-large">
                <img src="/maos_acucar_site/public/images/<?php echo $produto['imagem']; ?>" 
                     alt="<?php echo $produto['nome']; ?>" 
                     class="img-fluid rounded"
                     onerror="this.src='../public/images/placeholder.jpg'">
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="product-details">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="../index.php">Início</a></li>
                        <li class="breadcrumb-item active"><?php echo $produto['categoria']; ?></li>
                    </ol>
                </nav>
                
                <h1 class="product-title"><?php echo $produto['nome']; ?></h1>
                <p class="product-category text-muted"><?php echo $produto['categoria']; ?></p>
                
                <div class="product-price mb-3">
                    <span class="h3 text-success">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></span>
                </div>
                
                <div class="product-description mb-4">
                    <h5>Descrição</h5>
                    <p><?php echo $produto['descricao']; ?></p>
                </div>
                
                <form method="POST" class="add-to-cart-form">
                    <div class="row mb-3">
                        <div class="col-4">
                            <label for="quantidade" class="form-label">Quantidade:</label>
                            <input type="number" class="form-control" id="quantidade" name="quantidade" value="1" min="1" max="10">
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" name="add_to_cart" class="btn btn-primary btn-lg me-md-2">
                            <i class="bi bi-cart-plus"></i> Adicionar ao Carrinho
                        </button>
                        <a href="../index.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Voltar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>

