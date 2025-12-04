

--
-- БД: `lekcii`
--

-- --------------------------------------------------------

--
-- Структура на таблица `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(4) NOT NULL AUTO_INCREMENT,
  `uname` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `upass` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `upassenc` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=3 ;

--
-- Схема на данните от таблица `users`
--

INSERT INTO `users` (`id`, `uname`, `upass`, `upassenc`) VALUES
(1, 'ivan', '123', '*23AE809DDACAF96AF0FD78ED04B6A265E05AA257'),
(2, 'petr', '321', '');

-- --------------------------------------------------------

--
-- Структура на таблица `users_pics`
--

CREATE TABLE IF NOT EXISTS `users_pics` (
  `id` int(6) NOT NULL,
  `id_user` int(4) NOT NULL,
  `pic_src` varchar(250) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Схема на данните от таблица `users_pics`
--

INSERT INTO `users_pics` (`id`, `id_user`, `pic_src`) VALUES
(0, 1, 'pics/1242014100101_DSC3001.jpg'),
(0, 1, 'pics/1242014100150Netherlands-15.jpg'),
(0, 1, 'pics/1242014100536y96trs_4.jpg'),
(0, 1, 'pics/1242014100546r0ejh3_4.jpg');

