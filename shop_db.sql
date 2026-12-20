-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Час створення: Гру 18 2026 р., 15:01
-- Версія сервера: 10.11.19-MariaDB
-- Версія PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База даних: `shop_db`
--

-- --------------------------------------------------------

--
-- Структура таблиці `categories`
--

CREATE TABLE `categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`) VALUES
(1, 'Мультиварки та скороварки'),
(2, 'Електрочайники'),
(3, 'Кавомашини та кавоварки'),
(4, 'Пилососи'),
(5, 'Фени');

-- --------------------------------------------------------

--
-- Структура таблиці `products`
--

CREATE TABLE `products` (
  `product_id` int(10) UNSIGNED NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `brand` varchar(100) NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `old_price` decimal(10,2) DEFAULT NULL,
  `description` text NOT NULL,
  `slider_desc` varchar(255) DEFAULT NULL,
  `is_slider` tinyint(1) NOT NULL DEFAULT 0,
  `is_promo` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `products`
--

INSERT INTO `products` (`product_id`, `product_name`, `brand`, `category_id`, `image`, `price`, `old_price`, `description`, `slider_desc`, `is_slider`, `is_promo`) VALUES
(1, 'Мультиварка Tefal Spheric Bowl', 'Tefal', 1, 'uploads/product1.jpg', 4599.00, NULL, 'Мультиварка зі сферичною чашею для рівномірного прогрівання страв та інтуїтивним сенсорним дисплеєм.', NULL, 0, 0),
(2, 'Мультиварка Philips All-in-One', 'Philips', 1, 'uploads/product2.jpg', 5299.00, NULL, 'Багатофункціональна мультиварка-скороварка з технологією приготування під тиском та скляною кришкою в комплекті.', NULL, 0, 0),
(3, 'Мультиварка Moulinex Simply Cook', 'Moulinex', 1, 'uploads/product3.jpg', 3499.00, NULL, 'Компактна мультиварка з 12 автоматичними програмами, антипригарною чашею та функцією підтримання тепла.', NULL, 1, 0),
(4, 'Мультиварка-скороварка Bosch Pro', 'Bosch', 1, 'uploads/product4.jpg', 4199.00, NULL, 'Потужна мультиварка-скороварка в корпусі з нержавіючої сталі з точним контролем температури й тиску.', NULL, 0, 0),
(5, 'Мультиварка-скороварка Panasonic Smart', 'Panasonic', 1, 'uploads/product5.jpg', 2899.00, NULL, 'Надійна мультиварка-скороварка з автоматичними програмами для тушкування, варіння на парі та випікання.', NULL, 0, 0),
(6, 'Мультиварка Redmond MasterChef', 'Redmond', 1, 'uploads/product6.jpg', 3199.00, NULL, 'Універсальна мультиварка з функцією ручного налаштування часу та температури для будь-яких рецептів.', NULL, 0, 0),
(7, 'Скороварка Tefal Ultimate', 'Tefal', 1, 'uploads/product7.jpg', 8999.00, 10000.00, 'Преміальна електрична скороварка високої потужності з багаторівневою системою безпеки та міцною чашею.', 'беріть', 0, 0),
(8, 'Мультиварка Rotex Standard', 'Rotex', 1, 'uploads/product8.jpg', 2199.00, NULL, 'Практична мультиварка для щоденного приготування каш, супів, йогуртів та страв на парі.', NULL, 0, 0),
(9, 'Мультиварка Gorenje ChefTouch', 'Gorenje', 1, 'uploads/product9.jpg', 3799.00, 4988.00, 'Стильна мультиварка із сенсорною панеллю керування, відкладеним стартом та 15 вбудованими програмами.', NULL, 0, 0),
(10, 'Мультиварка Polaris Evo', 'Polaris', 1, 'uploads/product10.jpg', 4899.00, NULL, 'Сучасна мультиварка з технологією 3D-нагріву та зносостійким антипригарним покриттям чаші.', NULL, 0, 0),
(11, 'Мультиварка Yummy Classic', 'Yummy', 1, 'uploads/product11.jpg', 1599.00, NULL, 'Доступна та проста у використанні мультиварка з базовим набором програм для швидкого приготування.', NULL, 0, 0),
(12, 'Мультиварка-скороварка Russell Hobbs Family', 'Russell Hobbs', 1, 'uploads/product12.jpg', 3299.00, NULL, 'Містка мультиварка-скороварка для великої родини з режимами повільного томління та швидкого варіння.', NULL, 0, 0),
(13, 'Електрочайник 2 л 2200 Вт', 'Grunhelm', 2, 'uploads/product13.png', 489.00, NULL, 'Корпус із нержавіючої сталі, швидке кип\'ятіння та захист від перегріву.', NULL, 1, 1),
(14, 'Електрочайник Bosch TWK3A013', 'Bosch', 2, 'uploads/product14.png', 1399.00, NULL, 'Класичний електрочайник об\'ємом 1.7 л зі знімним фільтром від накипу та автовимкненням при закипанні.', NULL, 0, 0),
(15, 'Електрочайник Tefal KI772D38', 'Tefal', 2, 'uploads/product15.png', 2299.00, NULL, 'Скляний електрочайник із підсвічуванням, прихованим нагрівальним елементом та поворотною базою на 360 градусів.', NULL, 0, 0),
(16, 'Кавомашина PHILIPS Series 2200 EP2223/40', 'Philips', 3, 'uploads/product16.png', 14299.00, NULL, 'Автоматична кавомашина з керамічними жорнами та простим сенсорним керуванням.', NULL, 0, 0),
(17, 'Кавомашина DeLonghi Magnifica S ECAM 22.110.B', 'DeLonghi', 3, 'uploads/product17.png', 15999.00, NULL, 'Зернова кавомашина з вбудованою кавомолкою, ручним капучинатором та регулюванням міцності напою.', NULL, 0, 0),
(18, 'Кавоварка крапельна Braun PurAroma 7 KF7120BK', 'Braun', 3, 'uploads/product18.png', 3899.00, 4788.00, 'Крапельна кавоварка з програмованим таймером, скляним кавником на 12 чашок та системою антикрапля.', NULL, 0, 0),
(19, 'Робот-пилосос Dreame Bot D9 MAX Black', 'Dreame', 4, 'uploads/product19.png', 12599.00, NULL, 'Потужність всмоктування 4000 Па, сухе та вологе прибирання з лазерною навігацією.', NULL, 0, 0),
(20, 'Робот-пилосос Roborock Q7 Max Black', 'Roborock', 4, 'uploads/product20.png', 14999.00, NULL, 'Робот-пилосос із LiDAR-навігацією, побудовою 3D-карти приміщення та одночасним сухим і вологим прибиранням.', NULL, 0, 0),
(21, 'Пилосос акумуляторний Dyson V8 Origin', 'Dyson', 4, 'uploads/product21.png', 16499.00, NULL, 'Бездротовий вертикальний пилосос із циклонною фільтрацією та автономною роботою до 40 хвилин.', NULL, 0, 0),
(22, 'Фен BaByliss Air Power Pro D6555DE', 'BaByliss', 5, 'uploads/product22.png', 1500.00, NULL, 'Тихий та потужний фен для швидкого сушіння та укладання волосся.', NULL, 0, 0),
(23, 'Фен First FA-5654-4 UA', 'First', 5, 'uploads/product23.png', 806.00, NULL, 'Фен First FA-5654-4 створений для тих, хто очікує від побутової техніки стабільної роботи, зручності та помітного результату з першого використання. Це надійна модель для домашнього застосування, яка поєднує хорошу продуктивність, продуману конструкцію та комфорт у щоденному догляді за волоссям. Фен підходить для регулярного сушіння й простої укладки, допомагаючи зберігати охайний та доглянутий вигляд зачіски.', NULL, 1, 0),
(37, 'Фен Philips BHD500/00', 'Philips', 5, 'uploads/product37.png', 2299.00, NULL, 'Philips BHD500/00 - це сучасний фен нового покоління, створений для тих, хто прагне поєднати високу ефективність сушки з максимально дбайливим ставленням до волосся. Модель розроблена з урахуванням щоденного використання та відповідає високим стандартам якості Philips, пропонуючи комфортний, передбачуваний і професійний результат у домашніх умовах.', NULL, 0, 0);

-- --------------------------------------------------------

--
-- Структура таблиці `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп даних таблиці `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `email`, `password`, `role`) VALUES
(2, 'User', 'user@gmail.com', '$2y$12$9pBw88MaiE5GNkul2J7RDOS9zX5I0oD0OynT1zJqGixX8HJ99aCue', 0),
(3, 'Admin', 'admin@gmail.com', '$2y$12$7f5xsTAFGd8J/CA.JqKGBus7ajVe/4rGGkl2yG1Ka7WdEXCKOxZUW', 1),
(4, 'тест', 'sadpiece69@gmail.com', '$2y$12$CGyD6jiA8OiXuVvIAnvqtetlEwTdy4SyESLQ9iyOBOk5Hj9viGy2.', 0);

--
-- Індекси збережених таблиць
--

--
-- Індекси таблиці `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Індекси таблиці `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`product_id`),
  ADD KEY `idx_products_category_id` (`category_id`);

--
-- Індекси таблиці `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- AUTO_INCREMENT для збережених таблиць
--

--
-- AUTO_INCREMENT для таблиці `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT для таблиці `products`
--
ALTER TABLE `products`
  MODIFY `product_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT для таблиці `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Обмеження зовнішнього ключа збережених таблиць
--

--
-- Обмеження зовнішнього ключа таблиці `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
