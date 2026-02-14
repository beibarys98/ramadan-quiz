-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Фев 14 2026 г., 07:56
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `ramadan_quiz`
--

-- --------------------------------------------------------

--
-- Структура таблицы `question`
--

CREATE TABLE `question` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `question`
--

INSERT INTO `question` (`id`, `question`, `answer`, `created_at`) VALUES
(1, 'В какую ночь Коран был ниспослан на нижайшее небо?', 'В месяце Рамадан в ночь Предопределения (Ляйлят-уль-Кадр).', '2026-02-14 05:23:05'),
(2, 'Где впервые был ниспослан Коран ангелом Джибрилем Пророку Мухаммаду ﷺ?', 'В пещере Хира в окрестностях Мекке.', '2026-02-14 05:23:27'),
(3, 'Сколько лет было Пророку Мухаммаду ﷺ, когда ему было ниспослано первое откровение?', '40 лет.', '2026-02-14 05:26:10');

-- --------------------------------------------------------

--
-- Структура таблицы `visitor`
--

CREATE TABLE `visitor` (
  `id` int(11) NOT NULL,
  `uid` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `visitor`
--

INSERT INTO `visitor` (`id`, `uid`) VALUES
(2, 'hMgE4I5DbzhfRBBL2XOFoym2uEfD5ZaL'),
(3, 'F1lidlvPAMQrHpeuwXUMwmnn5YwcKjXQ'),
(4, 'SHpaLopyUkx2C1Mno2ChddeW_XH1MhVw'),
(5, 'MVwnwWMNDoeDMVchyaFHi8BL-5rAmxXt'),
(6, 'p_YkHNVO3VAK_l45_vwMMJNHsfCM82zk'),
(7, 'K2iSC2ws9ACnkN0kw0p5mHIL0zfIUzkB'),
(8, 'Gd5tJFklyopDHfVut90uG-Z6YhT6-jDW'),
(9, '6HmNedprtGOINph377TVjx-iTJpJsERH'),
(10, 'NfQazOXF5lJrhawEgeqff3Ue7JiIxcQ7'),
(11, 'OxlB9CJxF5mdMqlei63fAVwZsKfHFbg7'),
(12, 's5GZmCt-WXiSShyo4wYNXIvhuYyzpBfH');

-- --------------------------------------------------------

--
-- Структура таблицы `visitor_answer`
--

CREATE TABLE `visitor_answer` (
  `id` int(11) NOT NULL,
  `visitor_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `answer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `visitor_answer`
--

INSERT INTO `visitor_answer` (`id`, `visitor_id`, `question_id`, `answer`, `created_at`) VALUES
(1, 2, 1, 'лайлатул кадр', '2026-02-14 06:17:16'),
(2, 3, 1, 'исра миграж', '2026-02-14 06:18:12'),
(3, 4, 1, 'уп цуп купц ', '2026-02-14 06:20:21'),
(4, 5, 1, 'пцукп уцп цуп ', '2026-02-14 06:20:29'),
(5, 6, 1, 'уквр ер уер еур ', '2026-02-14 06:20:36'),
(6, 7, 1, 'ер укр укр курукр ', '2026-02-14 06:20:59'),
(7, 8, 1, 'eh rg rgre reg ', '2026-02-14 06:38:52'),
(8, 9, 1, 'qwf egreg rewg ', '2026-02-14 06:39:01'),
(9, 10, 1, 'we teh ergd fbyt', '2026-02-14 06:39:20'),
(10, 11, 1, 'yukty rth rth ', '2026-02-14 06:40:37'),
(11, 12, 1, 'ujjfdg erh erh ', '2026-02-14 06:40:45'),
(12, 2, 2, 'хира', '2026-02-14 06:49:54'),
(13, 2, 3, '40', '2026-02-14 06:50:08');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `question`
--
ALTER TABLE `question`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `visitor`
--
ALTER TABLE `visitor`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `visitor_answer`
--
ALTER TABLE `visitor_answer`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_visitor` (`visitor_id`),
  ADD KEY `fk_question` (`question_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `question`
--
ALTER TABLE `question`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `visitor`
--
ALTER TABLE `visitor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `visitor_answer`
--
ALTER TABLE `visitor_answer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `visitor_answer`
--
ALTER TABLE `visitor_answer`
  ADD CONSTRAINT `fk_question` FOREIGN KEY (`question_id`) REFERENCES `question` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_visitor` FOREIGN KEY (`visitor_id`) REFERENCES `visitor` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
