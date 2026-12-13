-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 12 2026 г., 15:10
-- Версия сервера: 8.0.19
-- Версия PHP: 8.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `ebike`
--

-- --------------------------------------------------------

--
-- Структура таблицы `bike`
--

CREATE TABLE `bike` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `type_id` int NOT NULL,
  `status_id` int NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike`
--

INSERT INTO `bike` (`id`, `name`, `type_id`, `status_id`, `image`) VALUES
(1, 'EcoCity Comfort', 1, 1, 'bike-city.jpg'),
(2, 'TrailForest Pro', 2, 1, 'bike-mountain.jpg'),
(3, 'CompactFold Air', 3, 1, 'bike-folding.jpg'),
(4, 'ForestCruiser Soft', 1, 2, 'bike-city.jpg'),
(5, 'EcoTour LongRange', 4, 1, 'bike-mountain.jpg'),
(6, 'MintBreeze Step', 1, 3, 'bike-city.jpg');

-- --------------------------------------------------------

--
-- Структура таблицы `bike_status`
--

CREATE TABLE `bike_status` (
  `id` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike_status`
--

INSERT INTO `bike_status` (`id`, `status`) VALUES
(1, 'Доступен'),
(2, 'В аренде'),
(3, 'На обслуживании');

-- --------------------------------------------------------

--
-- Структура таблицы `bike_type`
--

CREATE TABLE `bike_type` (
  `id` int NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `description` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `bike_type`
--

INSERT INTO `bike_type` (`id`, `type`, `description`) VALUES
(1, 'Городской', 'Низкая рама и удобная посадка для парков и набережных'),
(2, 'Горный', 'Амортизационная вилка и цепкие покрышки для лесных троп'),
(3, 'Складной', 'Лёгкая компактная модель для ровных дорожек'),
(4, 'Туристический', 'Увеличенный аккумулятор и багажник для длинных маршрутов');

-- --------------------------------------------------------

--
-- Структура таблицы `rental`
--

CREATE TABLE `rental` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `bike_id` int NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime NOT NULL,
  `status_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rental`
--

INSERT INTO `rental` (`id`, `user_id`, `bike_id`, `start_time`, `end_time`, `status_id`) VALUES
(1, 2, 1, '2026-12-12 12:00:00', '2026-12-12 14:00:00', 1),
(2, 3, 4, '2026-12-11 10:00:00', '2026-12-11 13:00:00', 2),
(3, 2, 2, '2026-12-05 09:00:00', '2026-12-05 12:00:00', 3),
(4, 5, 2, '2026-12-08 14:47:00', '2026-12-19 14:47:00', 2),
(5, 5, 1, '2027-01-01 14:51:00', '2026-12-17 14:51:00', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `rental_status`
--

CREATE TABLE `rental_status` (
  `id` int NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `rental_status`
--

INSERT INTO `rental_status` (`id`, `status`) VALUES
(1, 'Забронировано'),
(2, 'Активна'),
(3, 'Завершена'),
(4, 'Отменена');

-- --------------------------------------------------------

--
-- Структура таблицы `role`
--

CREATE TABLE `role` (
  `id` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `role`
--

INSERT INTO `role` (`id`, `name`) VALUES
(1, 'admin'),
(2, 'user');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `role_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `email`, `password_hash`, `phone`, `role_id`) VALUES
(1, 'admin@ecovelotour.ru', 'admin123', '+7 495 123-45-67', 1),
(2, 'anna.sokolova@example.com', 'client123', '+7 903 555-24-18', 2),
(3, 'dmitry.volkov@example.com', 'volkov', '+7 916 402-11-39', 2),
(4, 'anton.kucher@example.com', 'kucher', '89884033806', 1),
(5, 'vika@mail.ru', '$2y$13$lbHR6l.hoMn.z/NNYvZ/H./0YuvkVC7H8niKH1GaaziL/EWV7CtjG', '89883000000', 2),
(6, 'user@mail.ru', '$2y$13$3jRzQ4/qVhp885Fo4zlpO.FRlHhUrfwuoLbexICIoZuVgMzUFML8.', '89999999999', 2);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `bike`
--
ALTER TABLE `bike`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bike_type_id` (`type_id`),
  ADD KEY `idx_bike_status_id` (`status_id`);

--
-- Индексы таблицы `bike_status`
--
ALTER TABLE `bike_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `bike_type`
--
ALTER TABLE `bike_type`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `rental`
--
ALTER TABLE `rental`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rental_user_id` (`user_id`),
  ADD KEY `idx_rental_bike_id` (`bike_id`),
  ADD KEY `idx_rental_status_id` (`status_id`);

--
-- Индексы таблицы `rental_status`
--
ALTER TABLE `rental_status`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_email` (`email`),
  ADD KEY `idx_user_role_id` (`role_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `bike`
--
ALTER TABLE `bike`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `bike_status`
--
ALTER TABLE `bike_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `bike_type`
--
ALTER TABLE `bike_type`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `rental`
--
ALTER TABLE `rental`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `rental_status`
--
ALTER TABLE `rental_status`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `role`
--
ALTER TABLE `role`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `bike`
--
ALTER TABLE `bike`
  ADD CONSTRAINT `fk_bike_status` FOREIGN KEY (`status_id`) REFERENCES `bike_status` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_bike_type` FOREIGN KEY (`type_id`) REFERENCES `bike_type` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `rental`
--
ALTER TABLE `rental`
  ADD CONSTRAINT `fk_rental_bike` FOREIGN KEY (`bike_id`) REFERENCES `bike` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rental_status` FOREIGN KEY (`status_id`) REFERENCES `rental_status` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rental_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `fk_user_role` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
