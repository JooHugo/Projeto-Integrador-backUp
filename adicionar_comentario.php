<?php
session_start();
$conn = new mysqli("localhost", "root", "", "galeria");

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$usuarioLogado = $_SESSION['usuario'] ?? null;

if (!$usuarioLogado) {
    echo json_encode(['error' => 'Usuário não logado']);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imagem_id = intval($_POST['imagem_id'] ?? 0);
    $comentario = $conn->real_escape_string($_POST['comentario'] ?? '');

    if ($imagem_id && $comentario) {
        $sql = "INSERT INTO comentarios (imagem_id, autor, comentario) VALUES ($imagem_id, '$usuarioLogado', '$comentario')";
        if ($conn->query($sql) === TRUE) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['error' => 'Erro ao adicionar comentário: ' . $conn->error]);
        }
    } else {
        echo json_encode(['error' => 'Campos obrigatórios não preenchidos']);
    }
} else {
    echo json_encode(['error' => 'Método inválido']);
}
?>