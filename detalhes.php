<?php
$conn = new mysqli("localhost", "root", "", "foco");

function inicialUsuario($nome) {
    return mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'));
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$resultado = $conn->query("SELECT * FROM imagens_detalhadas WHERE id = $id");

if ($resultado->num_rows === 0) {
    echo "Imagem não encontrada.";
    exit;
}

session_start();
$usuarioLogado = $_SESSION['usuario'] ?? null;

$imagem = $resultado->fetch_assoc();

// Obtém o avatar do autor da imagem
$autor = $conn->real_escape_string($imagem['autor']);
$resultadoAutor = $conn->query("SELECT avatar FROM usuarios WHERE usuario = '$autor'");
$autorAvatar = $resultadoAutor && $resultadoAutor->num_rows > 0 ? $resultadoAutor->fetch_assoc()['avatar'] : null;

// Obtém os comentários da imagem
$comentarios = $conn->query("SELECT c.comentario, c.autor, c.data_criacao, u.avatar 
                             FROM comentarios c 
                             LEFT JOIN usuarios u ON c.autor = u.usuario 
                             WHERE c.imagem_id = $id 
                             ORDER BY c.data_criacao DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($imagem['nome']); ?> - Detalhes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/detalhes.css">
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon">
</head>
<body>
<header>
    <img class="logo" src="./images/ArtHive.png" alt="logo">
    <div class="header-right">
        <?php if ($usuarioLogado): ?>
            <div class="usuario-logado">
                <?php
                $avatar = $_SESSION['avatar'] ?? null;
                if (!empty($avatar)) {
                    echo '<img src="' . htmlspecialchars($avatar) . '" class="avatar" alt="Avatar">';
                } else {
                    echo '<div class="avatar">' . inicialUsuario($usuarioLogado) . '</div>';
                }
                ?>
                <span><?= htmlspecialchars($usuarioLogado) ?></span>
            </div>
            <a href="logout.php" class="botao-sair">Sair</a>
        <?php else: ?>
            <a href="login.php" class="botao-adicionar">Entrar</a>
        <?php endif; ?>
        <a href="adicionar.php" class="botao-adicionar">+ Adicionar</a>
    </div>
</header>

<div class="detalhes-container">
    <div class="img-section">
        <img src="<?php echo htmlspecialchars($imagem['url']); ?>" alt="Imagem">
    </div>
    <div class="details-section">
        <a href="index.php" class="back-btn">← Voltar</a>
        <div class="titulo"><?php echo htmlspecialchars($imagem['nome']); ?></div>
        <a href="perfil.php?usuario=<?= htmlspecialchars($imagem['autor']) ?>" class="autor-row">
            <?php
            if (!empty($autorAvatar)) {
                echo '<img src="' . htmlspecialchars($autorAvatar) . '" class="avatar" alt="Avatar">';
            } else {
                $letra = strtoupper(mb_substr($imagem['autor'], 0, 1, 'UTF-8'));
                echo '<div class="avatar">' . $letra . '</div>';
            }
            ?>
            <span class="autor-nome"><?php echo htmlspecialchars($imagem['autor']); ?></span>
        </a>
        <div class="curtidas">
            <button class="curtir" onclick="curtirImagem(<?php echo $imagem['id']; ?>)">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="#e63946" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 
                    2 6 3.5 4 6 4c1.74 0 3.41 1.01 4.13 
                    2.44h1.74C14.59 5.01 16.26 4 18 4c2.5 0 
                    4 2 4 4.5 0 3.78-3.4 6.86-8.55 
                    11.54L12 21.35z"/>
                </svg>
            </button>
            <span id="curtidas-count"><?php echo intval($imagem['curtidas']); ?></span>

            <!-- Compartilhar -->
            <button onclick="compartilharPin()" style="background:none; border:none; cursor:pointer;" title="Compartilhar">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M4 12v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7"/>
                    <polyline points="16 6 12 2 8 6"/>
                    <line x1="12" y1="2" x2="12" y2="15"/>
                </svg>
            </button>

            <!-- Download -->
            <a href="<?php echo htmlspecialchars($imagem['url']); ?>" download title="Download">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#333" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
            </a>
        </div>

        <!-- Seção de Comentários -->
        <div class="comentarios-section">
            <h3>Comentários</h3>
            <?php if ($usuarioLogado): ?>
                <form id="comentario-form" class="comentario-form">
                    <input type="hidden" name="imagem_id" value="<?php echo $imagem['id']; ?>">
                    <textarea name="comentario" placeholder="Adicione um comentário..." required></textarea>
                    <button type="submit">Enviar</button>
                </form>
            <?php else: ?>
                <p><a href="login.php">Faça login</a> para comentar.</p>
            <?php endif; ?>

            <div id="lista-comentarios">
                <?php while ($comentario = $comentarios->fetch_assoc()): ?>
                    <div class="comentario">
                        <a href="perfil.php?usuario=<?= htmlspecialchars($comentario['autor']) ?>" class="comentario-autor">
                            <?php
                            if (!empty($comentario['avatar'])) {
                                echo '<img src="' . htmlspecialchars($comentario['avatar']) . '" class="avatar" alt="Avatar">';
                            } else {
                                $letra = strtoupper(mb_substr($comentario['autor'], 0, 1, 'UTF-8'));
                                echo '<div class="avatar">' . $letra . '</div>';
                            }
                            ?>
                            <span class="autor-nome"><?php echo htmlspecialchars($comentario['autor']); ?></span>
                        </a>
                        <p class="comentario-texto"><?php echo htmlspecialchars($comentario['comentario']); ?></p>
                        <span class="comentario-data"><?php echo date('d/m/Y H:i', strtotime($comentario['data_criacao'])); ?></span>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<div class="galeria">
    <div class="masonry" id="galeria"></div>
</div>

<script>
function curtirImagem(id) {
    fetch('curtir.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById('curtidas-count').innerText = data;
    })
    .catch(err => console.error('Erro ao curtir:', err));
}

function compartilharPin() {
    const url = window.location.href;
    if (navigator.share) {
        navigator.share({ title: document.title, url: url }).catch(console.error);
    } else {
        navigator.clipboard.writeText(url).then(() => {
            alert("Link copiado para a área de transferência!");
        });
    }
}

fetch('get_imagens.php')
    .then(res => res.json())
    .then(imagens => {
        const galeria = document.getElementById('galeria');
        imagens.forEach(imagem => {
            const pin = document.createElement('div');
            pin.className = 'pin';
            const img = document.createElement('img');
            img.src = imagem.url;
            img.alt = "Imagem da galeria";
            img.style.cursor = "pointer";
            img.onclick = () => window.location.href = `detalhes.php?id=${imagem.id}`;
            pin.appendChild(img);
            galeria.appendChild(pin);
        });
    });

// Enviar comentário via AJAX
document.getElementById('comentario-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('adicionar_comentario.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Recarrega a página para atualizar os comentários
            location.reload();
        } else {
            alert(data.error || 'Erro ao adicionar comentário');
        }
    })
    .catch(err => console.error('Erro ao enviar comentário:', err));
});
</script>
</body>
</html>