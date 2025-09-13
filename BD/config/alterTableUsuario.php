<?php
// Executa migração para adicionar colunas ao cadastro de usuário, se não existirem.
// Rodar uma única vez em: http://SEU_HOST/maos_acucar_site/config/alterTableUsuario.php
$servername = "localhost:3306";
$username = "root";
$password = "";
$dbname = "bd"; // ajuste se necessário

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $table = "usuario";
    $required = [
        "telefone" => "VARCHAR(20) NULL",
        "cep" => "VARCHAR(10) NULL",
        "logradouro" => "VARCHAR(100) NULL",
        "numero" => "VARCHAR(10) NULL",
        "complemento" => "VARCHAR(50) NULL",
        "bairro" => "VARCHAR(60) NULL",
        "cidade" => "VARCHAR(60) NULL",
        "estado" => "VARCHAR(2) NULL",
        "profile_avatar" => "VARCHAR(255) NULL",
        "updated_at" => "TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP"
    ];

    // Descobrir colunas existentes
    $stmt = $pdo->prepare("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = :db AND TABLE_NAME = :tbl");
    $stmt->execute([":db" => $dbname, ":tbl" => $table]);
    $existing = array_map(fn($r) => strtolower($r["COLUMN_NAME"]), $stmt->fetchAll());

    $added = [];
    foreach ($required as $col => $def) {
        if (!in_array(strtolower($col), $existing)) {
            $sql = "ALTER TABLE {$table} ADD COLUMN {$col} {$def}";
            $pdo->exec($sql);
            $added[] = $col;
        }
    }

    if ($added) {
        echo "Colunas adicionadas com sucesso: " . implode(", ", $added);
    } else {
        echo "Nenhuma alteração necessária. Todas as colunas já existem.";
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo "Erro na migração: " . $e->getMessage();
}
