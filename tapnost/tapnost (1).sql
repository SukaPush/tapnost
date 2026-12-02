-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 02 2026 г., 16:16
-- Версия сервера: 10.3.22-MariaDB-log
-- Версия PHP: 7.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `tapnost`
--

-- --------------------------------------------------------

--
-- Структура таблицы `skins`
--

CREATE TABLE `skins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_file` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` bigint(20) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `skins`
--

INSERT INTO `skins` (`id`, `name`, `image_file`, `price`, `description`) VALUES
(1, 'Обычный', 'MellClick.png', 0, 'Стандартный скин'),
(2, 'Бурмалда', 'burmalda.png', 100, 'Бурмалда от Меллстроя'),
(3, 'Чекушка', 'chekushka.png', 500, 'Чекушка в руках'),
(4, 'Ам-ам-ам', 'am-am-am.png', 1500, 'Ам-ам-ам момент'),
(5, 'Еще посидим...', 'eshe-posidim.png', 5000, 'Еще посидим...'),
(6, 'Мега-Меллстройность', 'mega-mellstroinost.gif', 15000, 'Мега сила Меллстроя'),
(7, 'Котость', 'kotost.png', 50000, 'Котость Меллстроя'),
(8, 'Я УЖЕ КРАСНЫЙ!', 'ya-uzhe-krasniy.png', 100000, 'Самый редкий скин!');

-- --------------------------------------------------------

--
-- Структура таблицы `upgrades`
--

CREATE TABLE `upgrades` (
  `id` int(11) NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` bigint(20) NOT NULL,
  `click_multiplier` int(11) DEFAULT 1,
  `auto_click` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `upgrades`
--

INSERT INTO `upgrades` (`id`, `name`, `description`, `price`, `click_multiplier`, `auto_click`) VALUES
(1, 'Двойной клик', 'Каждый клик дает x2', 50, 2, 0),
(2, 'Тройной клик', 'Каждый клик дает x3', 200, 3, 0),
(3, 'Авто-кликер', 'Автоматически +1 в секунду', 500, 1, 1),
(4, 'Мега клик', 'Каждый клик дает x5', 2000, 5, 0),
(5, 'Супер авто-кликер', 'Автоматически +5 в секунду', 10000, 1, 5),
(6, 'Ультра клик', 'Каждый клик дает x10', 50000, 10, 0),
(7, 'Божественный авто-кликер', 'Автоматически +20 в секунду', 100000, 1, 20);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `skins`
--
ALTER TABLE `skins`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `upgrades`
--
ALTER TABLE `upgrades`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `skins`
--
ALTER TABLE `skins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `upgrades`
--
ALTER TABLE `upgrades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
