<?php
session_start();
include '../includes/header.php';
include_once('../conexao.php'); // conexão PDO

// Mensagem padrão
$mensagem = '';

// Se o usuário não estiver logado, não permite finalizar compra
$usuarioLogado = isset($_SESSION['usuario_logado']) && $_SESSION['usuario_logado'];

// Processar ações do carrinho
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Atualizar quantidade
    if (isset($_POST['update_quantity'])) {
        $item_id = (int)$_POST['item_id'];
        $nova_quantidade = (int)$_POST['quantidade'];

        if ($nova_quantidade > 0) {
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $item_id) {
                    $item['quantidade'] = $nova_quantidade;
                    break;
                }
            }
        }
        $mensagem = "Quantidade atualizada com sucesso!";
    }

    // Remover item
    if (isset($_POST['remove_item'])) {
        $item_id = (int)$_POST['item_id'];

        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $item_id) {
                unset($_SESSION['cart'][$key]);
                break;
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindexar
        $mensagem = "Produto removido do carrinho!";
    }

    // Limpar carrinho
    if (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        $mensagem = "Carrinho limpo com sucesso!";
    }

    // Finalizar compra
    if (isset($_POST['finalizar_compra'])) {
        if (!$usuarioLogado) {
            $mensagem = "Você precisa estar logado para finalizar a compra!";
        } elseif (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            $mensagem = "Carrinho vazio!";
        } else {
            try {
                $conn->beginTransaction();

                // Calcular total
                $total = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $total += $item['preco'] * $item['quantidade'];
                }

                // Inserir venda
                $stmt = $conn->prepare("INSERT INTO tb_venda (id_usuario, valor_total) VALUES (:id_usuario, :valor_total)");
                $stmt->execute([
                    ':id_usuario' => $_SESSION['usuario_id'],
                    ':valor_total' => $total
                ]);
                $id_venda = $conn->lastInsertId();

                // Inserir itens da venda e atualizar estoque
                $stmtItem = $conn->prepare(
                    "INSERT INTO tb_venda_item (id_venda, id_produto, quantidade, preco_unitario) 
                     VALUES (:id_venda, :id_produto, :quantidade, :preco_unitario)"
                );
                $stmtEstoque = $conn->prepare(
                    "UPDATE tb_produto SET estoque = estoque - :quantidade WHERE id_produto = :id_produto AND estoque >= :quantidade"
                );

                foreach ($_SESSION['cart'] as $item) {
                    // Atualiza estoque
                    $stmtEstoque->execute([
                        ':quantidade' => $item['quantidade'],
                        ':id_produto' => $item['id']
                    ]);

                    if ($stmtEstoque->rowCount() == 0) {
                        throw new Exception("Estoque insuficiente para o produto: " . $item['nome']);
                    }

                    // Insere item da venda
                    $stmtItem->execute([
                        ':id_venda' => $id_venda,
                        ':id_produto' => $item['id'],
                        ':quantidade' => $item['quantidade'],
                        ':preco_unitario' => $item['preco']
                    ]);
                }

                $conn->commit();
                $_SESSION['cart'] = [];
                $mensagem = "Compra finalizada com sucesso!";

            } catch (Exception $e) {
                $conn->rollBack();
                $mensagem = "Erro ao finalizar a compra: " . $e->getMessage();
            }
        }
    }
}

// Calcular total do carrinho
$total = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['preco'] * $item['quantidade'];
    }
}
?>

<main class="container mt-4">
    <h1 class="mb-4"><i class="bi bi-cart"></i> Seu Carrinho de Compras</h1>

    <?php if ($mensagem): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo $mensagem; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header"><h5>Produtos no Carrinho</h5></div>
                    <div class="card-body">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                            <div class="row align-items-center border-bottom py-3">
                                <div class="col-md-6">
                                    <h6><?php echo $item['nome']; ?></h6>
                                    <p class="text-muted mb-0">R$ <?php echo number_format($item['preco'], 2, ',', '.'); ?> cada</p>
                                </div>
                                <div class="col-md-3">
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                        <div class="input-group">
                                            <input type="number" class="form-control" name="quantidade" 
                                                   value="<?php echo $item['quantidade']; ?>" min="1" max="10">
                                            <button type="submit" name="update_quantity" class="btn btn-outline-primary btn-sm">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-2">
                                    <strong>R$ <?php echo number_format($item['preco'] * $item['quantidade'], 2, ',', '.'); ?></strong>
                                </div>
                                <div class="col-md-1">
                                    <form method="POST">
                                        <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" name="remove_item" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Tem certeza que deseja remover este item?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header"><h5>Resumo do Pedido</h5></div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal:</span>
                            <strong>R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Frete:</span>
                            <span class="text-success">Grátis</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-success">R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                        </div>

                        <div class="d-grid gap-2">
                            <form method="POST">
                                <button type="submit" name="finalizar_compra" class="btn btn-success btn-lg">
                                    <i class="bi bi-credit-card"></i> Finalizar Compra
                                </button>
                            </form>
                            <a href="../index.php" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left"></i> Continuar Comprando
                            </a>
                            <form method="POST" class="mt-2">
                                <button type="submit" name="clear_cart" class="btn btn-outline-danger btn-sm w-100"
                                        onclick="return confirm('Tem certeza que deseja limpar o carrinho?')">
                                    <i class="bi bi-trash"></i> Limpar Carrinho
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h3 class="mt-3">Seu carrinho está vazio</h3>
            <p class="text-muted">Adicione alguns produtos ao seu carrinho!</p>
            <a href="../index.php" class="btn btn-primary btn-lg">
                <i class="bi bi-shop"></i> Ir às Compras
            </a>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
