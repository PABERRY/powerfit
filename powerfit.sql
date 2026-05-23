-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 23/05/2026 às 02:35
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
-- Banco de dados: `powerfit`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `alunos`
--

CREATE TABLE `alunos` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(150) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `data_nascimento` date NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `data_matricula` date DEFAULT curdate(),
  `id_plano` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `alunos`
--

INSERT INTO `alunos` (`id`, `nome_completo`, `cpf`, `data_nascimento`, `telefone`, `email`, `data_matricula`, `id_plano`) VALUES
(1, 'João Silva', '123.456.789-00', '2000-05-10', '(11)96666-6666', 'joao@gmail.com', '2026-05-20', 1),
(2, 'Maria Oliveira', '987.654.321-00', '1998-08-15', '(11)98888-8888', 'maria@gmail.com', '2026-05-18', 2),
(6, 'pablo lucas', '011.695.772-70', '2122-11-12', '12988250746', 'pablo@gmail.com', '2026-05-22', 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `planos`
--

CREATE TABLE `planos` (
  `id` int(11) NOT NULL,
  `nome_plano` varchar(100) NOT NULL,
  `valor_mensal` decimal(10,2) NOT NULL,
  `duracao_meses` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `planos`
--

INSERT INTO `planos` (`id`, `nome_plano`, `valor_mensal`, `duracao_meses`) VALUES
(1, 'Mensal', 89.90, 1),
(2, 'Trimestral', 239.90, 3),
(3, 'Semestral', 449.90, 6),
(4, 'Anual', 799.90, 12);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp(),
  `tipo` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome_completo`, `email`, `senha`, `data_cadastro`, `tipo`) VALUES
(1, 'Administrador', 'admin@powerfit.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', '2026-05-22 11:26:35', 1),
(2, 'Carlos Henrique', 'carlos@powerfit.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', '2026-05-22 11:26:35', 1),
(4, 'xirgola xirgola', 'gord@louco.com', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', '2026-05-22 20:32:47', 1);

-- --------------------------------------------------------

--
-- Estrutura stand-in para view `vw_alunos_planos`
-- (Veja abaixo para a visão atual)
--
CREATE TABLE `vw_alunos_planos` (
`id` int(11)
,`nome_completo` varchar(150)
,`cpf` varchar(14)
,`telefone` varchar(20)
,`email` varchar(150)
,`data_matricula` date
,`nome_plano` varchar(100)
,`valor_mensal` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Estrutura para view `vw_alunos_planos`
--
DROP TABLE IF EXISTS `vw_alunos_planos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_alunos_planos`  AS SELECT `alunos`.`id` AS `id`, `alunos`.`nome_completo` AS `nome_completo`, `alunos`.`cpf` AS `cpf`, `alunos`.`telefone` AS `telefone`, `alunos`.`email` AS `email`, `alunos`.`data_matricula` AS `data_matricula`, `planos`.`nome_plano` AS `nome_plano`, `planos`.`valor_mensal` AS `valor_mensal` FROM (`alunos` join `planos` on(`alunos`.`id_plano` = `planos`.`id`)) ;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `alunos`
--
ALTER TABLE `alunos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cpf` (`cpf`),
  ADD KEY `fk_aluno_plano` (`id_plano`);

--
-- Índices de tabela `planos`
--
ALTER TABLE `planos`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT de tabela `alunos`
--
ALTER TABLE `alunos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `planos`
--
ALTER TABLE `planos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `alunos`
--
ALTER TABLE `alunos`
  ADD CONSTRAINT `fk_aluno_plano` FOREIGN KEY (`id_plano`) REFERENCES `planos` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
