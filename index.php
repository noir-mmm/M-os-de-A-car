<?php 
session_start();
include 'includes/main-header.php'; 

// Simulação de produtos (em um projeto real, isso viria de um banco de dados)
$produtos = [
    ['id' => 1, 'nome' => 'Bolo de Laranja', 'categoria' => 'Bolos caseiros', 'descricao' => 'Delicioso bolo de laranja feito com ingredientes frescos', 'imagem' => 'avatar1.svg'],
    ['id' => 2, 'nome' => 'Brownie Tradicional', 'categoria' => 'Brownies', 'descricao' => 'Brownie cremoso com chocolate belga', 'imagem' => 'avatar1.svg'],
    ['id' => 3, 'nome' => 'Torta de Morango', 'categoria' => 'Tortas', 'descricao' => 'Torta fresca com morangos da estação', 'imagem' => 'avatar1.svg'],
    ['id' => 4, 'nome' => 'Cupcake de Baunilha', 'categoria' => 'Cupcakes', 'descricao' => 'Cupcake fofo com cobertura de baunilha', 'imagem' => 'avatar1.svg'],
    ['id' => 5, 'nome' => 'Pão de Açúcar', 'categoria' => 'Pães doces', 'descricao' => 'Pão doce tradicional da casa', 'imagem' => 'avatar1.svg'],
    ['id' => 6, 'nome' => 'Carrinho', 'categoria' => 'Carrinho', 'descricao' => 'Veja seus produtos selecionados', 'imagem' => 'avatar1.svg']
];
?>

<main class="container mt-4">
    <div class="row">
        <!-- Área principal dos produtos -->
        <div class="col-lg-8">
            <h2 class="mb-4">Nossos Produtos</h2>
            <div class="row">
                <?php foreach($produtos as $produto): ?>
                    <?php if($produto['categoria'] != 'Carrinho'): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 product-card" onclick="redirectToProduct(<?php echo $produto['id']; ?>)">
                                <div class="card-header text-center bg-primary text-white">
                                    <h5><?php echo $produto['categoria']; ?></h5>
                                </div>
                                <div class="card-body">
                                    <div class="product-image mb-3">
                                        <img src="/maos_acucar_site/public/images/<?php echo $produto['imagem']; ?>" 
                                             alt="<?php echo $produto['nome']; ?>" 
                                             class="img-fluid" 
                                             onerror="this.src='public/images/placeholder.jpg'">
                                    </div>
                                    <h6 class="card-title"><?php echo $produto['nome']; ?></h6>
                                    <p class="card-text"><?php echo $produto['descricao']; ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        
        <!-- Área do carrinho lateral -->
        <div class="col-lg-4">
            <div class="card cart-sidebar">
                <div class="card-header bg-success text-white text-center">
                    <h5><i class="bi bi-cart"></i> Carrinho</h5>
                </div>
                <div class="card-body">
                    <div id="cart-items">
                        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                            <?php foreach($_SESSION['cart'] as $item): ?>
                                <div class="cart-item mb-2">
                                    <small><?php echo $item['nome']; ?> - Qtd: <?php echo $item['quantidade']; ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted">Seu carrinho está vazio</p>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <div class="text-center">
                        <a href="pages/cart.php" class="btn btn-success">
                            <i class="bi bi-cart"></i> Ver Carrinho
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function redirectToProduct(productId) {
    window.location.href = 'pages/product.php?id=' + productId;
}
</script>

<?php include 'includes/footer.php'; ?>

