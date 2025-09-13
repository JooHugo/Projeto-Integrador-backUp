<?php
session_start();
include("conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login']); // email ou id_user
    $senha = trim($_POST['senha']);

    // Seleciona o usuário pelo email ou id_user
    $sql = "SELECT id_user, nome, senha FROM tb_usuarios WHERE email = ? OR id_user = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $login, $login);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $usuario = $resultado->fetch_assoc();

        // Verifica senha
        if (password_verify($senha, $usuario['senha'])) {
            $_SESSION['id_user'] = $usuario['id_user'];
            $_SESSION['usuario'] = $usuario['nome'];
            header("Location: index.php");
            exit;
        } else {
            $mensagem = "Senha incorreta.";
        }
    } else {
        $mensagem = "Usuário não encontrado.";
    }

    $stmt->close();
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="css/cadastro.css">
  <link rel="shortcut icon" href="./images/shortcuticon.png" type="image/x-icon" style=" weight='10px' ">
</head>
<body>
  <div class="container">

    <div class="left">
      <a href="index.php"><button class="back-btn">&#8592;</button></a>
      <img src="images/logop.png" alt="Logo" class="logo">
      <h2>Entre ou crie uma conta</h2>
      <p>Insira seu e-mail e senha para continuar</p>

      <!-- Mensagem -->
      <?php if (!empty($mensagem)): ?>
        <div class="mensagem"><?= $mensagem ?></div>
      <?php endif; ?>

      <form action="login.php" method="post">
        <input type="email, text" name="login" placeholder="E-mail ou Nome de Usuário" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit" class="btn">Entrar</button>
      </form>

      <p style="margin-top:15px;">Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>

    <div class="right">
      <img src="images/cadastro.jpeg" alt="Imagem Login">
    </div>

  </div>
</body>
</html>
