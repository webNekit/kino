<?php
require_once 'data.php';

$admin_login = 'myadmin';
$admin_password = 'mypass123';

if (registerUser($admin_login, $admin_password, 'admin')) {
    echo "<h2 style='color:green'>✅ Администратор создан!</h2>";
    echo "Логин: <b>$admin_login</b>
";
    echo "Пароль: <b>$admin_password</b>
";
    echo "<a href='login.php'>Перейти ко входу</a>";
} else {
    echo "<h2 style='color:red'>❌ Не удалось создать</h2>";
    echo "Возможно, пользователь с таким логином уже существует";
}
?>