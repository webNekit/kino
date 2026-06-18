<?php
require_once 'data.php';

if (registerUser('admin', '123456', 'admin')) {
    echo "✅ Администратор создан!
";
    echo "Логин: <b>admin</b>
";
    echo "Пароль: <b>123456</b>
";
    echo "<a href='login.php'>Перейти к входу</a>";
} else {
    echo "❌ Пользователь admin уже существует.
";
    echo "Попробуйте другой логин или удалите users.json";
}
?>