<?php
session_start();
$usuarioLogado = $_SESSION['usuario'] ?? null;

if (!$usuarioLogado) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "foco");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$erro = '';
$sucesso = '';

// Verifica se a coluna avatar existe na tabela usuarios
$checkColumn = $conn->query("SHOW COLUMNS FROM usuarios LIKE 'avatar'");
if ($checkColumn->num_rows === 0) {
    $conn->query("ALTER TABLE usuarios ADD avatar VARCHAR(255) NULL");
}

// Verifica se a coluna avatar existe na tabela imagens_detalhadas
$checkImageColumn = $conn->query("SHOW COLUMNS FROM imagens_detalhadas LIKE 'avatar'");
if ($checkImageColumn->num_rows === 0) {
    $conn->query("ALTER TABLE imagens_detalhadas ADD avatar VARCHAR(255) NULL");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $novoUsuario = $conn->real_escape_string($_POST["usuario"] ?? '');
    $novaSenha = $conn->real_escape_string($_POST["senha"] ?? '');
    $avatar = $_FILES["avatar"] ?? null;

    // Atualiza o nome de usuário
    if ($novoUsuario && $novoUsuario !== $usuarioLogado) {
        $check = $conn->query("SELECT usuario FROM usuarios WHERE usuario = '$novoUsuario'");
        if ($check->num_rows > 0) {
            $erro = "Nome de usuário já existe.";
        } else {
            $conn->query("UPDATE usuarios SET usuario = '$novoUsuario' WHERE usuario = '$usuarioLogado'");
            $conn->query("UPDATE imagens_detalhadas SET autor = '$novoUsuario' WHERE autor = '$usuarioLogado'");
            $_SESSION['usuario'] = $novoUsuario;
            $usuarioLogado = $novoUsuario;
            $sucesso = "Nome de usuário atualizado!";
        }
    }

    // Atualiza a senha
    if ($novaSenha) {
        $conn->query("UPDATE usuarios SET senha = '$novaSenha' WHERE usuario = '$usuarioLogado'");
        $sucesso = "Senha atualizada!";
    }

    // Atualiza o avatar
    if ($avatar && $avatar['error'] === UPLOAD_ERR_OK) {
        if (!is_dir("uploads")) {
            mkdir("uploads", 0777, true);
        }
        $nomeArquivo = basename($avatar["name"]);
        $caminhoDestino = "uploads/" . uniqid() . "_" . $nomeArquivo;
        if (move_uploaded_file($avatar["tmp_name"], $caminhoDestino)) {
            // Atualiza avatar na tabela usuarios
            $conn->query("UPDATE usuarios SET avatar = '$caminhoDestino' WHERE usuario = '$usuarioLogado'");
            // Atualiza avatar em todas as imagens do usuário na tabela imagens_detalhadas
            $conn->query("UPDATE imagens_detalhadas SET avatar = '$caminhoDestino' WHERE autor = '$usuarioLogado'");
            $_SESSION['avatar'] = $caminhoDestino;
            $sucesso = "Avatar atualizado!";
        } else {
            $erro = "Erro ao enviar avatar.";
        }
    }
}

// Consulta o avatar do usuário
$resultado = $conn->query("SELECT avatar FROM usuarios WHERE usuario = '$usuarioLogado'");
if ($resultado === false) {
    $erro = "Erro ao consultar usuário: " . $conn->error;
    $usuario = ['avatar' => null];
} else {
    $usuario = $resultado->fetch_assoc() ?: ['avatar' => null];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Configurações | ArtHive</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/configuracoes.css">
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon">
</head>
<body>
    <div class="container">
        <div class="logo">ArtHive</div>
        <h2>Configurações da Conta</h2>

        <form method="POST" enctype="multipart/form-data" class="config-form">
            <label class="avatar-label">
                <span>Escolher novo avatar</span>
                <input type="file" name="avatar" accept="image/*">
            </label>
            <input type="text" name="usuario" placeholder="Novo nome de usuário" value="<?= htmlspecialchars($usuarioLogado) ?>">
            <input type="password" name="senha" placeholder="Nova senha">
            <button type="submit">Salvar Alterações</button>
        </form>

        <?php if ($erro): ?>
            <p style="color:#e60023"><?= $erro ?></p>
        <?php endif; ?>
        <?php if ($sucesso): ?>
            <p style="color:#00875a"><?= $sucesso ?></p>
        <?php endif; ?>

        <a href="perfil.php?usuario=<?= htmlspecialchars($usuarioLogado) ?>" class="voltar">← Voltar para o Perfil</a>
    </div>
</body>
</html>