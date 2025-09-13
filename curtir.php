<?php
$conn = new mysqli("localhost", "root", "", "foco");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $id = intval($_POST['id']);
    $conn->query("UPDATE imagens_detalhadas SET curtidas = curtidas + 1 WHERE id = $id");

    $res = $conn->query("SELECT curtidas FROM imagens_detalhadas WHERE id = $id");
    $curtidas = $res->fetch_assoc();
    echo $curtidas['curtidas'];
}
