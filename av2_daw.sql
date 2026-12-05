-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 05/12/2026 às 19:09
-- Versão do servidor: 10.11.19-MariaDB
-- Versão do PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `av2_daw`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `agendamentos`
--

CREATE TABLE `agendamentos` (
  `id_agendamentos` int(11) NOT NULL,
  `dt_inicio` date NOT NULL,
  `dt_fim` date NOT NULL,
  `id_cama` int(11) NOT NULL,
  `id_quarto` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `agendamentos`
--

INSERT INTO `agendamentos` (`id_agendamentos`, `dt_inicio`, `dt_fim`, `id_cama`, `id_quarto`, `id_cliente`) VALUES
(10, '2026-12-08', '2026-12-09', 6, 3, 2),
(11, '2026-12-09', '2026-12-11', 4, 4, 2),
(12, '2026-12-05', '2026-12-07', 1, 2, 1),
(13, '2026-12-05', '2026-12-07', 2, 2, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `camas`
--

CREATE TABLE `camas` (
  `id_cama` int(11) NOT NULL,
  `id_quarto` int(11) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `posicao` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `descricao` varchar(400) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `camas`
--

INSERT INTO `camas` (`id_cama`, `id_quarto`, `tipo`, `posicao`, `status`, `descricao`) VALUES
(1, 2, 'Beliche', 'Superior', 'Disponivel', 'beliche perto do banheiro'),
(2, 2, 'Beliche', 'Inferior', 'Disponivel', 'beliche perto do banheiro'),
(3, 2, 'Beliche', 'Inferior', 'Disponivel', 'beliche inferior, perto da janela'),
(4, 4, 'Comum', 'Nao se aplica', 'Disponivel', 'cama comum'),
(5, 2, 'Beliche', 'Superior', 'Disponivel', ''),
(6, 3, 'Comum', 'Nao se aplica', 'Disponivel', ''),
(7, 1, 'Beliche', 'Superior', 'Disponivel', '');

-- --------------------------------------------------------

--
-- Estrutura para tabela `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `cpf` varchar(11) NOT NULL,
  `senha` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nome`, `email`, `cpf`, `senha`) VALUES
(1, 'Caio', 'caio@gmail.com', '12345678990', '1234'),
(2, 'Maria Clara', 'maria.clara@gmail.com', '12312312345', '1234'),
(3, 'jason', 'jay@gmail.com', '12312312356', '1234');

-- --------------------------------------------------------

--
-- Estrutura para tabela `pagamentos`
--

CREATE TABLE `pagamentos` (
  `id_pagamentos` int(11) NOT NULL,
  `id_agendamentos` int(11) NOT NULL,
  `valor` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pagamentos`
--

INSERT INTO `pagamentos` (`id_pagamentos`, `id_agendamentos`, `valor`) VALUES
(1, 10, 205),
(2, 11, 330),
(3, 12, 200),
(4, 13, 200);

-- --------------------------------------------------------

--
-- Estrutura para tabela `quartos`
--

CREATE TABLE `quartos` (
  `id_quarto` int(11) NOT NULL,
  `capacidade` int(11) NOT NULL,
  `banheiro` varchar(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `quartos`
--

INSERT INTO `quartos` (`id_quarto`, `capacidade`, `banheiro`) VALUES
(1, 12, 'Sim'),
(2, 12, 'Sim'),
(3, 4, 'Sim'),
(4, 8, 'Nao');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  ADD PRIMARY KEY (`id_agendamentos`),
  ADD KEY `id_cama` (`id_cama`),
  ADD KEY `id_quarto` (`id_quarto`);

--
-- Índices de tabela `camas`
--
ALTER TABLE `camas`
  ADD PRIMARY KEY (`id_cama`),
  ADD KEY `id_quarto` (`id_quarto`);

--
-- Índices de tabela `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`);

--
-- Índices de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  ADD PRIMARY KEY (`id_pagamentos`),
  ADD KEY `id_agendamentos` (`id_agendamentos`);

--
-- Índices de tabela `quartos`
--
ALTER TABLE `quartos`
  ADD PRIMARY KEY (`id_quarto`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `agendamentos`
--
ALTER TABLE `agendamentos`
  MODIFY `id_agendamentos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de tabela `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `pagamentos`
--
ALTER TABLE `pagamentos`
  MODIFY `id_pagamentos` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
