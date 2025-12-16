-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Gegenereerd op: 30 jun 2025 om 00:05
-- Serverversie: 10.4.32-MariaDB
-- PHP-versie: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gamereview`
--

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `catagorie`
--

CREATE TABLE `catagorie` (
  `id` int(11) NOT NULL,
  `genre` varchar(255) NOT NULL,
  `beschrijving` varchar(255) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `catagorie`
--

INSERT INTO `catagorie` (`id`, `genre`, `beschrijving`, `img`) VALUES
(1, 'Simulator', 'Simulatiegames laten je dingen uit het echte leven nadoen. Denk aan autorijden, vliegen of een stad besturen.', 'img/sims4.jpg'),
(2, 'Shooter', 'In shooters draait alles om actie en schieten. Je neemt het op tegen vijanden met verschillende wapens.', 'img/shooter.jpg'),
(3, 'Sport', 'Sportgames laten je bekende sporten spelen, zoals voetbal, basketbal of racen.', 'img/Fifa_23.jpg'),
(4, 'Battle Royale', 'In battle royale-games speel je tegen veel anderen tegelijk. Degene die als laatste overblijft, wint.', 'img/Battle_Royale.jpg'),
(5, 'Action', 'Actiegames zitten vol spanning en snelheid. Je moet vechten, rennen en snel reageren.', 'img/action.jpg'),
(6, 'Survival', 'Bij survivalgames moet je zien te overleven in een gevaarlijke omgeving. Je zoekt eten, bouwt dingen en blijft uit de buurt van vijanden.', 'img/survival.jpg'),
(7, 'RPG ', 'In RPG’s speel je een personage in een verhaal. Je maakt keuzes, gaat op avontuur en maakt je personage sterker.', 'img/rpg.jpg');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `contactberichten`
--

CREATE TABLE `contactberichten` (
  `id` int(11) NOT NULL,
  `naam` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `bericht` text DEFAULT NULL,
  `datum` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `contactberichten`
--

INSERT INTO `contactberichten` (`id`, `naam`, `email`, `bericht`, `datum`) VALUES
(1, 'test123', 'test12@gmail.com', 'hoi', '2025-05-18 23:18:08');

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `naam` varchar(255) NOT NULL,
  `genre` varchar(255) NOT NULL,
  `beschrijving` varchar(255) NOT NULL,
  `prijs` decimal(7,2) NOT NULL,
  `img` varchar(255) NOT NULL,
  `catagorie_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `games`
--

INSERT INTO `games` (`id`, `naam`, `genre`, `beschrijving`, `prijs`, `img`, `catagorie_id`) VALUES
(1, 'Minecraft', 'Survival', 'Minecraft is een populaire sandbox game waarin spelers een wereld van blokken kunnen verkennen, bouwen en overleven. Je kunt materialen verzamelen, gebouwen maken, avonturen beleven en je eigen regels bepalen in een eindeloze open wereld.\r\n\r\n\r\n\r\n', 24.99, 'img/Minecraft.jpg', 6),
(2, 'Fortnite', 'Battle Royale', 'Fortnite is een populaire battle royale game waar 100 spelers het tegen elkaar opnemen op een eiland. Verzamel wapens, bouw schuilplaatsen en strijd om als laatste over te blijven. Het spel staat bekend om zijn kleurrijke stijl en dynamische evenementen.\r', 0.00, 'img/Fortnite.jpg', 4),
(3, 'Rainbow Six Siege', 'Shooter', 'Rainbow Six Siege is een tactische first-person shooter waarin teams van 5 spelers strijden om doelen te behalen, zoals het verdedigen of aanvallen van een locatie. Spelers gebruiken unieke operators met speciale vaardigheden, wat strategie en teamwork.', 19.99, 'img/Rainbow_Six_Siege.jpg', 2),
(4, 'Call Of Duty Black Ops Six', 'Shooter', 'Call of Duty: Black Ops 6 is een intense first-person shooter met een boeiende singleplayercampagne, dynamische multiplayer-maps en de terugkeer van de iconische Zombies-modus. Het biedt spannende actie en strategisch teamwork in een realistische setting.', 69.99, 'img/Call_Of_Duty.jpg', 2),
(5, 'GTA 5', 'Action', 'Grand Theft Auto V (GTA 5) is een open-world actie-avonturenspel waarin spelers de levens van drie criminelen volgen in de stad Los Santos. Je kunt missions uitvoeren, wapens gebruiken, voertuigen stelen en de stad verkennen.', 29.99, 'img/GTA_5.jpg', 5),
(6, 'Terraria', 'Survival', 'Terraria is een 2D sandbox game waarin spelers de wereld kunnen verkennen, bouwen en vechten tegen vijanden. Je graaft, verzamelt materialen en ontdekt allerlei geheimen. Het spel biedt een eindeloze hoeveelheid avonturen en creativiteit', 9.99, 'img/Terraria.jpg', 6),
(7, 'Red Dead Redemption 2', 'Action', 'Een open-world actiegame waarin je als Arthur Morgan door het Wilde Westen reist. Voltooi missies, vecht, jaag en ervaar een diep verhaal over verraad en vriendschap.', 59.99, 'img/Red_Dead_Redemption_2.jpg', 5),
(8, 'Among Us', 'survival', 'Een sociale deductie game waar je als bemanningslid probeert te overleven of als bedrieger je team te saboteren. Vertrouw niemand, behalve jezelf!', 5.99, 'img/Among_Us.jpg', 6),
(9, 'Elden Ring', 'RPG', 'Een open-wereld RPG waar je de \"Lands Between\" moet doorkruisen, vol gevaarlijke vijanden en epische gevechten.', 59.99, 'img/Elden_Ring.jpg', 7),
(10, 'FIFA 23', 'Sport', 'Het populaire voetbalspel met realistische gameplay, meerdere modi en de nieuwste teams en stadions. Speel in toernooien of online.', 69.99, 'img/Fifa_23.jpg', 3),
(11, 'Spider-Man Miles Morales', 'Action', 'Speel als Miles Morales, de nieuwe Spider-Man, terwijl je New York beschermt tegen nieuwe vijanden met spannende web-swinging acties.', 49.99, 'img/Spider_Man_Miles_Morales.jpg', 5),
(12, 'The Last of Us Part 2', 'Action', 'Een aangrijpend verhaal van wraak en overleving in een post-apocalyptische wereld, met prachtige visuals en emotionele verhaallijnen.', 39.99, 'img/The_Last_Of_Us_Part_2.jpg', 5),
(13, 'Dark Souls 3', 'RPG', 'Een uitdagende en duistere RPG waar je als held door een dodelijke wereld vol monsters en valstrikken navigeert in gevechten die vaardigheid vereisen.', 39.99, 'img/Dark_Souls_3.jpg', 7),
(14, 'Stardew Valley', 'Simulator', 'Start een boerderij, bouw relaties op met dorpsbewoners, en ontdek het geheim van de ondergrondse mijnen in dit rustgevende landbouwspel.', 13.99, 'img/Stardew_Valley.jpg', 1),
(15, 'Apex Legends', 'Battle Royale', 'Een gratis battle royale waarin je speelt als één van de unieke “Legends” met speciale vaardigheden, in snelle en dynamische gevechten.', 0.00, 'img/Apex_Legends.jpg', 4),
(16, 'Overwatch 2', 'Shooter', 'Een teamgebaseerde multiplayer-shooter met helden, elk met unieke vaardigheden, die samen strijden in dynamische teamgevechten.', 0.00, 'img/Overwatch_2.jpg', 2),
(17, 'Rocket League', 'Sport', 'Speel voetbal met voertuigen in deze snelle en competitieve multiplayer-game.', 0.00, 'img/Rocket_League.jpg', 3),
(18, 'The Sims 4', 'Simulator', 'Creëer en beheer het leven van je Sims in deze populaire levenssimulatiegame.', 0.00, 'img/The_Sims_4.jpg', 1),
(19, 'ark survival evolved', 'survival', 'Gestrand op de kust van een mysterieus eiland, moet je leren overleven. Gebruik je instincten om de oeroude wezens die door het land zwerven te doden of te temmen, en ontmoet andere spelers om te overleven, domineren... en ontsnappen!', 14.76, 'img/ark.jpg', 6),
(20, 'The Forest', 'Survival', 'Het spel speelt zich af op een afgelegen, zwaar bebost schiereiland, waar het spelerspersonage Eric LeBlanc kannibalistische monsters moet bevechten,  terwijl hij op zoek is naar zijn zoon Timmy na een vliegtuigongeluk. ', 4.59, 'img/The_Forest.jpg', 6);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `naam` varchar(255) NOT NULL,
  `review` varchar(255) NOT NULL,
  `likes` int(11) NOT NULL,
  `game_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `reviews`
--

INSERT INTO `reviews` (`id`, `naam`, `review`, `likes`, `game_id`) VALUES
(7, 'pietje', 'gaaf spel', 6, 14),
(8, 'JB', 'Wow dit is het beste spel ooit', 0, 13),
(9, 'henk', 'Dit is echt een fantastisch spel als je even wil ontspannen', 3, 14),
(12, 'Jason', 'Leuk en positief spel', 0, 17),
(13, 'dqw', 'Niet leuk te veel geweld', 2, 5),
(15, 'jj', 'ss', 1, 16),
(16, 'jjj@jj', 'Ja super leuk', 0, 16),
(17, 'jjj@jj', 'super leuk en gaaf schiet sdpel', 0, 3),
(18, 'jjj@jj', 'een goed team gaat je een hoop geld kosten', 0, 10),
(19, 'jjj@jj', 'super leuk schietspel', 0, 3);

-- --------------------------------------------------------

--
-- Tabelstructuur voor tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Gegevens worden geëxporteerd voor tabel `users`
--

INSERT INTO `users` (`id`, `password`, `email`, `role`, `created_at`) VALUES
(7, '$2y$10$pUBFfIaecEhMZ8clxUXX9uAdZZSAH4pU/NHwrxuZqWzdntthbo6lu', 'test@gmail.com', 'member', '2025-06-03 12:08:09'),
(8, '$2y$10$Qcy3d39iJzhSIe6U/.DCyeCBb1RJZtX2/38LDVb85RaxBeBJLhXby', 'sejla.cosic@gmail.com', 'member', '2025-06-12 16:07:28'),
(9, '$2y$10$1bb0Yqjf0nSwt891FUG4VueJ.1kNvMFEJ/QuYimem4uB7uAEYOorq', 'jj@jj', 'admin', '2025-06-20 17:34:32'),
(10, '$2y$10$4JdInxxmCE5OaYznkVYxZ.Yj1L8h9cERq1KtQzaVnpnuI9eDForwG', 'jjj@jj', 'member', '2025-06-20 19:09:16'),
(11, 'js', 'game@admin.nl', 'admin', '2025-06-20 19:10:24');

--
-- Indexen voor geëxporteerde tabellen
--

--
-- Indexen voor tabel `catagorie`
--
ALTER TABLE `catagorie`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `contactberichten`
--
ALTER TABLE `contactberichten`
  ADD PRIMARY KEY (`id`);

--
-- Indexen voor tabel `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD KEY `catagorie` (`catagorie_id`);

--
-- Indexen voor tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `review_id` (`game_id`);

--
-- Indexen voor tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT voor geëxporteerde tabellen
--

--
-- AUTO_INCREMENT voor een tabel `catagorie`
--
ALTER TABLE `catagorie`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT voor een tabel `contactberichten`
--
ALTER TABLE `contactberichten`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT voor een tabel `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT voor een tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT voor een tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Beperkingen voor geëxporteerde tabellen
--

--
-- Beperkingen voor tabel `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`catagorie_id`) REFERENCES `catagorie` (`id`);

--
-- Beperkingen voor tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
