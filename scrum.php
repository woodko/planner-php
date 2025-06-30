<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id = ? ORDER BY due_date ASC");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll();

$columns = [
    'todo' => [],
    'in_progress' => [],
    'done' => [],
];

foreach ($tasks as $task) {
    $status = $task['status'] ?? 'todo';
    if (!isset($columns[$status])) $status = 'todo';
    $columns[$status][] = $task;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Scrum доска</title>
    <meta name="viewport"content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous" defer></script>
    <script src="https://kit.fontawesome.com/259d69c0e0.js" crossorigin="anonymous" defer></script>
    <style>
        .scrum-board { display: flex; gap: 20px; max-width: 1920px; margin: 5% auto;}
        .scrum-column { flex: 1; border-radius: 10px; padding: 10px;  background-color: rgba(95, 105, 116, 0.3);}
        .scrum-column h3 { text-align: center; margin-bottom: 10px; color: #fff;}
        .tasks { min-height: 200px; }
        .task { display: flex; align-items: center; justify-content: space-between; background: #e1e4e8; margin-bottom: 10px; padding: 10px; border-radius: 6px; cursor: grab; }
        .task-title { flex: 1; margin-right: 8px; outline: none; color: #000}
        .task-actions a { color: #ff3b30; text-decoration: none; font-size: 1.2rem; }
        .task-actions a:hover { color: #d12f28; }
        .scrum-column.drag-over { background: #d0ebff; }
    </style>
    <script src="js/scrum.js" defer></script>
</head>
<body>
    <div class="preloader" id="preloader">
        <div class="preloader__spinner"></div>
        <div class="preloader__text">Загрузка...</div>
    </div>   
<?php include 'navigation.php'; ?>
<div class="scrum-board">
    <?php foreach ([
        'todo' => 'Нужно сделать',
        'in_progress' => 'В процессе',
        'done' => 'Готово'
    ] as $status => $label): ?>
        <div class="scrum-column" data-status="<?= $status ?>">
            <h3><?= $label ?></h3>
            <div class="tasks">
                <?php foreach ($columns[$status] as $task): ?>
                    <div class="task" draggable="true" data-id="<?= $task['id'] ?>">
                        <div class="task-title" contenteditable="true"><?= htmlspecialchars($task['title']) ?></div>
                        <div><span>Начало</span> - <?= htmlspecialchars($task['due_date']) ?></div>
                        <div><span>Дедлайн</span> - <?= htmlspecialchars($task['deadline']) ?></div>
                        <div class="task-actions">
                            <a href="delete.php?id=<?= $task['id'] ?>" onclick="return confirm('Удалить задачу?');">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
   <div class="video">
        <video id="nubexVideo" loop="" muted="" autoplay="autoplay" playsinline="" preload="none"> 
            <source src="media/wat.mp4"></source>
        </video>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
