<?php
session_start();
require_once 'data.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$userId = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_booking'])) {
    cancelBooking($_POST['booking_id'], $userId);
    header('Location: profile.php');
    exit;
}
$myBookings = getUserBookings($userId);
?>
<!DOCTYPE html>
<html>
<head><title>Личный кабинет</title><style>table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccc;padding:8px}</style></head>
<body>
<div class="container">
    <h2>Мои брони</h2>
    <a href="index.php">← Расписание</a> | <a href="logout.php">Выйти</a>
    <?php if (empty($myBookings)): ?>
        <p>У вас пока нет броней.</p>
    <?php else: ?>
        <table>
            <tr><th>Фильм</th><th>Зал</th><th>Время</th><th>Место</th><th>Статус</th><th>Действие</th></tr>
            <?php foreach ($myBookings as $b):
                $film = getFilmById($b['film_id']);
                if (!$film) continue;
                ?>
                <tr>
                    <td><?= htmlspecialchars($film['title']) ?></td>
                    <td><?= $film['hall'] ?></td>
                    <td><?= $film['time'] ?></td>
                    <td><?= $b['place'] ?></td>
                    <td><?= $b['status'] ?></td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                            <button type="submit" name="cancel_booking" onclick="return confirm('Отменить бронь?')">Отменить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</div>
</body>
</html>
