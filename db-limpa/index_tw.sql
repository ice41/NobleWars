-- Base de dados: `index_tw`
-- Apenas estrutura (sem dados).

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin_memo`
--

CREATE TABLE `admin_memo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `date` varchar(500) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `tworca` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `nazwa` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `tekst` mediumtext CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `announcements`
--

CREATE TABLE `announcements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('info','warning','error','success') COLLATE utf8mb4_unicode_ci DEFAULT 'info',
  `active` tinyint(1) DEFAULT '1',
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_active` (`active`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_village` int NOT NULL,
  `text` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `codigos`
--

CREATE TABLE `codigos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kod` varchar(12) NOT NULL,
  `wykorzystany` set('N','Y') NOT NULL DEFAULT 'N',
  `wykorzystal` int NOT NULL DEFAULT '0',
  `wykorzystano` int NOT NULL DEFAULT '0',
  `typ` set('1','2','3') NOT NULL DEFAULT '1',
  `po` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `conecoes`
--

CREATE TABLE `conecoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `client_ip` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `client_id` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_conecoes_ip` (`client_ip`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `conta`
--

CREATE TABLE `conta` (
  `id` int NOT NULL AUTO_INCREMENT,
  `haslo` varchar(150) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `nazwa` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `serwery_gry` varchar(500) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `premium_p` int NOT NULL DEFAULT '0',
  `email` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `language` varchar(10) COLLATE latin1_general_ci DEFAULT 'pt_PT',
  `kod` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `activated` set('1','0') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `notka` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_reg` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `ip_reg` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `admin` int NOT NULL DEFAULT '1',
  `session` varchar(5000) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `banned` enum('1','0') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT '0',
  `theme` varchar(20) COLLATE latin1_general_ci NOT NULL DEFAULT 'modern',
  `haslo_changed` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_conta_nazwa` (`nazwa`),
  KEY `idx_conta_email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `descobertas`
--

CREATE TABLE `descobertas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `wioska` int NOT NULL,
  `typ` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `wioska` (`wioska`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `hall_of_fame`
--

CREATE TABLE `hall_of_fame` (
  `id` int NOT NULL AUTO_INCREMENT,
  `world_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_db` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('player','tribe') COLLATE utf8mb4_unicode_ci NOT NULL,
  `rank` int NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tag` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `points` bigint NOT NULL DEFAULT '0',
  `villages` int NOT NULL DEFAULT '0',
  `member_list` text COLLATE utf8mb4_unicode_ci,
  `members` int DEFAULT NULL COMMENT 'Only for tribes',
  `closed_at` datetime NOT NULL,
  `closed_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Admin who closed the world',
  `achievements` text COLLATE utf8mb4_unicode_ci,
  `daily_awards` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `world_db` (`world_db`),
  KEY `type_rank` (`type`,`rank`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `login_attempts`
--

CREATE TABLE `login_attempts` (
  `ip` varchar(45) NOT NULL,
  `attempts` int NOT NULL DEFAULT '0',
  `last_attempt` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mapa`
--

CREATE TABLE `mapa` (
  `id` int NOT NULL AUTO_INCREMENT,
  `wym` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `news`
--

CREATE TABLE `news` (
  `id` int NOT NULL AUTO_INCREMENT,
  `data` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `text` varchar(1500) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `typ` enum('1','0') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `nazwa` varchar(15) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires` int NOT NULL,
  `created_at` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `token` (`token`),
  KEY `expires` (`expires`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `paypal_orders`
--

CREATE TABLE `paypal_orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `paypal_order_id` varchar(50) NOT NULL,
  `user_id` int unsigned NOT NULL,
  `package_index` tinyint unsigned NOT NULL,
  `points` int unsigned NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'EUR',
  `status` enum('CREATED','COMPLETED','FAILED') NOT NULL DEFAULT 'CREATED',
  `created_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `paypal_order_id` (`paypal_order_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `player_awards_history`
--

CREATE TABLE `player_awards_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `account_id` int NOT NULL,
  `world_db` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `world_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `player_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `awards_regular` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `awards_daily` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `final_points` bigint DEFAULT '0',
  `final_rank` int DEFAULT '0',
  `world_status` enum('active','closed') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'active',
  `saved_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `account_id` (`account_id`),
  KEY `world_db` (`world_db`),
  KEY `world_status` (`world_status`),
  KEY `account_world` (`account_id`,`world_db`),
  KEY `idx_account_status` (`account_id`,`world_status`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_log`
--

CREATE TABLE `premium_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `gracz` int NOT NULL,
  `tekst` varchar(5000) NOT NULL,
  `swiat` varchar(11) NOT NULL,
  `data` int NOT NULL,
  `saldo` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `rules`
--

CREATE TABLE `rules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `section` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_num` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_order` (`order_num`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `team`
--

CREATE TABLE `team` (
  `id` int NOT NULL AUTO_INCREMENT,
  `gracz` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `opis` varchar(500) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=0 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_vote_meta`
--

CREATE TABLE `world_vote_meta` (
  `k` varchar(64) NOT NULL,
  `v` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_vote_options`
--

CREATE TABLE `world_vote_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question_key` varchar(64) NOT NULL,
  `question_label` varchar(160) NOT NULL,
  `question_desc` varchar(255) DEFAULT NULL,
  `question_order` int NOT NULL DEFAULT '0',
  `option_key` varchar(64) NOT NULL,
  `option_label` varchar(160) NOT NULL,
  `config_key` varchar(64) DEFAULT NULL,
  `config_value` varchar(255) DEFAULT NULL,
  `option_order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wvo_option` (`question_key`,`option_key`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_votes`
--

CREATE TABLE `world_votes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `question_key` varchar(64) NOT NULL,
  `option_id` int NOT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wv_user_question` (`user_id`,`question_key`),
  KEY `idx_wv_option` (`option_id`)
) ENGINE=InnoDB AUTO_INCREMENT=0 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
