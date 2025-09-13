<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    


<?php
$servername = "localhost";
$port = "3306";
$username = "root";
$password = "";
$dbname = "bd";

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Tabela usuários
    $sql = "CREATE TABLE IF NOT EXISTS tb_usuario (
        id_usuario INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        senha VARCHAR(255) NOT NULL,
        data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ";
    $conn->exec($sql);

    // 2. Tabela produtos
    $sql = "CREATE TABLE IF NOT EXISTS tb_produto (
        id_produto INT AUTO_INCREMENT PRIMARY KEY,
        nome_produto VARCHAR(100) NOT NULL,
        descricao TEXT,
        preco DECIMAL(10,2) NOT NULL,
        estoque INT NOT NULL DEFAULT 0,
        data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ";
    $conn->exec($sql);

    // 3. Tabela vendas
    $sql = "CREATE TABLE IF NOT EXISTS tb_venda (
        id_venda INT AUTO_INCREMENT PRIMARY KEY,
        id_usuario INT NOT NULL,
        data_venda TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        valor_total DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (id_usuario) REFERENCES tb_usuario(id_usuario)
    ) ";
    $conn->exec($sql);

    // 4. Tabela itens da venda
    $sql = "CREATE TABLE IF NOT EXISTS tb_venda_item (
        id_item INT AUTO_INCREMENT PRIMARY KEY,
        id_venda INT NOT NULL,
        id_produto INT NOT NULL,
        quantidade INT NOT NULL,
        preco_unitario DECIMAL(10,2) NOT NULL,
        FOREIGN KEY (id_venda) REFERENCES tb_venda(id_venda),
        FOREIGN KEY (id_produto) REFERENCES tb_produto(id_produto)
    ) ";
    $conn->exec($sql);

    echo '<div class="mensagem-sucesso">Tabelas criadas com sucesso</div><br>';

} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>

</body>
</html>