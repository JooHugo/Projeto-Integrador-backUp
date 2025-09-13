<?php
include("conexao.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $id_user = $_SESSION['id_user'];

    $titulo = $_POST['titulo'];
    $sub_titulo = $_POST['sub_titulo'];
    $descricao = $_POST['descricao'];
    $local = $_POST['local'];
    $data_img = date("Y-m-d");

    // Upload da imagem
    $pasta = "uploads/";
    $nomeArquivo = uniqid() . "_" . basename($_FILES["imagem"]["name"]);
    $caminhoArquivo = $pasta . $nomeArquivo;

    if (move_uploaded_file($_FILES["imagem"]["tmp_name"], $caminhoArquivo)) {
        $sql = "INSERT INTO tb_imagens (id_user, url_img, data_img, titulo, sub_titulo, descricao, local) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssss", $id_user, $caminhoArquivo, $data_img, $titulo, $sub_titulo, $descricao, $local);

        if ($stmt->execute()) {
            echo "Imagem enviada e cadastrada com sucesso!";
        } else {
            echo "Erro ao salvar no banco: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Erro ao fazer upload da imagem.";
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Imagem | ArtHive</title>
    <link href="https://fonts.googleapis.com/css?family=Inter:400,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./css/adicionar.css">
    <link rel="shortcut icon" href="./images/favicon.png" type="image/x-icon">
</head>
<body>

<div class="container">
    <div class="logo">ArtHive</div>
    <h2>Salve uma nova imagem</h2>

    <!-- Upload local -->
    <form method="POST" enctype="multipart/form-data" class="upload-form">
        <label class="file-label">
            <span>Escolher imagem</span>
            <input type="file" name="imagem" accept="image/*" required>
        </label>
        <input type="text" name="nome" placeholder="Nome da imagem" required>
        <input type="text" name="autor" placeholder="Autor da imagem" value="<?= htmlspecialchars($usuarioLogado) ?>" readonly>
        <button type="submit" name="adicionar_arquivo">Enviar do Computador</button>
    </form>

    <a href="./index.php" class="voltar">← Voltar para a Galeria</a>
    <a href="logout.php" class="sair">Sair</a>
</div>

</body>
</html>