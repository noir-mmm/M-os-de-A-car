<?php

$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "bug";
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "create table produto(codigo int PRIMARY KEY AUTO_INCREMENT,
    nm_produto varchar(50) not null,
    categoria varchar(40) not null,
    fornecedor varchar(30) not null,
    dt_fabricacao varchar(10) not null,
    dt_validade varchar(10) not null)";

$conn->exec($sql);
echo "Tabela Produto criada com sucesso";
} catch(PDOException $e) {
echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>