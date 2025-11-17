-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 17/11/2025 às 22:50
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `copybus`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresas`
--

CREATE TABLE `empresas` (
  `emp_codigo` int(11) NOT NULL,
  `emp_nome` varchar(200) DEFAULT NULL,
  `emp_cnpj` varchar(45) DEFAULT NULL,
  `emp_telefone` varchar(50) NOT NULL,
  `emp_endereco` varchar(500) NOT NULL,
  `emp_email` varchar(200) NOT NULL,
  `emp_logo` varchar(400) NOT NULL,
  `emp_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `emp_updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `empresas`
--

INSERT INTO `empresas` (`emp_codigo`, `emp_nome`, `emp_cnpj`, `emp_telefone`, `emp_endereco`, `emp_email`, `emp_logo`, `emp_created_at`, `emp_updated_at`) VALUES
(4, 'Andorinha', '09.328.439/0001-92', '(44) 99999-9999', 'Rua José Bonifácio, 33, casa - Centro, Piquerobi - SP - CEP: 19410-005', 'andorinha@andorinha.com.br', 'https://mvhiehhyevrrnkylgmuv.supabase.co/storage/v1/object/public/empresas/691a630630463-andorinha.png', '2025-11-16 10:53:47', '2025-11-17 03:58:31'),
(17, 'Viação Garcia', '40.598.903/0001-02', '(00) 00000-0000', 'Rua Carlos Gaidargi, 22, Prédio - Centro, Piquerobi - SP - CEP: 19410-003', 'viacaogarcia@viacaogarcia.com.br', 'https://mvhiehhyevrrnkylgmuv.supabase.co/storage/v1/object/public/empresas/691b920f418a1-vg.webp', '2025-11-18 01:22:23', '2025-11-18 01:22:23');

-- --------------------------------------------------------

--
-- Estrutura para tabela `frotas`
--

CREATE TABLE `frotas` (
  `fro_codigo` int(11) NOT NULL,
  `fro_nome` varchar(100) DEFAULT NULL,
  `fro_descricao` varchar(200) DEFAULT NULL,
  `fro_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `fro_updated_at` timestamp NULL DEFAULT NULL,
  `emp_codigo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `frotas`
--

INSERT INTO `frotas` (`fro_codigo`, `fro_nome`, `fro_descricao`, `fro_created_at`, `fro_updated_at`, `emp_codigo`) VALUES
(3, 'Convencional', 'Veículos de viagem com suporte para 44 passageiros', '2025-11-17 04:04:26', '2025-11-17 21:42:31', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `gestores`
--

CREATE TABLE `gestores` (
  `ges_codigo` int(11) NOT NULL,
  `ges_nome` varchar(200) DEFAULT NULL,
  `ges_email` varchar(200) DEFAULT NULL,
  `ges_senha` varchar(200) DEFAULT NULL,
  `ges_status` varchar(45) DEFAULT 'ativo',
  `ges_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ges_updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `gestores`
--

INSERT INTO `gestores` (`ges_codigo`, `ges_nome`, `ges_email`, `ges_senha`, `ges_status`, `ges_created_at`, `ges_updated_at`) VALUES
(1, 'Luís Felipe Giacomelli Rodrigues', 'lfgiacomellirodrigues@gmail.com', '$2y$10$GfTyfwGwmV9HAx0i.ebHYeDVglCQajY9W3VadTFqbZvHqn7hxI.zS', 'ativo', '2025-11-15 18:04:21', '2025-11-17 21:34:06');

-- --------------------------------------------------------

--
-- Estrutura para tabela `motoristas`
--

CREATE TABLE `motoristas` (
  `mot_codigo` int(11) NOT NULL,
  `mot_nome` varchar(100) DEFAULT NULL,
  `mot_cpf` varchar(200) DEFAULT NULL,
  `mot_email` varchar(200) DEFAULT NULL,
  `mot_status` varchar(45) DEFAULT NULL,
  `mot_cnh` varchar(50) NOT NULL,
  `mot_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `mot_updated_at` timestamp NULL DEFAULT NULL,
  `emp_codigo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `motoristas`
--

INSERT INTO `motoristas` (`mot_codigo`, `mot_nome`, `mot_cpf`, `mot_email`, `mot_status`, `mot_cnh`, `mot_created_at`, `mot_updated_at`, `emp_codigo`) VALUES
(8, 'Lucio Mendes', '000.000.000-00', 'lucio.mendes@andorinha.com', 'ferias', '11111111111', '2025-11-17 23:40:50', '2025-11-17 23:56:40', 4),
(9, 'Carlos Almeida', '111.111.111-11', 'carlos.almeida@andorinha.com', 'ativo', '11111111111', '2025-11-17 23:47:57', '2025-11-17 23:47:57', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `usu_codigo` int(11) NOT NULL,
  `usu_nome` varchar(200) DEFAULT NULL,
  `usu_email` varchar(100) DEFAULT NULL,
  `usu_senha` varchar(150) DEFAULT NULL,
  `usu_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `usu_updated_at` timestamp NULL DEFAULT NULL,
  `emp_codigo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`usu_codigo`, `usu_nome`, `usu_email`, `usu_senha`, `usu_created_at`, `usu_updated_at`, `emp_codigo`) VALUES
(8, 'Luís Felipe Giacomelli Rodrigues', 'lfgiacomellirodrigues@gmail.com', '$2y$10$GfTyfwGwmV9HAx0i.ebHYeDVglCQajY9W3VadTFqbZvHqn7hxI.zS', '2025-11-16 23:14:00', '2025-11-18 00:11:08', 4),
(9, 'Pedro Alcantara', 'pedro.alcantara@andorinha.com', '$2y$10$GfTyfwGwmV9HAx0i.ebHYeDVglCQajY9W3VadTFqbZvHqn7hxI.zS', '2025-11-18 00:05:46', '2025-11-18 00:05:46', 4);

-- --------------------------------------------------------

--
-- Estrutura para tabela `veiculos`
--

CREATE TABLE `veiculos` (
  `vei_codigo` int(11) NOT NULL,
  `vei_modelo` varchar(200) DEFAULT NULL,
  `vei_placa` varchar(45) DEFAULT NULL,
  `vei_ano` int(11) DEFAULT NULL,
  `vei_status` varchar(45) DEFAULT NULL,
  `vei_odometro` int(11) DEFAULT NULL,
  `vei_prefixo` int(10) NOT NULL,
  `vei_imagem` varchar(1000) NOT NULL,
  `vei_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `vei_updated_at` timestamp NULL DEFAULT NULL,
  `emp_codigo` int(11) DEFAULT NULL,
  `fro_codigo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `veiculos`
--

INSERT INTO `veiculos` (`vei_codigo`, `vei_modelo`, `vei_placa`, `vei_ano`, `vei_status`, `vei_odometro`, `vei_prefixo`, `vei_imagem`, `vei_created_at`, `vei_updated_at`, `emp_codigo`, `fro_codigo`) VALUES
(3, 'circular', 'asd1233', 2020, 'ativo', 31000, 1331, 'https://mvhiehhyevrrnkylgmuv.supabase.co/storage/v1/object/public/veiculo/691b6daf0fc7c-691a4f0491cd6-copybus.png', '2025-11-17 22:00:51', '2025-11-18 01:11:38', 4, 3);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`emp_codigo`);

--
-- Índices de tabela `frotas`
--
ALTER TABLE `frotas`
  ADD PRIMARY KEY (`fro_codigo`),
  ADD KEY `fk_frotas_empresas` (`emp_codigo`);

--
-- Índices de tabela `gestores`
--
ALTER TABLE `gestores`
  ADD PRIMARY KEY (`ges_codigo`);

--
-- Índices de tabela `motoristas`
--
ALTER TABLE `motoristas`
  ADD PRIMARY KEY (`mot_codigo`),
  ADD KEY `fk_motoristas_empresas` (`emp_codigo`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usu_codigo`),
  ADD KEY `fk_usuarios_empresas` (`emp_codigo`);

--
-- Índices de tabela `veiculos`
--
ALTER TABLE `veiculos`
  ADD PRIMARY KEY (`vei_codigo`),
  ADD KEY `fk_veiculos_empresas` (`emp_codigo`),
  ADD KEY `fk_veiculos_frotas` (`fro_codigo`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `empresas`
--
ALTER TABLE `empresas`
  MODIFY `emp_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de tabela `frotas`
--
ALTER TABLE `frotas`
  MODIFY `fro_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `gestores`
--
ALTER TABLE `gestores`
  MODIFY `ges_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `motoristas`
--
ALTER TABLE `motoristas`
  MODIFY `mot_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `usu_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `veiculos`
--
ALTER TABLE `veiculos`
  MODIFY `vei_codigo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `frotas`
--
ALTER TABLE `frotas`
  ADD CONSTRAINT `fk_frotas_empresas` FOREIGN KEY (`emp_codigo`) REFERENCES `empresas` (`emp_codigo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `motoristas`
--
ALTER TABLE `motoristas`
  ADD CONSTRAINT `fk_motoristas_empresas` FOREIGN KEY (`emp_codigo`) REFERENCES `empresas` (`emp_codigo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_empresas` FOREIGN KEY (`emp_codigo`) REFERENCES `empresas` (`emp_codigo`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Restrições para tabelas `veiculos`
--
ALTER TABLE `veiculos`
  ADD CONSTRAINT `fk_veiculos_empresas` FOREIGN KEY (`emp_codigo`) REFERENCES `empresas` (`emp_codigo`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_veiculos_frotas` FOREIGN KEY (`fro_codigo`) REFERENCES `frotas` (`fro_codigo`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
