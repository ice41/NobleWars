-- ============================================================
-- NobleWars - atualizacao da base de dados do host (index_tw)
-- Gerado em 2027-01-01 a partir de db-limpa/*_mdb.sql (MariaDB 10.11)
-- Executar UMA VEZ na base de dados index_tw (fazer backup antes).
-- Usa IF EXISTS / IF NOT EXISTS (MariaDB): pode ser repetido sem erro
-- em colunas/indices/tabelas ja atualizados.
-- ============================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Tabela `admin_memo`: colunas
ALTER TABLE `admin_memo`
  CHANGE COLUMN IF EXISTS `tworca` `creator` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  CHANGE COLUMN IF EXISTS `nazwa` `name` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  CHANGE COLUMN IF EXISTS `tekst` `text` mediumtext CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL;

-- Nova tabela `ajax_check_rate`
CREATE TABLE IF NOT EXISTS `ajax_check_rate` (
  `bucket` varchar(16) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `hits` int(11) NOT NULL DEFAULT 0,
  `window_start` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`bucket`,`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `codigos`: colunas
ALTER TABLE `codigos`
  CHANGE COLUMN IF EXISTS `kod` `code` varchar(12) NOT NULL,
  CHANGE COLUMN IF EXISTS `wykorzystany` `used` set('N','Y') NOT NULL DEFAULT 'N',
  CHANGE COLUMN IF EXISTS `wykorzystal` `used_by` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `wykorzystano` `used_at` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `typ` `type` set('1','2','3') NOT NULL DEFAULT '1',
  CHANGE COLUMN IF EXISTS `po` `sort_order` int(11) NOT NULL DEFAULT 0;

-- Tabela `codigos`: renomear indices
ALTER TABLE `codigos`
  RENAME INDEX IF EXISTS `kod` TO `code`;

-- Tabela `conecoes`: colunas
ALTER TABLE `conecoes`
  ADD COLUMN IF NOT EXISTS `last_seen` int(11) DEFAULT NULL;

-- Tabela `conecoes`: indices em falta
ALTER TABLE `conecoes`
  ADD KEY IF NOT EXISTS `idx_conecoes_ip` (`client_ip`);

-- Tabela `conta`: colunas
ALTER TABLE `conta`
  CHANGE COLUMN IF EXISTS `haslo` `password` varchar(150) NOT NULL,
  CHANGE COLUMN IF EXISTS `nazwa` `name` varchar(50) NOT NULL,
  CHANGE COLUMN IF EXISTS `serwery_gry` `game_servers` varchar(500) NOT NULL,
  CHANGE COLUMN IF EXISTS `kod` `code` text NOT NULL,
  CHANGE COLUMN IF EXISTS `notka` `note` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  ADD COLUMN IF NOT EXISTS `password_changed` int(11) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `last_seen` int(11) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `email_optout` tinyint(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `inactive_mail_sent` int(11) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `avatar` int(11) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `panel_title` varchar(32) DEFAULT '';

-- Tabela `conta`: renomear indices
ALTER TABLE `conta`
  RENAME INDEX IF EXISTS `idx_conta_nazwa` TO `idx_conta_name`;

-- Tabela `conta`: indices em falta
ALTER TABLE `conta`
  ADD KEY IF NOT EXISTS `idx_conta_name` (`name`),
  ADD KEY IF NOT EXISTS `idx_conta_email` (`email`);

-- Nova tabela `descobertas`
CREATE TABLE IF NOT EXISTS `descobertas` (
  `id` int(11) NOT NULL,
  `village` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `village` (`village`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `email_optout_emails`
CREATE TABLE IF NOT EXISTS `email_optout_emails` (
  `email` varchar(255) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `login_attempts`
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `ip` varchar(45) NOT NULL,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `last_attempt` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `mapa`: colunas
ALTER TABLE `mapa`
  CHANGE COLUMN IF EXISTS `wym` `dimensions` text NOT NULL;

-- Tabela `news`: colunas
ALTER TABLE `news`
  CHANGE COLUMN IF EXISTS `typ` `type` enum('1','0') NOT NULL,
  CHANGE COLUMN IF EXISTS `nazwa` `name` varchar(15) NOT NULL;

-- Nova tabela `paypal_orders`
CREATE TABLE IF NOT EXISTS `paypal_orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `paypal_order_id` varchar(50) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `package_index` tinyint(3) UNSIGNED NOT NULL,
  `points` int(10) UNSIGNED NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `premium_log`: colunas
ALTER TABLE `premium_log`
  CHANGE COLUMN IF EXISTS `gracz` `player` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `tekst` `text` varchar(5000) NOT NULL,
  CHANGE COLUMN IF EXISTS `swiat` `world` varchar(11) NOT NULL;

-- Nova tabela `support`
CREATE TABLE IF NOT EXISTS `support` (
  `id` int(11) NOT NULL,
  `subject` text NOT NULL,
  `uid` int(11) NOT NULL,
  `date` varchar(120) NOT NULL DEFAULT '',
  `username` varchar(100) NOT NULL DEFAULT '',
  `new` int(11) NOT NULL DEFAULT 0,
  `block` int(11) NOT NULL DEFAULT 0,
  `message` text NOT NULL,
  `new_admin` int(11) NOT NULL DEFAULT 0,
  `status` enum('open','answered','closed') NOT NULL DEFAULT 'open',
  `admin_reply` text,
  `answered_at` datetime DEFAULT NULL,
  `reopen_requested` int(11) NOT NULL DEFAULT 0,
  `updated_at` varchar(120) DEFAULT NULL,
  `world` varchar(64) NOT NULL DEFAULT '',
  `legacy_id` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_support_uid` (`uid`,`id`),
  KEY `idx_support_world` (`world`,`legacy_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `support_post`
CREATE TABLE IF NOT EXISTS `support_post` (
  `id` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `date` varchar(120) NOT NULL DEFAULT '',
  `username` varchar(100) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `id_ticket` int(11) NOT NULL,
  `world` varchar(64) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `idx_support_post_ticket` (`id_ticket`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `team`: colunas
ALTER TABLE `team`
  CHANGE COLUMN IF EXISTS `gracz` `player` varchar(50) NOT NULL,
  CHANGE COLUMN IF EXISTS `opis` `description` varchar(500) NOT NULL;

-- Nova tabela `world_votes`
CREATE TABLE IF NOT EXISTS `world_votes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_key` varchar(64) NOT NULL,
  `option_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wv_user_question` (`user_id`,`question_key`),
  KEY `idx_wv_option` (`option_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `world_vote_meta`
CREATE TABLE IF NOT EXISTS `world_vote_meta` (
  `k` varchar(64) NOT NULL,
  `v` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `world_vote_options`
CREATE TABLE IF NOT EXISTS `world_vote_options` (
  `id` int(11) NOT NULL,
  `question_key` varchar(64) NOT NULL,
  `question_label` varchar(160) NOT NULL,
  `question_desc` varchar(255) DEFAULT NULL,
  `question_order` int(11) NOT NULL DEFAULT 0,
  `option_key` varchar(64) NOT NULL,
  `option_label` varchar(160) NOT NULL,
  `config_key` varchar(64) DEFAULT NULL,
  `config_value` varchar(255) DEFAULT NULL,
  `option_order` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_wvo_option` (`question_key`,`option_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `descobertas` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `paypal_orders` MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `support` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `support_post` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `world_votes` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `world_vote_options` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Fim da atualizacao (index_tw)
