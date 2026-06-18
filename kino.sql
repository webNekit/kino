-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: localhost
-- Время создания: Июн 18 2026 г., 22:03
-- Версия сервера: 10.4.28-MariaDB
-- Версия PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kino`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `film_id` int(11) NOT NULL,
  `place` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'одобрен',
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `films`
--

CREATE TABLE `films` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `hall` int(11) NOT NULL,
  `time` varchar(10) NOT NULL,
  `price` int(11) NOT NULL,
  `day` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `films`
--

INSERT INTO `films` (`id`, `title`, `hall`, `time`, `price`, `day`) VALUES
(1, 'Барби 88', 3, '22:00', 328, 0),
(2, 'Форсаж 36', 6, '13:00', 354, 0),
(3, 'Аватар 84', 1, '19:00', 402, 0),
(4, 'Матрица 77', 5, '10:00', 627, 0),
(5, 'Форсаж 26', 6, '19:00', 786, 0),
(6, 'Матрица 69', 3, '10:00', 790, 0),
(7, 'Барби 94', 4, '10:00', 376, 0),
(8, 'Форсаж 39', 3, '22:00', 547, 0),
(9, 'Джон Уик 91', 2, '16:00', 444, 0),
(10, 'Интерстеллар 12', 4, '10:00', 760, 1),
(11, 'Гладиатор 34', 4, '16:00', 685, 1),
(12, 'Интерстеллар 11', 4, '10:00', 233, 1),
(13, 'Гладиатор 52', 4, '19:00', 745, 1),
(14, 'Дюна 71', 4, '22:00', 629, 1),
(15, 'Титаник 86', 1, '16:00', 653, 1),
(16, 'Интерстеллар 60', 2, '16:00', 614, 2),
(17, 'Джон Уик 25', 5, '13:00', 558, 2),
(18, 'Дюна 8', 3, '22:00', 219, 2),
(19, 'Интерстеллар 84', 6, '22:00', 427, 2),
(20, 'Форсаж 92', 2, '16:00', 605, 2),
(21, 'Аватар 30', 5, '16:00', 742, 3),
(22, 'Джон Уик 47', 4, '22:00', 596, 3),
(23, 'Дюна 22', 2, '10:00', 795, 3),
(24, 'Барби 3', 6, '13:00', 493, 3),
(25, 'Матрица 99', 4, '10:00', 446, 3),
(26, 'Интерстеллар 3', 1, '22:00', 375, 3),
(27, 'Барби 49', 4, '10:00', 201, 3),
(28, 'Гладиатор 11', 5, '13:00', 480, 4),
(29, 'Титаник 64', 1, '22:00', 765, 4),
(30, 'Интерстеллар 45', 3, '13:00', 384, 4),
(31, 'Джон Уик 39', 5, '16:00', 694, 4),
(32, 'Оппенгеймер 67', 1, '16:00', 356, 4),
(33, 'Гладиатор 33', 1, '16:00', 661, 4),
(34, 'Матрица 18', 4, '19:00', 410, 4),
(35, 'Джон Уик 2', 1, '19:00', 509, 4),
(36, 'Оппенгеймер 57', 5, '19:00', 461, 4),
(37, 'Матрица 49', 3, '10:00', 697, 4),
(38, 'Джон Уик 74', 1, '16:00', 709, 5),
(39, 'Барби 85', 5, '19:00', 445, 5),
(40, 'Интерстеллар 21', 6, '22:00', 678, 5),
(41, 'Титаник 81', 6, '16:00', 543, 5),
(42, 'Барби 75', 5, '16:00', 706, 5),
(43, 'Титаник 46', 3, '16:00', 521, 5),
(44, 'Гладиатор 58', 5, '16:00', 628, 5),
(45, 'Аватар 61', 6, '22:00', 524, 5),
(46, 'Барби 57', 2, '16:00', 629, 5),
(47, 'Интерстеллар 91', 4, '13:00', 630, 5),
(48, 'Титаник 89', 4, '22:00', 382, 6),
(49, 'Интерстеллар 83', 1, '10:00', 585, 6),
(50, 'Форсаж 6', 6, '22:00', 233, 6),
(51, 'Форсаж 30', 2, '22:00', 534, 6),
(52, 'Матрица 33', 6, '22:00', 275, 6),
(53, 'Джон Уик 66', 2, '13:00', 467, 6);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `role`) VALUES
(3, 'admin', '$2y$12$vbNTpyh4pFz7GSNHzEyqLu0Uo6HaJ9cDtKHbOSm7CoPRGasLRd.y.', 'admin');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `films`
--
ALTER TABLE `films`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `films`
--
ALTER TABLE `films`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
