-- --------------------------------------------------------
-- Servidor:                     127.0.0.1
-- Versão do servidor:           8.0.30 - MySQL Community Server - GPL
-- OS do Servidor:               Win64
-- HeidiSQL Versão:              12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Copiando estrutura do banco de dados para login
CREATE DATABASE IF NOT EXISTS `login` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `login`;

-- Copiando estrutura para tabela login.tarefas
CREATE TABLE IF NOT EXISTS `tarefas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text,
  `status` enum('pendente','em_andamento','concluida') NOT NULL DEFAULT 'pendente',
  `prazo` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `tarefas_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Copiando dados para a tabela login.tarefas: ~20 rows (aproximadamente)
INSERT INTO `tarefas` (`id`, `user_id`, `titulo`, `descricao`, `status`, `prazo`, `created_at`, `updated_at`) VALUES
	(1, 4, 'achar mulher pro gleds', '', 'pendente', NULL, '2025-09-30 19:17:19', '2025-09-30 19:17:19'),
	(2, 4, 'aaaaa', 'saaaaaaaaaaaaaaa', 'pendente', '2025-09-11', '2025-09-30 19:18:18', '2025-09-30 19:18:18'),
	(3, 1, 'terminar atividade 9', 'tenho que acabar ate hoje a noite.', 'em_andamento', '2026-01-01', '2025-09-30 19:35:59', '2025-09-30 19:39:15'),
	(4, 5, 'teste1', 'apenas teste', 'pendente', '2025-10-29', '2025-10-02 00:35:18', '2025-10-02 00:35:18'),
	(5, 5, 'teste2', 'sara vai comer andaaa', 'pendente', NULL, '2025-10-02 00:54:00', '2025-10-02 00:54:21'),
	(6, 5, 'teste2', 'aaaaa', 'pendente', '2025-11-26', '2025-10-02 00:54:05', '2025-10-02 02:19:41'),
	(7, 7, 'teste1', 'teste', 'concluida', '2025-10-30', '2025-10-02 00:56:41', '2025-10-02 01:04:23'),
	(8, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 01:13:26', '2025-10-02 01:13:26'),
	(9, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 01:15:17', '2025-10-02 01:15:17'),
	(10, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 01:15:18', '2025-10-02 01:15:18'),
	(11, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 01:15:19', '2025-10-02 01:15:19'),
	(12, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 01:15:19', '2025-10-02 01:15:19'),
	(13, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 02:08:36', '2025-10-02 02:08:36'),
	(14, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 02:08:40', '2025-10-02 02:08:40'),
	(15, 7, 'teste1', 'mdfbmsdk', 'pendente', '2025-10-30', '2025-10-02 02:08:42', '2025-10-02 02:08:42'),
	(16, 7, 'teste1', 'qwdas', 'pendente', '2025-10-30', '2025-10-02 02:09:20', '2025-10-02 02:09:20'),
	(17, 7, 'teste1', 'qwdas', 'pendente', '2025-10-30', '2025-10-02 02:10:30', '2025-10-02 02:10:30'),
	(18, 7, 'teste1', 'wegwerg', 'pendente', '2025-10-30', '2025-10-02 02:10:36', '2025-10-02 02:10:36'),
	(19, 7, 'teste3', 'shgbxdf', 'pendente', '2025-10-30', '2025-10-02 02:11:42', '2025-10-02 02:11:42'),
	(20, 7, 'teste6', 'yuikvhrfg', 'pendente', '2025-10-30', '2025-10-02 02:14:24', '2025-10-02 02:14:31');

-- Copiando estrutura para tabela login.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `senha_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Copiando dados para a tabela login.usuarios: ~7 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha_hash`, `created_at`) VALUES
	(1, 'jonatan', 'jonatan@gmail.com', '$2y$10$8C9WrB1NtsjYhVSAkxaRi.c5IehaY5AR6Rvyk897LUyd7tZoEDDAe', '2025-09-30 19:05:23'),
	(2, 'gleds', 'gleds@gmail.com', '$2y$10$pDPP8p7B.Ibha81qLvrAOOuG9D/itpYmj5guGiiY3izX/iUSUIkMu', '2025-09-30 19:09:38'),
	(3, 'Ronaldo', 'gordon@gmail.com', '$2y$10$zux6Ohytcfim7xekcN38u.B/9EnpIyMRdIaojP1.7PprXeuqkm/Su', '2025-09-30 19:11:52'),
	(4, 'oliver', 'oliver@gmail.com', '$2y$10$L2kE3.zVWdIu5q3Te34mCO.MFVIKgOHgBY7fCrBwWwcf.D3LUZUey', '2025-09-30 19:16:41'),
	(5, 'Victor Ribeiro', 'vribeiropereira079@gmail.com', '$2y$10$n6X4zY3cKTFhUtCHCMxZWewimMjk9eV51tmmhL7NLzFgfHxdogT.W', '2025-10-02 00:34:34'),
	(6, 'victor pereira', '0001152756@senaimgaluno.com.br', '$2y$10$Q9Qcl1ZZcmKJXejpg6d/mO6vvivCmFHdTORs7SRgLp1FBpDKe6dvO', '2025-10-02 00:53:22'),
	(7, 'Jonatan', 'rcv088156@gmail.com', '$2y$10$3.AzLBjzHfed3IZoSvCmq.qP6P27Cwsjd2Uk4UYhaODXHIXq3LdbO', '2025-10-02 00:56:24');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
