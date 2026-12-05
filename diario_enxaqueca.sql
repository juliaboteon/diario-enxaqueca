-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/12/2026 às 00:26
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `diario_enxaqueca`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `crises`
--

CREATE TABLE `crises` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_hora` timestamp NOT NULL DEFAULT current_timestamp(),
  `intensidade` int(11) NOT NULL,
  `sintomas` varchar(255) DEFAULT NULL,
  `gatilhos` varchar(255) DEFAULT NULL,
  `medicamento` varchar(100) DEFAULT NULL,
  `horario_inicio` time DEFAULT NULL,
  `teve_aura` enum('sim','nao') NOT NULL DEFAULT 'nao',
  `tipo_aura` varchar(255) DEFAULT NULL,
  `temperatura` decimal(5,2) DEFAULT NULL,
  `pressao` int(11) DEFAULT NULL,
  `umidade` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `crises`
--

INSERT INTO `crises` (`id`, `usuario_id`, `data_hora`, `intensidade`, `sintomas`, `gatilhos`, `medicamento`, `horario_inicio`, `teve_aura`, `tipo_aura`, `temperatura`, `pressao`, `umidade`) VALUES
(1, 1, '2026-10-12 00:15:17', 5, 'Tontura, Fotofobia, Náusea', NULL, 'Dipirona', NULL, 'nao', NULL, NULL, NULL, NULL),
(4, 1, '2026-10-12 01:31:22', 3, 'Fotofobia, Náusea', NULL, 'Dipirona', NULL, 'nao', NULL, NULL, NULL, NULL),
(8, 1, '2026-10-16 20:43:43', 10, 'Fonofobia', NULL, '', NULL, 'nao', NULL, NULL, NULL, NULL),
(9, 1, '2026-10-17 22:06:28', 10, 'Osmofobia, Aura Visual', NULL, '', '19:30:00', 'sim', NULL, NULL, NULL, NULL),
(10, 1, '2026-10-17 22:06:41', 10, 'Osmofobia, Aura Visual', NULL, '', '19:30:00', 'sim', NULL, NULL, NULL, NULL),
(11, 1, '2026-10-17 22:06:59', 4, 'Fonofobia, Osmofobia, Aura Visual', NULL, '', '07:25:00', 'sim', NULL, NULL, NULL, NULL),
(12, 1, '2026-10-17 22:07:28', 6, 'Fonofobia, Osmofobia, Tontura, Aura Sensitiva', NULL, '', '07:25:00', 'sim', NULL, NULL, NULL, NULL),
(13, 1, '2026-10-17 22:10:20', 5, 'Osmofobia, Aura de Fala', NULL, '', '06:30:00', 'sim', NULL, NULL, NULL, NULL),
(14, 1, '2026-10-18 15:38:02', 10, 'Fotofobia, Fonofobia, Osmofobia, Náusea, Tontura, Aura Visual', NULL, 'Dipirona', '21:33:00', 'sim', NULL, NULL, NULL, NULL),
(15, 1, '2026-10-21 22:28:43', 2, 'Fotofobia', NULL, '', '19:28:00', 'nao', '', NULL, NULL, NULL),
(16, 1, '2026-10-21 22:44:18', 7, 'Osmofobia', NULL, '', '19:44:00', 'sim', 'Aura Visual', NULL, NULL, NULL),
(17, 1, '2026-10-21 22:48:08', 4, 'Tontura, Dificuldade de concentração', NULL, '', '19:48:00', 'nao', '', NULL, NULL, NULL),
(18, 1, '2026-10-21 22:49:57', 1, 'Fotofobia, Dificuldade de concentração', NULL, '', '19:49:00', 'sim', 'Aura de Fala', NULL, NULL, NULL),
(19, 1, '2026-10-21 22:51:38', 5, 'Náusea, Bocejos, Dificuldade de concentração', NULL, 'Paracetamol', '19:52:00', 'nao', '', NULL, NULL, NULL),
(20, 1, '2026-10-28 18:49:00', 5, 'Osmofobia, Bocejos, Dificuldade de concentração, Apetite ', NULL, '', NULL, 'sim', 'Aura Sensitiva', NULL, NULL, NULL),
(21, 1, '2026-10-28 23:01:00', 4, 'Osmofobia, Bocejos, Dificuldade de concentração', 'Privação de sono, Jejum prolongado, Estresse Alto, Período Menstrual / TPM', 'Paracetamol', NULL, 'nao', '', 20.35, 1018, 76),
(22, 1, '2026-10-28 08:02:00', 5, 'Tontura', 'Jejum prolongado, Período Menstrual / TPM', '', NULL, 'nao', '', 20.35, 1018, 76),
(25, 1, '2026-11-02 15:16:00', 3, 'Fotofobia, Tontura, Dificuldade de concentração, Apetite', 'Jejum prolongado, Período Menstrual / TPM, Bebida Alcoólica', 'Paracetamol', NULL, 'sim', 'Aura Visual', 29.56, 1009, 60),
(26, 1, '2026-11-06 19:12:00', 7, 'Fotofobia, Bocejos', 'Período Menstrual / TPM', '', NULL, 'nao', '', 26.50, 1009, 50),
(27, 1, '2026-10-23 19:12:00', 2, 'Fonofobia', 'Cafeína', '', NULL, 'nao', '', 26.50, 1013, 54),
(28, 1, '2026-09-27 19:12:00', 1, 'Náusea, Tontura', '', '', NULL, 'nao', '', 26.50, 1009, 50),
(29, 1, '2026-10-20 19:16:00', 10, 'Dor no pescoço', 'Período Menstrual / TPM', '', NULL, 'nao', '', 18.80, 1018, 50),
(30, 1, '2026-10-24 06:16:00', 4, 'Bocejos', 'Bebida Alcoólica', '', NULL, 'nao', '', 20.50, 1007, 96),
(31, 1, '2026-11-08 23:06:00', 9, 'Fonofobia, Bocejos', 'Período Menstrual / TPM', '', NULL, 'nao', '', 19.40, 1010, 76),
(32, 1, '2026-10-07 23:06:00', 3, 'Fonofobia', 'Jejum prolongado', '', NULL, 'nao', '', 19.60, 1011, 78),
(33, 1, '2026-12-01 21:29:00', 0, 'Apetite ', 'Estresse Alto, Alimentos específicos', '', NULL, 'sim', 'Aura Visual, Aura Sensitiva', 30.20, 1012, 58),
(34, 1, '2026-11-19 00:50:00', 4, 'Fonofobia', 'Estresse Alto', '', NULL, 'nao', '', NULL, NULL, NULL),
(35, 1, '2026-11-24 00:50:00', 10, 'Fonofobia, Náusea / Enjoo, Tontura, Fadiga, Alteração de apetite', 'Estresse Alto, Período Menstrual / TPM, Alimentos específicos', '', NULL, 'sim', 'Aura Sensitiva', NULL, NULL, NULL),
(37, 1, '2026-11-30 13:41:00', 10, 'Fonofobia, Náusea / Enjoo, Dificuldade de concentração, Bocejos', 'Privação de sono, Jejum prolongado', 'Paracetamol', NULL, 'sim', 'Aura Visual', 20.90, 1016, 86),
(38, 1, '2026-12-02 22:45:00', 10, 'Fonofobia', '', '', NULL, 'sim', 'Aura Sensitiva', 30.80, 1003, 64),
(39, 2, '2026-12-02 21:00:00', 0, 'Tontura, Dificuldade de concentração, Bocejos, Rigidez no pescoço', 'Estresse Alto, Período Menstrual / TPM', '', NULL, 'sim', 'Aura Visual, Aura de Fala', 34.10, 1004, 46),
(40, 1, '2026-12-03 19:43:00', 7, '', '', '', NULL, 'sim', '', 26.70, 1006, 60),
(41, 1, '2026-12-04 17:40:00', 5, 'Tontura', 'Privação de sono, Período Menstrual / TPM', 'Dipirona', NULL, 'sim', 'Aura Sensitiva', 21.00, 1018, 53);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `criado_em`) VALUES
(1, 'Julia Boteon', 'julia23boteon@gmail.com', '$2y$10$DakK2kBFtC8MJe9hmYCj/OKImC3Mlu8pQ3nrC9avmanPz7.SauWCa', '2026-12-02 17:13:14'),
(2, 'Duda', 'eduardaswsbm@hotmail.com', '$2y$10$Ftjjfp06KRVcCaV1gBd0UuzePeSH7ea8QlAPTUwsQQc1DXClIRmU.', '2026-12-03 02:10:10');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `crises`
--
ALTER TABLE `crises`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_crises_usuario` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `crises`
--
ALTER TABLE `crises`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `crises`
--
ALTER TABLE `crises`
  ADD CONSTRAINT `fk_crises_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
