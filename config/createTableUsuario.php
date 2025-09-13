<?php

$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "bug";
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "create table usuario(matricula int PRIMARY KEY,
    nome varchar(50) not null,
    senha varchar(20) not null,
    email varchar(40) not null)";

$conn->exec($sql);
echo "Tabela Usuário criada com sucesso";
} catch(PDOException $e) {
echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?>