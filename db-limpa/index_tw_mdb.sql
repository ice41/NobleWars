-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: db
-- Tempo de geração: 31-Dez-2026 às 19:32
-- Versão do servidor: 10.11.16-MariaDB-ubu2204
-- versão do PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `index_tw`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `admin_memo`
--

CREATE TABLE `admin_memo` (
  `id` int(11) NOT NULL,
  `date` varchar(500) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `creator` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `name` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `text` mediumtext CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ajax_check_rate`
--

CREATE TABLE `ajax_check_rate` (
  `bucket` varchar(16) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `hits` int(11) NOT NULL DEFAULT 0,
  `window_start` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info','warning','error','success') DEFAULT 'info',
  `active` tinyint(1) DEFAULT 1,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `bookmarks`
--

CREATE TABLE `bookmarks` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_village` int(11) NOT NULL,
  `text` varchar(255) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `codigos`
--

CREATE TABLE `codigos` (
  `id` int(11) NOT NULL,
  `code` varchar(12) NOT NULL,
  `used` set('N','Y') NOT NULL DEFAULT 'N',
  `used_by` int(11) NOT NULL DEFAULT 0,
  `used_at` int(11) NOT NULL DEFAULT 0,
  `type` set('1','2','3') NOT NULL DEFAULT '1',
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `conecoes`
--

CREATE TABLE `conecoes` (
  `id` int(11) NOT NULL,
  `client_ip` varchar(50) NOT NULL,
  `client_id` int(11) NOT NULL,
  `last_seen` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `conta`
--

CREATE TABLE `conta` (
  `id` int(11) NOT NULL,
  `password` varchar(150) NOT NULL,
  `name` varchar(50) NOT NULL,
  `game_servers` varchar(500) NOT NULL,
  `premium_p` int(11) NOT NULL DEFAULT 500,
  `email` varchar(100) NOT NULL,
  `language` varchar(10) DEFAULT 'pt_PT',
  `code` text NOT NULL,
  `activated` set('1','0') NOT NULL DEFAULT '0',
  `note` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `date_reg` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `ip_reg` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `admin` int(11) NOT NULL DEFAULT 0,
  `session` varchar(5000) NOT NULL,
  `banned` enum('1','0') NOT NULL DEFAULT '0',
  `theme` varchar(20) NOT NULL DEFAULT 'newgen',
  `password_changed` int(11) DEFAULT NULL,
  `last_seen` int(11) NOT NULL DEFAULT 0,
  `email_optout` tinyint(1) NOT NULL DEFAULT 0,
  `inactive_mail_sent` int(11) NOT NULL DEFAULT 0,
  `avatar` int(11) DEFAULT NULL,
  `panel_title` varchar(32) DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;


-- --------------------------------------------------------

--
-- Estrutura da tabela `descobertas`
--

CREATE TABLE `descobertas` (
  `id` int(11) NOT NULL,
  `village` int(11) NOT NULL,
  `type` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Estrutura da tabela `email_optout_emails`
--

CREATE TABLE `email_optout_emails` (
  `email` varchar(255) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `hall_of_fame`
--

CREATE TABLE `hall_of_fame` (
  `id` int(11) NOT NULL,
  `world_name` varchar(50) NOT NULL,
  `world_db` varchar(50) NOT NULL,
  `type` enum('player','tribe') NOT NULL,
  `rank` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `tag` varchar(50) DEFAULT NULL,
  `points` bigint(20) NOT NULL DEFAULT 0,
  `villages` int(11) NOT NULL DEFAULT 0,
  `member_list` text DEFAULT NULL,
  `members` int(11) DEFAULT NULL COMMENT 'Only for tribes',
  `closed_at` datetime NOT NULL,
  `closed_by` varchar(255) DEFAULT NULL COMMENT 'Admin who closed the world',
  `achievements` text DEFAULT NULL,
  `daily_awards` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `login_attempts`
--

CREATE TABLE `login_attempts` (
  `ip` varchar(45) NOT NULL,
  `attempts` int(11) NOT NULL DEFAULT 0,
  `last_attempt` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- Estrutura da tabela `mapa`
--

CREATE TABLE `mapa` (
  `id` int(11) NOT NULL,
  `dimensions` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `data` varchar(50) NOT NULL,
  `text` varchar(1500) NOT NULL,
  `type` enum('1','0') NOT NULL,
  `name` varchar(15) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires` int(11) NOT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `paypal_orders`
--

CREATE TABLE `paypal_orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `paypal_order_id` varchar(50) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `package_index` tinyint(3) UNSIGNED NOT NULL,
  `points` int(10) UNSIGNED NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'EUR',
  `status` enum('CREATED','COMPLETED','FAILED') NOT NULL DEFAULT 'CREATED',
  `created_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `player_awards_history`
--

CREATE TABLE `player_awards_history` (
  `id` int(11) NOT NULL,
  `account_id` int(11) NOT NULL,
  `world_db` varchar(50) NOT NULL,
  `world_name` varchar(50) NOT NULL,
  `player_name` varchar(255) NOT NULL,
  `awards_regular` text NOT NULL,
  `awards_daily` text NOT NULL,
  `final_points` bigint(20) DEFAULT 0,
  `final_rank` int(11) DEFAULT 0,
  `world_status` enum('active','closed') DEFAULT 'active',
  `saved_at` datetime NOT NULL,
  `closed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_log`
--

CREATE TABLE `premium_log` (
  `id` int(11) NOT NULL,
  `player` int(11) NOT NULL,
  `text` varchar(5000) NOT NULL,
  `world` varchar(11) NOT NULL,
  `data` int(11) NOT NULL,
  `saldo` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `rules`
--

CREATE TABLE `rules` (
  `id` int(11) NOT NULL,
  `section` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `order_num` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `support`
--

CREATE TABLE `support` (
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
  `legacy_id` int(11) NOT NULL DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `support_post`
--

CREATE TABLE `support_post` (
  `id` int(11) NOT NULL,
  `uid` int(11) NOT NULL,
  `date` varchar(120) NOT NULL DEFAULT '',
  `username` varchar(100) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `id_ticket` int(11) NOT NULL,
  `world` varchar(64) NOT NULL DEFAULT ''
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `team`
--

CREATE TABLE `team` (
  `id` int(11) NOT NULL,
  `player` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_votes`
--

CREATE TABLE `world_votes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `question_key` varchar(64) NOT NULL,
  `option_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_vote_meta`
--

CREATE TABLE `world_vote_meta` (
  `k` varchar(64) NOT NULL,
  `v` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_vote_options`
--

CREATE TABLE `world_vote_options` (
  `id` int(11) NOT NULL,
  `question_key` varchar(64) NOT NULL,
  `question_label` varchar(160) NOT NULL,
  `question_desc` varchar(255) DEFAULT NULL,
  `question_order` int(11) NOT NULL DEFAULT 0,
  `option_key` varchar(64) NOT NULL,
  `option_label` varchar(160) NOT NULL,
  `config_key` varchar(64) DEFAULT NULL,
  `config_value` varchar(255) DEFAULT NULL,
  `option_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Extraindo dados da tabela `world_vote_options`
--

INSERT INTO `world_vote_options` (`id`, `question_key`, `question_label`, `question_desc`, `question_order`, `option_key`, `option_label`, `config_key`, `config_value`, `option_order`) VALUES
(42, 'speed', 'Velocidade do mundo', NULL, 0, 'x1', 'x1', 'speed', '1', 0),
(43, 'speed', 'Velocidade do mundo', NULL, 0, 'x5', 'x5', 'speed', '5', 1),
(44, 'speed', 'Velocidade do mundo', NULL, 0, 'x10', 'x10', 'speed', '10', 2),
(45, 'speed', 'Velocidade do mundo', NULL, 0, 'x100', 'x100', 'speed', '100', 3),
(46, 'speed', 'Velocidade do mundo', NULL, 0, 'x500', 'x500', 'speed', '500', 4),
(47, 'speed', 'Velocidade do mundo', NULL, 0, 'x1000', 'x1000', 'speed', '1000', 5),
(48, 'speed', 'Velocidade do mundo', NULL, 0, 'x5000', 'x5000', 'speed', '5000', 6),
(49, 'speed', 'Velocidade do mundo', NULL, 0, 'x10000', 'x10000', 'speed', '10000', 7),
(50, 'speed', 'Velocidade do mundo', NULL, 0, 'x50000', 'x50000', 'speed', '50000', 8),
(51, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x1', 'x1', 'movement_speed', '1', 0),
(52, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x5', 'x5', 'movement_speed', '5', 1),
(53, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x10', 'x10', 'movement_speed', '10', 2),
(54, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x100', 'x100', 'movement_speed', '100', 3),
(55, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x500', 'x500', 'movement_speed', '500', 4),
(56, 'movement_speed', 'Velocidade das tropas', NULL, 1, 'x1000', 'x1000', 'movement_speed', '1000', 5),
(57, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '24000', '24.000', 'arr_farm', '24000', 0),
(58, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '50000', '50.000', 'arr_farm', '50000', 1),
(59, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '100000', '100.000', 'arr_farm', '100000', 2),
(60, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '150000', '150.000', 'arr_farm', '150000', 3),
(61, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '200000', '200.000', 'arr_farm', '200000', 4),
(62, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '300000', '300.000', 'arr_farm', '300000', 5),
(63, 'farm', 'Fazenda (capacidade máxima)', NULL, 2, '500000', '500.000', 'arr_farm', '500000', 6),
(64, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '400000', '400.000', 'arr_maxstorage', '400000', 0),
(65, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '1000000', '1.000.000', 'arr_maxstorage', '1000000', 1),
(66, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '5000000', '5.000.000', 'arr_maxstorage', '5000000', 2),
(67, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '10000000', '10.000.000', 'arr_maxstorage', '10000000', 3),
(68, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '25000000', '25.000.000', 'arr_maxstorage', '25000000', 4),
(69, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '50000000', '50.000.000', 'arr_maxstorage', '50000000', 5),
(70, 'storage', 'Armazém (capacidade máxima)', NULL, 3, '100000000', '100.000.000', 'arr_maxstorage', '100000000', 6),
(71, 'night_bonus', 'Bónus noturno', NULL, 4, 'yes', 'Sim', 'night_bonus', '1', 0),
(72, 'night_bonus', 'Bónus noturno', NULL, 4, 'no', 'Não', 'night_bonus', '0', 1),
(73, 'morale', 'Moral', NULL, 5, 'active', 'Ativo', 'morale_active', '1', 0),
(74, 'morale', 'Moral', NULL, 5, 'inactive', 'Inativo', 'morale_active', '0', 1),
(75, 'starting_village', 'Aldeia inicial', NULL, 6, 'small', 'Pequena', 'villages_on_start', '1', 0),
(76, 'starting_village', 'Aldeia inicial', NULL, 6, 'medium', 'Média', 'villages_on_start', '2', 1),
(77, 'starting_village', 'Aldeia inicial', NULL, 6, 'large', 'Grande', 'villages_on_start', '3', 2),
(78, 'starting_village', 'Aldeia inicial', NULL, 6, 'maximum', 'Máxima', 'villages_on_start', '4', 3),
(79, 'archers', 'Arqueiros / arqueiros a cavalo', NULL, 7, 'active', 'Ativo', 'archer', '1', 0),
(80, 'archers', 'Arqueiros / arqueiros a cavalo', NULL, 7, 'inactive', 'Inativo', 'archer', '0', 1),
(81, 'tribe_creation', 'Criação de tribos', NULL, 8, 'active', 'Ativo', 'create_ally', '1', 0),
(82, 'tribe_creation', 'Criação de tribos', NULL, 8, 'inactive', 'Inativo', 'create_ally', '0', 1);

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `admin_memo`
--
ALTER TABLE `admin_memo`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `ajax_check_rate`
--
ALTER TABLE `ajax_check_rate`
  ADD PRIMARY KEY (`bucket`,`ip`);

--
-- Índices para tabela `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_active` (`active`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Índices para tabela `bookmarks`
--
ALTER TABLE `bookmarks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_user` (`id_user`);

--
-- Índices para tabela `codigos`
--
ALTER TABLE `codigos`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `conecoes`
--
ALTER TABLE `conecoes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conecoes_ip` (`client_ip`);

--
-- Índices para tabela `conta`
--
ALTER TABLE `conta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_conta_name` (`name`),
  ADD KEY `idx_conta_email` (`email`);

--
-- Índices para tabela `descobertas`
--
ALTER TABLE `descobertas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `village` (`village`);

--
-- Índices para tabela `email_optout_emails`
--
ALTER TABLE `email_optout_emails`
  ADD PRIMARY KEY (`email`);

--
-- Índices para tabela `hall_of_fame`
--
ALTER TABLE `hall_of_fame`
  ADD PRIMARY KEY (`id`),
  ADD KEY `world_db` (`world_db`),
  ADD KEY `type_rank` (`type`,`rank`);

--
-- Índices para tabela `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`ip`);

--
-- Índices para tabela `mapa`
--
ALTER TABLE `mapa`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD KEY `token` (`token`),
  ADD KEY `expires` (`expires`);

--
-- Índices para tabela `paypal_orders`
--
ALTER TABLE `paypal_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `paypal_order_id` (`paypal_order_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Índices para tabela `player_awards_history`
--
ALTER TABLE `player_awards_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `account_id` (`account_id`),
  ADD KEY `world_db` (`world_db`),
  ADD KEY `world_status` (`world_status`),
  ADD KEY `account_world` (`account_id`,`world_db`),
  ADD KEY `idx_account_status` (`account_id`,`world_status`);

--
-- Índices para tabela `premium_log`
--
ALTER TABLE `premium_log`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `rules`
--
ALTER TABLE `rules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order` (`order_num`);

--
-- Índices para tabela `support`
--
ALTER TABLE `support`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_support_uid` (`uid`,`id`),
  ADD KEY `idx_support_world` (`world`,`legacy_id`);

--
-- Índices para tabela `support_post`
--
ALTER TABLE `support_post`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_support_post_ticket` (`id_ticket`);

--
-- Índices para tabela `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`);

--
-- Índices para tabela `world_votes`
--
ALTER TABLE `world_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wv_user_question` (`user_id`,`question_key`),
  ADD KEY `idx_wv_option` (`option_id`);

--
-- Índices para tabela `world_vote_meta`
--
ALTER TABLE `world_vote_meta`
  ADD PRIMARY KEY (`k`);

--
-- Índices para tabela `world_vote_options`
--
ALTER TABLE `world_vote_options`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_wvo_option` (`question_key`,`option_key`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `admin_memo`
--
ALTER TABLE `admin_memo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `bookmarks`
--
ALTER TABLE `bookmarks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `codigos`
--
ALTER TABLE `codigos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `conecoes`
--
ALTER TABLE `conecoes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `conta`
--
ALTER TABLE `conta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `descobertas`
--
ALTER TABLE `descobertas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `hall_of_fame`
--
ALTER TABLE `hall_of_fame`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `mapa`
--
ALTER TABLE `mapa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `paypal_orders`
--
ALTER TABLE `paypal_orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `player_awards_history`
--
ALTER TABLE `player_awards_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `premium_log`
--
ALTER TABLE `premium_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `rules`
--
ALTER TABLE `rules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `support`
--
ALTER TABLE `support`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `support_post`
--
ALTER TABLE `support_post`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `team`
--
ALTER TABLE `team`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `world_votes`
--
ALTER TABLE `world_votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;

--
-- AUTO_INCREMENT de tabela `world_vote_options`
--
ALTER TABLE `world_vote_options`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=0;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
