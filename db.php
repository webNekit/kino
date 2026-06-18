<?php
$DB_HOST = '127.0.0.1';
$DB_PORT = 3306;
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'kino';

function getDb() {
    global $DB_HOST, $DB_PORT, $DB_USER, $DB_PASS, $DB_NAME;
    static $conn = null;
    if ($conn !== null) {
        return $conn;
    }

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, '', $DB_PORT);

    $conn->query("CREATE DATABASE IF NOT EXISTS `$DB_NAME` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $conn->select_db($DB_NAME);
    $conn->set_charset('utf8mb4');

    initSchema($conn);

    return $conn;
}

function initSchema($conn) {
    $conn->query("
        CREATE TABLE IF NOT EXISTS users (
            id       INT AUTO_INCREMENT PRIMARY KEY,
            login    VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role     VARCHAR(20)  NOT NULL DEFAULT 'user'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS films (
            id    INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            hall  INT NOT NULL,
            time  VARCHAR(10)  NOT NULL,
            price INT NOT NULL,
            day   INT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS bookings (
            id         INT AUTO_INCREMENT PRIMARY KEY,
            user_id    INT NOT NULL,
            film_id    INT NOT NULL,
            place      INT NOT NULL,
            status     VARCHAR(20) NOT NULL DEFAULT 'одобрен',
            created_at DATETIME    NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $count = (int)$conn->query("SELECT COUNT(*) AS c FROM films")->fetch_assoc()['c'];
    if ($count === 0) {
        seedDemoFilms($conn);
    }
}

function seedDemoFilms($conn) {
    $titles = array('Аватар', 'Барби', 'Оппенгеймер', 'Дюна', 'Джон Уик', 'Матрица', 'Титаник', 'Гладиатор', 'Интерстеллар', 'Форсаж');
    $halls  = array(1, 2, 3, 4, 5, 6);
    $times  = array('10:00', '13:00', '16:00', '19:00', '22:00');

    $stmt = $conn->prepare("INSERT INTO films (title, hall, time, price, day) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisii", $title, $hall, $time, $price, $day);
    for ($day = 0; $day < 7; $day++) {
        $numFilms = rand(5, 10);
        for ($i = 0; $i < $numFilms; $i++) {
            $title = $titles[array_rand($titles)] . ' ' . rand(1, 99);
            $hall  = $halls[array_rand($halls)];
            $time  = $times[array_rand($times)];
            $price = rand(200, 800);
            $stmt->execute();
        }
    }
    $stmt->close();
}
?>
