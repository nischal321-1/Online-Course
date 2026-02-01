<?php
require_once '../includes/init.php';

$term = trim($_GET['term'] ?? '');
header('Content-Type: application/json');

if ($term === '') {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, title FROM courses WHERE title LIKE :term LIMIT 10");
$stmt->execute([':term' => "%$term%"]);
echo json_encode($stmt->fetchAll());
