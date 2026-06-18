<?php
session_start();
require_once 'data.php';

$weekDays = ['ПН', 'ВТ', 'СР', 'ЧТ', 'ПТ', 'СБ', 'ВС'];
$currentDay = isset($_GET['day']) ? (int)$_GET['day'] : 0;
if ($currentDay < 0 || $currentDay > 6) $currentDay = 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кинотеатр "Студенческий" – расписание</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f0f0f0; }
        .container { max-width: 1200px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        .nav { margin-bottom: 20px; }
        .nav a { margin: 0 5px; padding: 8px 12px; background: #ddd; text-decoration: none; color: black; border-radius: 4px; }
        .nav a.active { background: #ff6600; color: white; }
        .schedule { display: flex; flex-wrap: wrap; gap: 20px; }
        .film-card { border: 1px solid #ccc; padding: 10px; width: 200px; border-radius: 8px; background: #fafafa; }
        .film-card h3 { margin: 0 0 5px; }
        .film-card button { background: #28a745; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 4px; }
        .login-bar { float: right; }
        .login-bar a { margin-left: 10px; }
        hr { clear: both; }
        footer { margin-top: 30px; text-align: center; font-size: 12px; color: gray; }
    </style>
</head>
<body>
<div class="container">
    <div class="login-bar">
        <?php if (isset($_SESSION['user'])): ?>
            Привет, <?= htmlspecialchars($_SESSION['user']['login']) ?>
            (<?= $_SESSION['user']['role'] == 'admin' ? 'Админ' : 'Пользователь' ?>)
            | <a href="profile.php">Личный кабинет</a>
            | <a href="logout.php">Выйти</a>
        <?php else: ?>
            <a href="login.php">Вход</a> | <a href="register.php">Регистрация</a>
        <?php endif; ?>
        <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] == 'admin'): ?>
            | <a href="admin.php">Админ-панель</a>
        <?php endif; ?>
    </div>
    <h1>Расписание на неделю</h1>
    <div class="nav">
        <?php foreach ($weekDays as $idx => $day): ?>
            <a href="?day=<?= $idx ?>" class="<?= $idx == $currentDay ? 'active' : '' ?>"><?= $day ?></a>
        <?php endforeach; ?>
    </div>
    <div class="schedule">
        <?php
        $filmsOnDay = getFilmsByDay($currentDay);
        if (empty($filmsOnDay)): ?>
            <p>Нет фильмов в этот день.</p>
        <?php else: ?>
            <?php foreach ($filmsOnDay as $film): ?>
                <div class="film-card">
                    <h3><?= htmlspecialchars($film['title']) ?></h3>
                    <p>Зал: <?= $film['hall'] ?></p>
                    <p>Время: <?= $film['time'] ?></p>
                    <p>Цена: <?= $film['price'] ?> руб.</p>
                    <?php if (isset($_SESSION['user'])): ?>
                        <form method="POST" action="booking.php">
                            <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                            <button type="submit">Забронировать</button>
                        </form>
                    <?php else: ?>
                        <button disabled>Войдите для брони</button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <footer>Студенческий проект – кинотеатр. Все данные хранятся в файлах.</footer>
</div>
</body>
</html>