<?php
// navigation.php
$currentPage = basename($_SERVER['PHP_SELF']);
function isActive($page) {
    global $currentPage;
    return $currentPage === $page ? 'active' : '';
}
?>
<header>
    <nav>
        <a href="archive.php" class="<?= isActive('archive.php') ?>">Архив</a>
        <a href="scrum.php" class="<?= isActive('scrum.php') ?>">Доска</a>
        <a href="profile.php" class="<?= isActive('profile.php') ?>">Профиль</a>
        <a href="logout.php">Выйти</a>
    </nav>
</header>

<div class="navigation">
    <div class="menu-toggle"></div>
    <ul class="list">
        <li class="list-item <?= isActive('index.php') ?>" style="--color: #BED057">
            <a href="index.php">
                <span class="icon"><i class="fa-solid fa-list"></i></span>
                <span class="text">Задачи</span>
            </a>
        </li>
        <li class="list-item <?= isActive('archive.php') ?>" style="--color: #D54A27">
            <a href="archive.php">
                <span class="icon"><i class="fa-solid fa-box-archive"></i></span>
                <span class="text">Архив</span>
            </a>
        </li>
        <li class="list-item <?= isActive('scrum.php') ?>" style="--color: #D54A27">
            <a href="scrum.php">
                <span class="icon"><i class="fa-solid fa-box-archive"></i></span>
                <span class="text">Доска</span>
            </a>
        </li>
        <li class="list-item <?= isActive('profile.php') ?>" style="--color: #1AA313">
            <a href="profile.php">
                <span class="icon"><i class="fa-solid fa-circle-user"></i></span>
                <span class="text">Профиль</span>
            </a>
        </li>
        <li class="list-item" style="--color: #5437F5">
            <a href="logout.php">
                <span class="icon"><i class="fa-solid fa-door-open"></i></span>
                <span class="text">Выйти</span>
            </a>
        </li>
    </ul>
</div>
