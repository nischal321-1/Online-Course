<?php
require_once '../includes/init.php';

$id = (int)($_GET['id'] ?? 0);
header('Content-Type: application/json');

$stmt = $pdo->prepare("SELECT email, expertise FROM instructors WHERE id = :id");
$stmt->execute([':id' => $id]);
$inst = $stmt->fetch();

echo json_encode($inst ?: []);
