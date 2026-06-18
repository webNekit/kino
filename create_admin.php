<?php
require_once 'data.php';

$users = loadUsers();
$adminExists = false;

foreach ($users as $user) {
    if ($user['role'] == 'admin') {
        $adminExists = true;
        break;
    }
}

if ($adminExists) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Админ уже существует</title>
        <style>
            body { font-family: Arial; background: #f0f0f0; display: flex; justify-content: center; align-items: center; height: 100vh; }
            .box { background: white; padding: 30px; border-radius: 10px; text-align: center; max-width: 400px; }
            button { background: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; margin: 10px; }
            .admin-info { background: #e8f4f8; padding: 15px; border-radius: 5px; margin: 20px 0; text-align: left; }
        </style>
    </head>
    <body>
        <div class="box">
            <h2>👑 Администратор уже существует</h2>
            <div class="admin-info">
                <strong>Вход для админа:</strong><
                Логин: <b>admin</b><
                Пароль: <b>admin123</b><
                <small>(Если пароль не подходит, удалите файл users.json и запустите этот скрипт заново)</small>
            </div>
            <a href="login.php"><button>Перейти ко входу</button></a>
            <a href="index.php"><button style="background:#6c757d;">На главную</button></a>
        </div>
    </body>
    </html>
    <?php
} else {
    if (registerUser('admin', 'admin123', 'admin')) {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Админ создан</title>
            <style>
                body { font-family: Arial; background: #f0f0f0; display: flex; justify-content: center; align-items: center; height: 100vh; }
                .box { background: white; padding: 30px; border-radius: 10px; text-align: center; max-width: 400px; }
                .admin-info { background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0; text-align: left; }
                button { background: #28a745; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 5px; margin: 10px; }
            </style>
        </head>
        <body>
            <div class="box">
                <h2>✅ Администратор создан!</h2>
                <div class="admin-info">
                    <strong>Данные для входа:</strong><
                    Логин: <b style="font-size: 18px;">admin</b><
                    Пароль: <b style="font-size: 18px;">admin123</b><
                    <hr>
                    <strong>Возможности админа:</strong><
                    • Добавлять фильмы<
                    • Управлять бронями пользователей<
                    • Изменять статус брони (одобрен/оплачен)<
                    • Отменять любые брони<
                    • Смотреть все бронирования
                </div>
                <a href="login.php"><button>Войти как админ</button></a>
                <a href="index.php"><button style="background:#6c757d;">На главную</button></a>
            </div>
        </body>
        </html>
        <?php
    } else {
        echo "Ошибка при создании администратора";
    }
}
?>