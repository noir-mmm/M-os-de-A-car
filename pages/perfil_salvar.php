<?php
session_start();
require_once __DIR__ . "/../conexao.php"; // ajustar caminho se necessário

// Verifica se usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: /maos_acucar_site/pages/login.php");
    exit;
}

// Verifica CSRF token
if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    $_SESSION['flash'] = "Token inválido. Tente novamente.";
    header("Location: /maos_acucar_site/pages/perfil.php");
    exit;
}

$usuario_id = intval($_SESSION['usuario_id']);

// Sanitização básica
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$endereco = trim($_POST['endereco'] ?? '');
$senha = $_POST['senha'] ?? '';

if ($nome === '' || $email === '') {
    $_SESSION['flash'] = "Nome e e-mail são obrigatórios.";
    header("Location: /maos_acucar_site/pages/perfil.php");
    exit;
}

// Valida e-mail
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash'] = "E-mail inválido.";
    header("Location: /maos_acucar_site/pages/perfil.php");
    exit;
}

// Iniciar transação simples
$conn->begin_transaction();

try {
    // Atualizar campos básicos com prepared statement
    $stmt = $conn->prepare("UPDATE usuario SET nome = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
    $stmt->bind_param("ssssi", $nome, $email, $telefone, $endereco, $usuario_id);
    $stmt->execute();
    $stmt->close();

    // Se o usuário enviou nova senha, atualizar (hash seguro)
    if (!empty($senha)) {
        if (strlen($senha) < 6) {
            throw new Exception("Senha muito curta.");
        }
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE usuario SET senha = ? WHERE id = ?");
        $stmt->bind_param("si", $senha_hash, $usuario_id);
        $stmt->execute();
        $stmt->close();
    }

    // Tratamento de upload de avatar
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {
        $f = $_FILES['avatar'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erro no upload do avatar.");
        }
        // Limites
        $maxSize = 2 * 1024 * 1024; // 2MB
        if ($f['size'] > $maxSize) {
            throw new Exception("Avatar maior que 2MB.");
        }
        // Tipo permitido
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $f['tmp_name']);
        finfo_close($finfo);
        $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg'];
        if (!array_key_exists($mime, $allowed)) {
            throw new Exception("Tipo de imagem não permitido. Use PNG ou JPG.");
        }
        // Gerar nome seguro
        $ext = $allowed[$mime];
        $newName = 'avatar_' . $usuario_id . '_' . time() . '.' . $ext;
        $targetDir = __DIR__ . "/../public/img/avatars/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $targetPath = $targetDir . $newName;
        if (!move_uploaded_file($f['tmp_name'], $targetPath)) {
            throw new Exception("Falha ao salvar avatar.");
        }
        // Atualizar nome do avatar no DB
        $stmt = $conn->prepare("UPDATE usuario SET avatar = ? WHERE id = ?");
        $stmt->bind_param("si", $newName, $usuario_id);
        $stmt->execute();
        $stmt->close();
    }

    $conn->commit();
    $_SESSION['flash'] = "Perfil atualizado com sucesso.";
    header("Location: /maos_acucar_site/pages/perfil.php");
    exit;
} catch (Exception $e) {
    $conn->rollback();
    // Registrar erro no log (arquivo) para depuração, sem vazar informações ao usuário
    error_log("Erro ao salvar perfil usuario_id={$usuario_id}: " . $e->getMessage());
    $_SESSION['flash'] = "Ocorreu um erro ao salvar as alterações.";
    header("Location: /maos_acucar_site/pages/perfil.php");
    exit;
}
