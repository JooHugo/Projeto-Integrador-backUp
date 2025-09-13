<?php
session_start();
$usuarioLogado = $_SESSION['usuario'] ?? null;

function inicialUsuario($nome) {
    return mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'));
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fluxo Aero</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <!-- Flaticon UIcons CDN -->
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-straight/css/uicons-bold-straight.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-bold-rounded/css/uicons-bold-rounded.css">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-straight-thin/css/uicons-straight-thin.css">

    <!-- Script -->
    <script defer src="https://use.fontawesome.com/releases/v5.0.6/js/all.js"></script>
        <link rel="shortcut icon" href="./images/logob.png" type="image/x-icon">



</head>
<body>
    <header>
        <div class="logo">
            <img src="images/logob.png" alt="Logo" onclick="window.location.href='index.html'">
        </div>
            <nav class="nav">
                <ul>
                    <li><a><i class="fi fi-br-house-blank"></i></a></li>
                    <li><a href="adicionar.php"><i class="fi fi-rr-apps-add"></i></a></li>
                    <li><a><i class="fi fi-rr-gallery"></i></a></li>   
                </ul>
            </nav>
        <div class="search-box">
            <input class="search-text" type="text" name="" placeholder="Search">
            <a class="search-btn" href="#">
                <i class="fi fi-br-search"></i>
            </a>
        </div>
        <a class="config">
           <i class="fi fi-ts-settings"></i>
        </a>
    </header>   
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
                    <a href="perfil.php?usuario=<?= htmlspecialchars($usuarioLogado) ?>" class="usuario-nome">
                        <?= htmlspecialchars($usuarioLogado) ?>
                    </a>
                </div>
                <a href="logout.php" class="botao-sair">Sair</a>
            <?php else: ?>
                <div class="b-entrar">
                    <a href="login.php"><button class="btnlogin btn">LOGIN</button></a>
                    <a href="cadastro.php"><button class="btncadastro btn">CADASTRAR-SE</button></a> 
                </div>
            <?php endif; ?>
        </div>

    <div class="line"></div>
    <main>
        <div class="galeria">
            <div class="masonry" id="galeria"></div>
        </div>

    <script>
        fetch('get_imagens.php')
            .then(res => res.json())
            .then(imagens => {
                const galeria = document.getElementById('galeria');
                imagens.forEach(imagem => {
                    const pin = document.createElement('div');
                    pin.className = 'pin';
                    const img = document.createElement('img');
                    img.src = imagem.url;
                    img.style.cursor = "pointer";
                    img.addEventListener("click", () => {
                        window.location.href = `detalhes.php?id=${imagem.id}`;
                    });
                    img.alt = "Imagem da galeria";
                    img.onerror = () => pin.remove();
                    pin.appendChild(img);
                    galeria.appendChild(pin);
                });
            });

        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.header-right').classList.toggle('open');
        });
    </script>
    <section class="sobre">
            <div class="arrow">
          <i class="fi fi-br-angle-down seta"></i>
        </div>
        <div class="sobreNos">
            <p> Somos alunos do 2º ano do curso técnico em Desenvolvimento de Sistemas do SENAI – unidade de Agudos (SP). Com espírito inovador e foco na aplicação 
                prática dos conhecimentos adquiridos em sala de aula, desenvolvemos um projeto que une tecnologia e criatividade: um drone programado para capturar 
                imagens aéreas e armazená-las posteriormente em um site desenvolvido por nossa equipe.
                Nosso objetivo é oferecer novas perspectivas do ambiente escolar e compartilhar esses registros de forma simples, acessível e visualmente atrativa.
            </p>
        </div>
    </section>
</main>
    <footer>
        <br>
        <i class="fi fi-rr-aperture"></i>
    </footer>
</body>
</html>