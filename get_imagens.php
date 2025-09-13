<?php
$conn = new mysqli("localhost", "root", "", "foco");

$resultado = $conn->query("SELECT id, url, nome, autor, curtidas FROM imagens_detalhadas");

$imagens = [];

while ($linha = $resultado->fetch_assoc()) {
    $imagens[] = $linha;
}

echo json_encode($imagens);
?>
