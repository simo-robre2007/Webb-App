-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Creato il: Apr 29, 2026 alle 10:05
-- Versione del server: 10.4.32-MariaDB
-- Versione PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_swappitis`
--

-- --------------------------------------------------------

--
-- Struttura della tabella `preferiti`
--

CREATE TABLE `preferiti` (
  `id_utente` int(11) NOT NULL,
  `id_prodotto` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `preferiti`
--

INSERT INTO `preferiti` (`id_utente`, `id_prodotto`) VALUES
(1, 3),
(1, 5),
(1, 2),
(2, 1),
(2, 3),
(2, 9),
(3, 10),
(3, 5),
(4, 1),
(5, 12),
(6, 4),
(7, 6);

-- --------------------------------------------------------

--
-- Struttura della tabella `prodotti`
--

CREATE TABLE `prodotti` (
  `id_prodotto` int(10) NOT NULL,
  `prezzo` decimal(10,0) NOT NULL,
  `descrizione` text DEFAULT NULL,
  `data_pubblicazione` date NOT NULL,
  `status` int(1) NOT NULL,
  `id_utente_owner` int(11) NOT NULL,
  `nome_prodotto` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `prodotti`
--

INSERT INTO `prodotti` (`id_prodotto`, `prezzo`, `descrizione`, `data_pubblicazione`, `status`, `id_utente_owner`, `nome_prodotto`) VALUES
(1, 45, 'Manuale di preparazione al TIL di ingegneria', '2026-04-28', 0, 1, 'Alpha Test - TOLC 1'),
(2, 15, 'Biglietto per il concerto del 15 maggio', '2026-04-29', 1, 2, 'Prevendita concerto'),
(3, 950, 'Laptop Apple M1 (edizione 2020), 8GB RAM, 256GB SSD, come nuovo', '2026-04-26', 1, 3, 'MacBook Pro'),
(4, 20, 'Compasso per disegno tecnico', '2026-04-27', 1, 7, 'Compasso'),
(5, 25, 'Zaino scolastico blu, usato un anno, nessun difetto', '2026-04-29', 1, 6, 'Zaino Seven'),
(6, 15, 'Calcolatrice scientifica, funziona perfettamente', '2026-04-29', 1, 5, 'Calcolatrice Casio fx-991'),
(7, 410, 'Tablet Apple 64GB WiFi, con cover originale inclusa', '2026-04-27', 0, 3, 'iPad Air 4'),
(8, 180, 'Mountain bike taglia 27, telaio in alluminio', '2026-04-26', 1, 1, 'Bicicletta MTB'),
(9, 90, 'Giacca invernale taglia L, impermeabile, come nuova', '2026-04-29', 1, 1, 'Giacca North Face'),
(10, 320, 'Fotocamera reflex con obiettivo 18-55mm incluso', '2026-04-27', 1, 1, 'Canon EOS 200D'),
(11, 320, 'Sneakers taglia 44', '2026-04-26', 1, 2, 'Nike Air Force 07'),
(12, 8, 'Edizione scolastica completa con commento, usata un anno', '2026-04-29', 1, 6, 'Divina Commedia - Dante');

-- --------------------------------------------------------

--
-- Struttura della tabella `recensioni`
--

CREATE TABLE `recensioni` (
  `id_recensione` int(11) NOT NULL,
  `id_utente_scrive` int(10) NOT NULL,
  `id_utente_riceve` int(10) NOT NULL,
  `recensione` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `recensioni`
--

INSERT INTO `recensioni` (`id_recensione`, `id_utente_scrive`, `id_utente_riceve`, `recensione`) VALUES
(1, 2, 1, 'Ottimo prodotto e in buone condizioni'),
(2, 1, 3, 'persona affidabile e prodotto in buone condizioni');

-- --------------------------------------------------------

--
-- Struttura della tabella `transizioni`
--

CREATE TABLE `transizioni` (
  `id_transazione` int(11) NOT NULL,
  `id_utente_compra` int(10) NOT NULL,
  `id_utente_vende` int(10) NOT NULL,
  `id_prodotto` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `transizioni`
--

INSERT INTO `transizioni` (`id_transazione`, `id_utente_compra`, `id_utente_vende`, `id_prodotto`) VALUES
(1, 2, 1, 1),
(2, 1, 3, 7);

-- --------------------------------------------------------

--
-- Struttura della tabella `utenti`
--

CREATE TABLE `utenti` (
  `id_utente` int(10) NOT NULL,
  `username` varchar(30) NOT NULL,
  `nome` varchar(30) NOT NULL,
  `cognome` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(14) NOT NULL,
  `nome_scuola` varchar(30) NOT NULL,
  `anno_scuola` int(5) NOT NULL,
  `indirizzo` varchar(10) NOT NULL,
  `token` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dump dei dati per la tabella `utenti`
--

INSERT INTO `utenti` (`id_utente`, `username`, `nome`, `cognome`, `email`, `password`, `nome_scuola`, `anno_scuola`, `indirizzo`, `token`, `status`) VALUES
(1, 'robre', 'simone', 'robresco', 'simone.robresco@itiscuneo.edu.', 'ciao123', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(2, 'boriz', 'gabriele', 'borello', 'gabriele.borello@itiscuneo.edu', 'cicciogamer89', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(3, 'gondy', 'filippo', 'gondolo', 'filippo.gondolo@itiscuneo.edu.', '1234', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(4, 'torta', 'francesco', 'torterolo', 'francesco.torterolo@itiscuneo.', '1234', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(5, 'fino', 'vittorio', 'fino', 'vittorio.fino@itiscuneo.edu.it', '1234', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(6, 'eric', 'eric', 'giordano', 'eric.giordano@itiscuneo.edu.it', '1234', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1),
(7, 'sara', 'sara', 'bernardi', 'sara.bernardi@itiscuneo.edu.it', '1234', 'ITIS M. Del Pozzo', 5, 'robotica', NULL, 1);

--
-- Indici per le tabelle scaricate
--

--
-- Indici per le tabelle `preferiti`
--
ALTER TABLE `preferiti`
  ADD KEY `id_utente` (`id_utente`),
  ADD KEY `id_prodotto` (`id_prodotto`);

--
-- Indici per le tabelle `prodotti`
--
ALTER TABLE `prodotti`
  ADD PRIMARY KEY (`id_prodotto`),
  ADD KEY `id_utente_owner` (`id_utente_owner`);

--
-- Indici per le tabelle `recensioni`
--
ALTER TABLE `recensioni`
  ADD PRIMARY KEY (`id_recensione`),
  ADD KEY `id_utente_scrive` (`id_utente_scrive`),
  ADD KEY `id_utente_riceve` (`id_utente_riceve`);

--
-- Indici per le tabelle `transizioni`
--
ALTER TABLE `transizioni`
  ADD PRIMARY KEY (`id_transazione`),
  ADD KEY `id_utente_compra` (`id_utente_compra`),
  ADD KEY `id_utente_vende` (`id_utente_vende`),
  ADD KEY `id_prodotto` (`id_prodotto`);

--
-- Indici per le tabelle `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id_utente`);

--
-- AUTO_INCREMENT per le tabelle scaricate
--

--
-- AUTO_INCREMENT per la tabella `prodotti`
--
ALTER TABLE `prodotti`
  MODIFY `id_prodotto` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT per la tabella `recensioni`
--
ALTER TABLE `recensioni`
  MODIFY `id_recensione` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `transizioni`
--
ALTER TABLE `transizioni`
  MODIFY `id_transazione` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT per la tabella `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id_utente` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Limiti per le tabelle scaricate
--

--
-- Limiti per la tabella `preferiti`
--
ALTER TABLE `preferiti`
  ADD CONSTRAINT `preferiti_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utenti` (`id_utente`),
  ADD CONSTRAINT `preferiti_ibfk_2` FOREIGN KEY (`id_prodotto`) REFERENCES `prodotti` (`id_prodotto`);

--
-- Limiti per la tabella `prodotti`
--
ALTER TABLE `prodotti`
  ADD CONSTRAINT `prodotti_ibfk_1` FOREIGN KEY (`id_utente_owner`) REFERENCES `utenti` (`id_utente`);

--
-- Limiti per la tabella `recensioni`
--
ALTER TABLE `recensioni`
  ADD CONSTRAINT `recensioni_ibfk_1` FOREIGN KEY (`id_utente_scrive`) REFERENCES `utenti` (`id_utente`),
  ADD CONSTRAINT `recensioni_ibfk_2` FOREIGN KEY (`id_utente_riceve`) REFERENCES `utenti` (`id_utente`);

--
-- Limiti per la tabella `transizioni`
--
ALTER TABLE `transizioni`
  ADD CONSTRAINT `transizioni_ibfk_1` FOREIGN KEY (`id_utente_compra`) REFERENCES `utenti` (`id_utente`),
  ADD CONSTRAINT `transizioni_ibfk_2` FOREIGN KEY (`id_utente_vende`) REFERENCES `utenti` (`id_utente`),
  ADD CONSTRAINT `transizioni_ibfk_3` FOREIGN KEY (`id_prodotto`) REFERENCES `prodotti` (`id_prodotto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
