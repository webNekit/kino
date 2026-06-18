<?php
session_start();
require_once 'data.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$filmId = null;

if (isset($_POST['film_id'])) {
    $filmId = $_POST['film_id'];
} elseif (isset($_GET['film_id'])) {
    $filmId = $_GET['film_id'];
} elseif (isset($_POST['film_id_hidden'])) {
    $filmId = $_POST['film_id_hidden'];
}

if (!$filmId) {
    die("Ошибка: Фильм не выбран. <a href='index.php'>Вернуться к расписанию</a>");
}

$film = getFilmById($filmId);
if (!$film) {
    die("Ошибка: Фильм не найден. <a href='index.php'>Вернуться к расписанию</a>");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place'])) {
    $place = (int)$_POST['place'];
    if ($place < 1 || $place > 30) {
        $error = "Неверное место (1-30).";
    } else {
        if (makeBooking($_SESSION['user']['id'], $filmId, $place)) {
            $success = "Место $place успешно забронировано!";
        } else {
            $error = "Место $place уже занято. Выберите другое.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Выбор места</title>
    <style>
        body { font-family: Arial; background: #eee; }
        .container { width: 650px; margin: 50px auto; background: white; padding: 20px; border-radius: 8px; }
        .screen { background: #333; color: white; text-align: center; padding: 10px; margin-bottom: 20px; font-weight: bold; }
        .seats { display: grid; grid-template-columns: repeat(10, 1fr); gap: 10px; margin-bottom: 20px; }
        .seat { text-align: center; padding: 10px; background: #ddd; border-radius: 5px; cursor: pointer; }
        .seat input { margin-right: 5px; cursor: pointer; }
        .seat.taken { background: #dc3545; color: white; cursor: not-allowed; }
        .seat.taken input { cursor: not-allowed; }
        .info { margin-top: 20px; padding: 10px; background: #f0f0f0; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; font-size: 16px; }
        button:hover { background: #0056b3; }
        .error { color: red; padding: 10px; background: #ffe0e0; border-radius: 5px; margin: 10px 0; }
        .success { color: green; padding: 10px; background: #e0ffe0; border-radius: 5px; margin: 10px 0; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .back-link { margin-top: 20px; display: inline-block; }
        h2 { margin-top: 0; }
    </style>
</head>
<body>
<div class="container">
    <h2>Выбор места</h2>
    <div class="info">
        <strong><?= htmlspecialchars($film['title']) ?></strong>

        Зал №<?= $film['hall'] ?> • Сеанс: <?= $film['time'] ?> • Цена: <?= $film['price'] ?> руб.
    </div>
    
    <div class="screen">ЭКРАН</div>
    
    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
        <a href="profile.php" class="back-link">→ Перейти в личный кабинет</a>
        <a href="index.php" class="back-link" style="margin-left: 20px;">→ Вернуться к расписанию</a>
    <?php else: ?>
        <form method="POST">
            <input type="hidden" name="film_id_hidden" value="<?= $filmId ?>">
            
            <div class="seats">
                <?php for ($i = 1; $i <= 30; $i++):
                    $taken = isPlaceTaken($filmId, $i);
                    $disabled = $taken ? 'disabled' : '';
                ?>
                    <label class="seat <?= $taken ? 'taken' : '' ?>">
                        <input type="radio" name="place" value="<?= $i ?>" <?= $disabled ?> required> <?= $i ?>
                    </label>
                <?php endfor; ?>
            </div>
            <button type="submit">Забронировать выбранное место</button>
            </form>
        <a href="index.php" class="back-link">← Вернуться к расписанию</a>
    <?php endif; ?>
</div>
</body>
</html>