<?php
session_start();
require_once 'data.php';
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { header('Location: index.php'); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_film'])) {
    addFilm($_POST['title'], (int)$_POST['hall'], $_POST['time'], (int)$_POST['price'], (int)$_POST['day']);
    header('Location: admin.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_cancel_booking'])) {
    cancelBooking($_POST['booking_id'], null, true);
    header('Location: admin.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_status'])) {
    updateBookingStatus($_POST['booking_id'], $_POST['new_status']);
    header('Location: admin.php');
    exit;
}

$allBookings = getAllBookings();
$films = loadFilms();
?>
<!DOCTYPE html>
<html>
<head><title>Админ-панель</title><style>table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccc;padding:5px}</style></head>
<body>
<div class="container">
    <h2>Админ-панель</h2>
    <a href="index.php">На сайт</a> | <a href="logout.php">Выйти</a>
    <hr>
    <h3>Добавить фильм</h3>
    <form method="POST">
        <input name="title" placeholder="Название" required>
        <select name="hall"><?php for($i=1;$i<=6;$i++) echo "<option value='$i'>Зал $i</option>"; ?></select>
        <input name="time" placeholder="Время (10:00)" required>
        <input name="price" type="number" placeholder="Цена" required>
        <select name="day"><?php for($d=0;$d<7;$d++) echo "<option value='$d'>День $d (0=ПН..6=ВС)</option>"; ?></select>
        <button type="submit" name="add_film">Добавить</button>
    </form>
    <hr>
    <h3>Все брони пользователей</h3>
    <table>
        <tr><th>ID брони</th><th>ID пользователя</th><th>Фильм</th><th>Место</th><th>Статус</th><th>Изменить статус</th><th>Отмена</th></tr>
        <?php foreach ($allBookings as $b):
            $film = getFilmById($b['film_id']);
            $filmName = $film ? $film['title'] : '?';
        ?>
        <tr>
            <td><?= $b['id'] ?></td>
            <td><?= $b['user_id'] ?></td>
            <td><?= htmlspecialchars($filmName) ?></td>
            <td><?= $b['place'] ?></td>
            <td><?= $b['status'] ?></td>
            <td>
                <form method="POST" style="display:inline">
                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                    <select name="new_status"><option>одобрен</option><option>оплачен</option><option>canceled</option></select>
                    <button type="submit" name="change_status">Обновить</button>
                </form>
            </td>
            <td>
                <form method="POST">
                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                    <button type="submit" name="admin_cancel_booking" onclick="return confirm('Отменить бронь пользователя?')">Отменить</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>