<?php
include("conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $user = $_POST['id_user'] ?? bin2hex(random_bytes(8)); // gera user se não existir
    $email = $_POST['email'];
    $data_nascimento = $_POST['data_nascimento'];
    $senha = $_POST['senha'];
    $fone = $_POST['fone'];

    // Verifica se já existe o email ou o user
    $check = $conn->prepare("SELECT id_user FROM tb_usuarios WHERE email = ? OR id_user = ?");
    $check->bind_param("ss", $email, $user);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $mensagem = "Erro: Email ou usuário já cadastrado!";
    } else {
        // Se não existir, cadastra
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "INSERT INTO tb_usuarios (id_user, nome, email, data_nascimento, senha, fone) 
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssss", $user, $nome, $email, $data_nascimento, $senha_hash, $fone);

        if ($stmt->execute()) {
          header("Location: index.php");
            $mensagem = "Usuário cadastrado com sucesso!";
        } else {
            $mensagem = "Erro ao cadastrar usuário" ;
        }

        $stmt->close();
    }
    $check->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro</title>
  <link rel="stylesheet" href="css/cadastro.css">
  <link rel="shortcut icon" href="./images/shortcuticon.png" type="image/x-icon" style=" weight='10px' ">
</head>
<body>
  <div class="container">

    <div class="left">
      <a href="index.php"><button class="back-btn">&#8592;</button></a>
      <img src="images/logop.png" alt="Logo" class="logo">
      <h2>Cadastre-se</h2>
      <p>Insira suas informações para cadastro</p>

      <!-- Mensagem -->
      <?php if (!empty($mensagem)): ?>
        <div class="mensagem"><?= $mensagem ?></div>
      <?php endif; ?>
      
      <form action="#" method="post">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="id_user" placeholder="Usuário" required>
        <input type="email" name="email" placeholder="E-mail" required>
        <div class="dtnsc-fone">
          <input type="date" name="data_nascimento" id="dtnsc" placeholder="Data de Nascimento" required>
          <input type="tel" name="fone" id="fone" placeholder="Telefone" >
        </div>
        <input type="password" name="senha" placeholder="Senha" required>
        
        <button type="submit" class="btn">Entrar</button>
      </form>
    </div>

    <div class="right">
      <img src="images/cadastro.jpeg" alt="Imagem Cadastro">
    </div>

  </div>
</body>
</html>