<?php
session_start();
$conn = new mysqli("localhost", "root", "", "foco");

function inicialUsuario($nome) {
    return mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'));
}

$usuarioLogado = $_SESSION['usuario'] ?? null;
$perfilUsuario = isset($_GET['usuario']) ? $conn->real_escape_string($_GET['usuario']) : $usuarioLogado;

if (!$perfilUsuario) {
    header("Location: login.php");
    exit;
}

$resultado = $conn->query("SELECT id, url, nome, autor FROM imagens_detalhadas WHERE autor = '$perfilUsuario'");
$avatar = $_SESSION['avatar'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Perfil de <?php echo htmlspecialchars($perfilUsuario); ?> | .Foco</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/perfil.css">
    <link rel="shortcut icon" href="./images/logob.png" type="image/x-icon">
</head>
<body>
    <header>
        <img class="logo" src="./images/logob.png" alt="logo">
        <div class="header-right">
            <?php if ($usuarioLogado): ?>
                <div class="usuario-logado">
                    <?php
                    if (!empty($avatar)) {
                        echo '<img src="' . htmlspecialchars($avatar) . '" class="avatar" alt="Avatar">';
                    } else {
                        echo '<iv class="avatar">' . inicialUsuario($usuarioLogado) . '</div>';
                    }
                    ?>
                    <span><?= htmlspecialchars($usuarioLogado) ?></span>
                </div>
                <a href="configuracoes.php" class="botao-configuracoes">Configurações</a>
                <a href="logout.php" class="botao-sair">Sair</a>
            <?php else: ?>
                <a href="login.php" class="botao-adicionar">Entrar</a>
            <?php endif; ?>
            <a href="adicionar.php" class="botao-adicionar">+ Adicionar</a>
        </div>
    </header>

    <div class="perfil-container">
        <div class="perfil-header">
            <div class="perfil-info">
                <?php
                if (!empty($avatar) && $perfilUsuario === $usuarioLogado) {
                    echo '<img src="' . htmlspecialchars($avatar) . '" class="avatar" alt="Avatar">';
                } else {
                    echo '<div class="avatar">' . inicialUsuario($perfilUsuario) . '</div>';
                }
                ?>
                <h1><?php echo htmlspecialchars($perfilUsuario); ?></h1>
            </div>
        </div>
        <div class="galeria">
            <div class="masonry" id="galeria">
                <?php while ($imagem = $resultado->fetch_assoc()): ?>
                    <div class="pin">
                        <img src="<?php echo htmlspecialchars($imagem['url']); ?>" alt="<?php echo htmlspecialchars($imagem['nome']); ?>" onclick="window.location.href='detalhes.php?id=<?php echo $imagem['id']; ?>'">
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
    <script>
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.header-right').classList.toggle('open');
        });
    </script>
</body>
</html>