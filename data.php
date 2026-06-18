<?php
require_once 'db.php';

function loadUsers() {
    $conn = getDb();
    $res = $conn->query("SELECT * FROM users");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function registerUser($login, $pass, $role = 'user') {
    $conn = getDb();
    $stmt = $conn->prepare("SELECT id FROM users WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    if ($stmt->get_result()->fetch_assoc()) {
        return false;
    }
    $hash = password_hash($pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (login, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $login, $hash, $role);
    return $stmt->execute();
}

function findUser($login, $pass) {
    $conn = getDb();
    $stmt = $conn->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $u = $stmt->get_result()->fetch_assoc();
    if ($u && password_verify($pass, $u['password'])) {
        return $u;
    }
    return null;
}

function loadFilms() {
    $conn = getDb();
    $res = $conn->query("SELECT * FROM films ORDER BY id");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function getFilmsByDay($day) {
    $conn = getDb();
    $day = (int)$day;
    $stmt = $conn->prepare("SELECT * FROM films WHERE day = ? ORDER BY time");
    $stmt->bind_param("i", $day);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getFilmById($id) {
    $conn = getDb();
    $id = (int)$id;
    $stmt = $conn->prepare("SELECT * FROM films WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $f = $stmt->get_result()->fetch_assoc();
    return $f ? $f : null;
}

function addFilm($title, $hall, $time, $price, $day) {
    $conn = getDb();
    $hall  = (int)$hall;
    $price = (int)$price;
    $day   = (int)$day;
    $stmt = $conn->prepare("INSERT INTO films (title, hall, time, price, day) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sisii", $title, $hall, $time, $price, $day);
    $stmt->execute();
}

function loadBookings() {
    $conn = getDb();
    $res = $conn->query("SELECT * FROM bookings ORDER BY id");
    return $res->fetch_all(MYSQLI_ASSOC);
}

function isPlaceTaken($filmId, $place) {
    $conn = getDb();
    $filmId = (int)$filmId;
    $place  = (int)$place;
    $stmt = $conn->prepare(
        "SELECT id FROM bookings WHERE film_id = ? AND place = ? AND status <> 'canceled'"
    );
    $stmt->bind_param("ii", $filmId, $place);
    $stmt->execute();
    return (bool)$stmt->get_result()->fetch_assoc();
}

function makeBooking($userId, $filmId, $place) {
    $conn = getDb();
    $userId = (int)$userId;
    $filmId = (int)$filmId;
    $place  = (int)$place;
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare(
            "SELECT id FROM bookings WHERE film_id = ? AND place = ? AND status <> 'canceled' FOR UPDATE"
        );
        $stmt->bind_param("ii", $filmId, $place);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $conn->rollback();
            return false;
        }
        $now = date('Y-m-d H:i:s');
        $stmt = $conn->prepare(
            "INSERT INTO bookings (user_id, film_id, place, status, created_at)
             VALUES (?, ?, ?, 'одобрен', ?)"
        );
        $stmt->bind_param("iiis", $userId, $filmId, $place, $now);
        $stmt->execute();
        $conn->commit();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        return false;
    }
}

function getUserBookings($userId) {
    $conn = getDb();
    $userId = (int)$userId;
    $stmt = $conn->prepare(
        "SELECT * FROM bookings WHERE user_id = ? AND status <> 'canceled' ORDER BY id"
    );
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function cancelBooking($bookingId, $userId, $isAdmin = false) {
    $conn = getDb();
    $bookingId = (int)$bookingId;
    if ($isAdmin) {
        $stmt = $conn->prepare("UPDATE bookings SET status = 'canceled' WHERE id = ?");
        $stmt->bind_param("i", $bookingId);
    } else {
        $userId = (int)$userId;
        $stmt = $conn->prepare("UPDATE bookings SET status = 'canceled' WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $bookingId, $userId);
    }
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

function getAllBookings() {
    return loadBookings();
}

function updateBookingStatus($bookingId, $newStatus) {
    $allowed = array('одобрен', 'оплачен', 'canceled');
    if (!in_array($newStatus, $allowed, true)) {
        return false;
    }
    $conn = getDb();
    $bookingId = (int)$bookingId;
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $bookingId);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}
?>
