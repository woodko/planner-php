<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$title = trim($data['title'] ?? '');
$start_date = trim($data['start_date'] ?? '');
$due_date = trim($data['due_date'] ?? '');

if (!$title) {
    echo json_encode(['success' => false, 'error' => 'Пустое название задачи']);
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, status, start_date, due_date) VALUES (?, ?, 'todo', ?, ?)");
$stmt->execute([$user_id, $title, $start_date ?: null, $due_date ?: null]);

$id = $pdo->lastInsertId();

echo json_encode(['success' => true, 'id' => $id]);
