

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `cereri_pre_cazare` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `nume` varchar(100) DEFAULT NULL,
  `facultate` varchar(50) DEFAULT NULL,
  `medie` decimal(4,2) DEFAULT NULL,
  `cnp` varchar(13) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `anstd` int(11) DEFAULT NULL,
  `caz_special` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `decontari` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seriaAbonament` varchar(50) DEFAULT NULL,
  `rutaAbonament` varchar(100) DEFAULT NULL,
  `tipAbonament` varchar(50) DEFAULT NULL,
  `dataPerioada` date DEFAULT NULL,
  `valoare` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `programari` (
  `id` int(11) NOT NULL,
  `nume` varchar(100) DEFAULT NULL,
  `complex` varchar(50) DEFAULT NULL,
  `camin` varchar(50) DEFAULT NULL,
  `etaj` int(11) DEFAULT NULL,
  `nr_masina` int(11) DEFAULT NULL,
  `data_programare` date DEFAULT NULL,
  `ora_programare` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nume` varchar(50) DEFAULT NULL,
  `prenume` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `role` varchar(10) DEFAULT 'student'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


ALTER TABLE `cereri_pre_cazare`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `decontari`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `programari`
  ADD PRIMARY KEY (`id`);

ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);


ALTER TABLE `cereri_pre_cazare`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `decontari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

ALTER TABLE `programari`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

