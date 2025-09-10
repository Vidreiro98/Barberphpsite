<?php
require 'db_connect.php';

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("DELETE FROM Tipos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

$conn->close();

// Redireciona de volta para a página principal
header("Location: barba.php");
exit;
?>
