-- phpMyAdmin SQL Dump (atualizado em 26-Dec-2026 09:35)
-- Base de dados: `lan_1`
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
-- Estrutura da tabela `account_manager_construction`
--

CREATE TABLE `account_manager_construction` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `village_id` int NOT NULL,
  `template_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `target_levels` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'JSON object with building target levels',
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `orders_completed` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_village` (`user_id`,`village_id`),
  KEY `user_id` (`user_id`),
  KEY `village_id` (`village_id`),
  KEY `active` (`active`)
) ENGINE=InnoDB AUTO_INCREMENT=50 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `active_effects`
--

CREATE TABLE `active_effects` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `village_id` int DEFAULT NULL,
  `effect_type` varchar(50) NOT NULL,
  `effect_value` varchar(100) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `item_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `village_id` (`village_id`),
  KEY `effect_type` (`effect_type`),
  KEY `expires_at` (`expires_at`)
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally`
--

CREATE TABLE `ally` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(200) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `short` varchar(100) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `points` int NOT NULL,
  `rank` int NOT NULL,
  `best_points` int NOT NULL,
  `members` int NOT NULL,
  `villages` int NOT NULL,
  `intern_text` longtext CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `intern_text_bb` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `description` longtext CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `internal_text` text COLLATE utf8mb3_unicode_ci,
  `description_bb` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `homepage` varchar(640) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `irc` varchar(640) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `image` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `rezerwacje_czas` int NOT NULL DEFAULT '3',
  `rezerwacje_max` int NOT NULL DEFAULT '5',
  `killed_units_att` bigint NOT NULL DEFAULT '0',
  `killed_units_def` bigint NOT NULL DEFAULT '0',
  `killed_units_altogether` bigint NOT NULL DEFAULT '0',
  `killed_units_att_rang` int NOT NULL DEFAULT '0',
  `killed_units_def_rang` int NOT NULL DEFAULT '0',
  `killed_units_altogether_rang` int NOT NULL DEFAULT '0',
  `add_ffid` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `rank` (`rank`),
  KEY `name` (`name`),
  KEY `short` (`short`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_contracts`
--

CREATE TABLE `ally_contracts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_ally` int NOT NULL,
  `to_ally` int NOT NULL,
  `type` varchar(20) NOT NULL,
  `text` text,
  `date` int NOT NULL,
  `end_date` int DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `from_ally` (`from_ally`),
  KEY `to_ally` (`to_ally`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_events`
--

CREATE TABLE `ally_events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ally` int NOT NULL,
  `time` varchar(200) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ally` (`ally`),
  KEY `time` (`time`)
) ENGINE=MyISAM AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_poll_options`
--

CREATE TABLE `ally_forum_poll_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `poll_id` int NOT NULL,
  `option_text` varchar(255) NOT NULL,
  `votes` int NOT NULL DEFAULT '0',
  `position` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `poll_id` (`poll_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_poll_votes`
--

CREATE TABLE `ally_forum_poll_votes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `poll_id` int NOT NULL,
  `option_id` int NOT NULL,
  `user_id` int NOT NULL,
  `voted_at` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `poll_user` (`poll_id`,`user_id`,`option_id`),
  KEY `poll_id` (`poll_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_polls`
--

CREATE TABLE `ally_forum_polls` (
  `id` int NOT NULL AUTO_INCREMENT,
  `thread_id` int NOT NULL,
  `question` varchar(255) NOT NULL,
  `multiple_choice` tinyint(1) NOT NULL DEFAULT '0',
  `max_choices` int NOT NULL DEFAULT '1',
  `end_time` int DEFAULT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `thread_id` (`thread_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_posts`
--

CREATE TABLE `ally_forum_posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `thread_id` int NOT NULL,
  `user_id` int NOT NULL,
  `content` text NOT NULL,
  `created_at` int NOT NULL,
  `updated_at` int DEFAULT NULL,
  `edited_by` int DEFAULT NULL,
  `edited_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `thread_id` (`thread_id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_read`
--

CREATE TABLE `ally_forum_read` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `thread_id` int NOT NULL,
  `last_read_post_id` int NOT NULL,
  `last_read_time` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_thread` (`user_id`,`thread_id`),
  KEY `user_id` (`user_id`),
  KEY `thread_id` (`thread_id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_sections`
--

CREATE TABLE `ally_forum_sections` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ally_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text,
  `position` int NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ally_id` (`ally_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_forum_threads`
--

CREATE TABLE `ally_forum_threads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `section_id` int NOT NULL,
  `ally_id` int NOT NULL,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_sticky` tinyint(1) NOT NULL DEFAULT '0',
  `is_locked` tinyint(1) NOT NULL DEFAULT '0',
  `is_poll` tinyint(1) NOT NULL DEFAULT '0',
  `views` int NOT NULL DEFAULT '0',
  `replies` int NOT NULL DEFAULT '0',
  `created_at` int NOT NULL,
  `updated_at` int NOT NULL,
  `last_post_id` int DEFAULT NULL,
  `last_post_user_id` int DEFAULT NULL,
  `last_post_time` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `section_id` (`section_id`),
  KEY `ally_id` (`ally_id`),
  KEY `user_id` (`user_id`),
  KEY `is_sticky` (`is_sticky`),
  KEY `updated_at` (`updated_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_invites`
--

CREATE TABLE `ally_invites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_ally` int NOT NULL,
  `to_userid` int NOT NULL,
  `to_username` varchar(200) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `time` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_reservations`
--

CREATE TABLE `ally_reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ally_id` int NOT NULL,
  `user_id` int NOT NULL,
  `village_id` int NOT NULL,
  `date` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ally_id` (`ally_id`),
  KEY `user_id` (`user_id`),
  KEY `village_id` (`village_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `ally_statistics`
--

CREATE TABLE `ally_statistics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ally_id` int NOT NULL,
  `date` date NOT NULL,
  `points` int DEFAULT '0',
  `villages` int DEFAULT '0',
  `members` int DEFAULT '0',
  `rank_position` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_ally_date` (`ally_id`,`date`),
  KEY `idx_ally_date` (`ally_id`,`date`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `announcement`
--

CREATE TABLE `announcement` (
  `id` int NOT NULL AUTO_INCREMENT,
  `text` text CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `link` varchar(320) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `graphic` varchar(100) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `time` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `awards`
--

CREATE TABLE `awards` (
  `id` int NOT NULL AUTO_INCREMENT,
  `od_gracza` int NOT NULL,
  `do_gracza` int NOT NULL,
  `kolor` varchar(15) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `od_gracza` (`od_gracza`),
  KEY `do_gracza` (`do_gracza`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `blocked_players`
--

CREATE TABLE `blocked_players` (
  `id` int NOT NULL AUTO_INCREMENT,
  `blocker_id` int NOT NULL COMMENT 'ID do jogador que bloqueou',
  `blocked_id` int NOT NULL COMMENT 'ID do jogador bloqueado',
  `blocked_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data do bloqueio',
  `reason` varchar(255) DEFAULT NULL COMMENT 'Razão do bloqueio (opcional)',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_block` (`blocker_id`,`blocked_id`),
  KEY `idx_blocker` (`blocker_id`),
  KEY `idx_blocked` (`blocked_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Jogadores bloqueados';

-- --------------------------------------------------------

--
-- Estrutura da tabela `blocked_users`
--

CREATE TABLE `blocked_users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `blocked_user_id` int NOT NULL,
  `blocked_at` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_block` (`user_id`,`blocked_user_id`),
  KEY `user_id` (`user_id`),
  KEY `blocked_user_id` (`blocked_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Estrutura da tabela `bot`
--

CREATE TABLE `bot` (
  `villageid` int NOT NULL,
  `type` enum('deff','off','spy') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `finish_tec` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `finish_build` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `main` int NOT NULL,
  `barracks` int NOT NULL,
  `stable` int NOT NULL,
  `garage` int NOT NULL,
  `snob` int NOT NULL,
  `smith` int NOT NULL,
  `place` int NOT NULL,
  `market` int NOT NULL,
  `wood` int NOT NULL,
  `stone` int NOT NULL,
  `iron` int NOT NULL,
  `storage` int NOT NULL,
  `farm` int NOT NULL,
  `hide` int NOT NULL,
  `wall` int NOT NULL,
  `tec_spear` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_sword` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_axe` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_spy` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_light` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_heavy` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_ram` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `tec_catapult` enum('y','n') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'y',
  `next_build` varchar(32) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`villageid`),
  KEY `type` (`type`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `build`
--

CREATE TABLE `build` (
  `id` int NOT NULL AUTO_INCREMENT,
  `building` varchar(30) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `villageid` int DEFAULT NULL,
  `end_time` int NOT NULL,
  `build_time` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `villageid` (`villageid`),
  KEY `idx_build_village` (`villageid`)
) ENGINE=MyISAM AUTO_INCREMENT=163645 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `chat`
--

CREATE TABLE `chat` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT '0',
  `message` varchar(200) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `codigos`
--

CREATE TABLE `codigos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `typ` varchar(64) NOT NULL DEFAULT '',
  `kod` varchar(64) NOT NULL DEFAULT '',
  `wykorzystany` char(1) NOT NULL DEFAULT 'N',
  `userid` int NOT NULL DEFAULT '0',
  `used_at` int NOT NULL DEFAULT '0',
  `created_at` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `kod` (`kod`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `conquer_log`
--

CREATE TABLE `conquer_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `village_id` int NOT NULL,
  `unix_timestamp` int NOT NULL,
  `new_owner` int NOT NULL,
  `old_owner` int NOT NULL,
  `points` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `new_owner` (`new_owner`),
  KEY `old_owner` (`old_owner`),
  KEY `village_id` (`village_id`),
  KEY `unix_timestamp` (`unix_timestamp`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `contracts`
--

CREATE TABLE `contracts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `od_plemienia` int NOT NULL,
  `do_plemienia` int NOT NULL,
  `typ` varchar(10) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `daily_bonus_claims`
--

CREATE TABLE `daily_bonus_claims` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Player ID',
  `day` int NOT NULL COMMENT 'Day claimed (1-9)',
  `month` int NOT NULL COMMENT 'Month (1-12)',
  `year` int NOT NULL COMMENT 'Year',
  `claimed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Claim timestamp',
  `reward_claimed` text COMMENT 'Reward received (JSON)',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_claim` (`user_id`,`day`,`month`,`year`),
  KEY `idx_user` (`user_id`),
  KEY `idx_date` (`month`,`year`)
) ENGINE=InnoDB AUTO_INCREMENT=154 DEFAULT CHARSET=utf8mb3 COMMENT='Daily bonus claims by players';

-- --------------------------------------------------------

--
-- Estrutura da tabela `daily_bonus_config`
--

CREATE TABLE `daily_bonus_config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `day` int NOT NULL COMMENT 'Day number (1-9)',
  `chest_type` enum('normal','golden') NOT NULL DEFAULT 'normal' COMMENT 'Chest type',
  `reward_type` varchar(50) NOT NULL COMMENT 'Type: resources, premium, items, flags',
  `reward_data` text NOT NULL COMMENT 'JSON with reward details',
  `chest_image` varchar(255) DEFAULT NULL COMMENT 'Closed chest image path',
  `chest_image_open` varchar(255) DEFAULT NULL COMMENT 'Open chest image path',
  `description` varchar(255) DEFAULT NULL COMMENT 'Reward description',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_day` (`day`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb3 COMMENT='Daily bonus chest configuration';

-- --------------------------------------------------------

--
-- Estrutura da tabela `daily_bonus_streak`
--

CREATE TABLE `daily_bonus_streak` (
  `user_id` int NOT NULL COMMENT 'Player ID',
  `current_streak` int NOT NULL DEFAULT '0' COMMENT 'Current consecutive days',
  `last_claim_date` date DEFAULT NULL COMMENT 'Last claim date',
  `best_streak` int NOT NULL DEFAULT '0' COMMENT 'Best streak ever',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COMMENT='Player login streak tracking';

-- --------------------------------------------------------

--
-- Estrutura da tabela `dealers`
--

CREATE TABLE `dealers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_userid` int NOT NULL,
  `to_userid` int NOT NULL,
  `from_village` int NOT NULL,
  `to_village` int NOT NULL,
  `wood` int NOT NULL,
  `stone` int NOT NULL,
  `iron` int NOT NULL,
  `start_time` int NOT NULL,
  `end_time` int NOT NULL,
  `is_offer` int NOT NULL DEFAULT '0',
  `dealers` int NOT NULL DEFAULT '0',
  `type` varchar(4) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `from_village` (`from_village`),
  KEY `to_village` (`to_village`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `decoration`
--

CREATE TABLE `decoration` (
  `id` int NOT NULL AUTO_INCREMENT,
  `x` int NOT NULL,
  `y` int NOT NULL,
  `typ` varchar(25) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `typ2` varchar(10) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'k',
  PRIMARY KEY (`id`),
  KEY `x_y` (`x`,`y`),
  KEY `kt` (`typ2`)
) ENGINE=MyISAM AUTO_INCREMENT=10498 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `decoration_rings`
--

CREATE TABLE `decoration_rings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `okrag` int NOT NULL DEFAULT '1',
  `osad_na_okragu` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `descobertas`
--

CREATE TABLE `descobertas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `wioska` int NOT NULL DEFAULT '0',
  `typ` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `wioska` (`wioska`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `destory`
--

CREATE TABLE `destory` (
  `id` int NOT NULL AUTO_INCREMENT,
  `build` varchar(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `end_time` int NOT NULL,
  `trwanie` int NOT NULL,
  `villageid` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `villageid` (`villageid`)
) ENGINE=MyISAM AUTO_INCREMENT=430 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_barricade_data`
--

CREATE TABLE `event_barricade_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `points` int NOT NULL DEFAULT '0',
  `currency` int NOT NULL DEFAULT '0',
  `units_sent` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `unit_skirmisher` int NOT NULL DEFAULT '0',
  `unit_longbow` int NOT NULL DEFAULT '0',
  `unit_bill` int NOT NULL DEFAULT '0',
  `unit_knight` int NOT NULL DEFAULT '0',
  `unit_pike` int NOT NULL DEFAULT '0',
  `granted` tinyint(1) NOT NULL DEFAULT '0',
  `stage` int NOT NULL DEFAULT '1',
  `last_refill` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_catapult_data`
--

CREATE TABLE `event_catapult_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `energy` int NOT NULL DEFAULT '0',
  `last_energy` int NOT NULL DEFAULT '0',
  `currency` int NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `destroyed` int NOT NULL DEFAULT '0',
  `shots` int NOT NULL DEFAULT '0',
  `hits` int NOT NULL DEFAULT '0',
  `camps` int NOT NULL DEFAULT '1',
  `map_size` tinyint NOT NULL DEFAULT '5',
  `map_json` mediumtext COLLATE utf8mb4_general_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_cave_data`
--

CREATE TABLE `event_cave_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `energy` int NOT NULL DEFAULT '0',
  `last_energy` int NOT NULL DEFAULT '0',
  `health` int NOT NULL DEFAULT '100',
  `last_health` int NOT NULL DEFAULT '0',
  `node` int NOT NULL DEFAULT '0',
  `monster_hp` int NOT NULL DEFAULT '0',
  `rubies` int NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `done` tinyint(1) NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `kills` int NOT NULL DEFAULT '0',
  `looted` tinyint(1) NOT NULL DEFAULT '0',
  `best` int NOT NULL DEFAULT '0',
  `path` varchar(120) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `cave_ver` tinyint NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_horde_data`
--

CREATE TABLE `event_horde_data` (
  `user_id` int NOT NULL,
  `energy` int DEFAULT '10',
  `last_energy_update` int DEFAULT NULL,
  `guidons` int DEFAULT '0',
  `secret_combination` varchar(100) DEFAULT NULL,
  `locked_slots` varchar(100) DEFAULT '0,0,0,0,0',
  `last_attempt` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_horse_race`
--

CREATE TABLE `event_horse_race` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `distance` int DEFAULT '0',
  `energy` int DEFAULT '10',
  `trophies` int DEFAULT '0',
  `last_energy_update` int DEFAULT '0',
  `race_cycle` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_monster_data`
--

CREATE TABLE `event_monster_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `energy` int NOT NULL DEFAULT '0',
  `last_energy` int NOT NULL DEFAULT '0',
  `crystals` int NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `completed` text COLLATE utf8mb4_general_ci NOT NULL,
  `hp` text COLLATE utf8mb4_general_ci NOT NULL,
  `equipment` text COLLATE utf8mb4_general_ci NOT NULL,
  `mountain` int NOT NULL DEFAULT '1',
  `cleared` tinyint(1) NOT NULL DEFAULT '0',
  `best` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_notices`
--

CREATE TABLE `event_notices` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `event_key` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `phase` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `marker` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_event_phase_marker` (`user_id`,`event_key`,`phase`,`marker`)
) ENGINE=InnoDB AUTO_INCREMENT=6616 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_paladin_data`
--

CREATE TABLE `event_paladin_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `tickets` int NOT NULL DEFAULT '0',
  `last_ticket` int NOT NULL DEFAULT '0',
  `currency` int NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `matches` int NOT NULL DEFAULT '0',
  `wins` int NOT NULL DEFAULT '0',
  `pass_claimed` text COLLATE utf8mb4_general_ci NOT NULL,
  `game_state` mediumtext COLLATE utf8mb4_general_ci NOT NULL,
  `last_result` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_spring_data`
--

CREATE TABLE `event_spring_data` (
  `user_id` int NOT NULL,
  `points` int DEFAULT '0',
  `last_point_date` date DEFAULT NULL,
  `opened_boxes` text,
  `created_at` int DEFAULT NULL,
  `last_point_time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_wheel_data`
--

CREATE TABLE `event_wheel_data` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `spins` int NOT NULL DEFAULT '0',
  `last_spin` int NOT NULL DEFAULT '0',
  `activity_count` int NOT NULL DEFAULT '0',
  `last_activity` int NOT NULL DEFAULT '0',
  `faster_animation` tinyint NOT NULL DEFAULT '0',
  `wheel_json` text COLLATE utf8mb4_general_ci NOT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `event_winter_data`
--

CREATE TABLE `event_winter_data` (
  `user_id` int NOT NULL,
  `points` int DEFAULT '0',
  `opened_boxes` text,
  `last_point_time` int NOT NULL DEFAULT '0',
  `created_at` int DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL AUTO_INCREMENT,
  `event_time` int DEFAULT '0',
  `event_type` varchar(30) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `event_id` int NOT NULL,
  `user_id` int NOT NULL,
  `villageid` int DEFAULT NULL,
  `knot_event` int NOT NULL,
  `cid` varchar(32) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT '0',
  `can_knot` int NOT NULL DEFAULT '0',
  `is_locked` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `event_type` (`event_type`),
  KEY `event_id` (`event_id`),
  KEY `event_time` (`event_time`),
  KEY `user_id` (`user_id`),
  KEY `villageid` (`villageid`),
  KEY `idx_events_time_type` (`event_time`,`event_type`),
  KEY `idx_event_type_id` (`event_type`,`event_id`),
  KEY `idx_events_user_time` (`user_id`,`event_time`),
  KEY `idx_events_village_time` (`villageid`,`event_time`)
) ENGINE=MyISAM AUTO_INCREMENT=2261679 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `farm_targets`
--

CREATE TABLE `farm_targets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `target_x` int NOT NULL,
  `target_y` int NOT NULL,
  `created_at` bigint NOT NULL,
  `last_attack` bigint DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_user_targets` (`user_id`),
  KEY `idx_coords` (`target_x`,`target_y`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci COMMENT='Farm Assistant target villages';

-- --------------------------------------------------------

--
-- Estrutura da tabela `favorite`
--

CREATE TABLE `favorite` (
  `id` int NOT NULL AUTO_INCREMENT,
  `gracz` int NOT NULL,
  `wioska` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `gracz` (`gracz`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `flag_history`
--

CREATE TABLE `flag_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `flag_type` varchar(50) NOT NULL,
  `flag_level` int NOT NULL,
  `reason` varchar(100) DEFAULT NULL,
  `acquired_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `flag_trades`
--

CREATE TABLE `flag_trades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_user_id` int NOT NULL,
  `to_user_id` int NOT NULL,
  `offered_flag_type` varchar(50) DEFAULT NULL,
  `offered_flag_level` int DEFAULT NULL,
  `requested_flag_type` varchar(50) DEFAULT NULL,
  `requested_flag_level` int DEFAULT NULL,
  `status` enum('pending','accepted','rejected','cancelled') DEFAULT 'pending',
  `created_at` int NOT NULL,
  `updated_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `from_user` (`from_user_id`),
  KEY `to_user` (`to_user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `forum_poll_options`
--

CREATE TABLE `forum_poll_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `poll_id` int NOT NULL DEFAULT '0',
  `option_text` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `poll_id` (`poll_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `forum_polls`
--

CREATE TABLE `forum_polls` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `created_by` int NOT NULL DEFAULT '0',
  `created_at` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `forum_posts`
--

CREATE TABLE `forum_posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `thread_id` int NOT NULL DEFAULT '0',
  `author_id` int NOT NULL DEFAULT '0',
  `message` text COLLATE utf8mb4_general_ci,
  `content` text COLLATE utf8mb4_general_ci,
  `created_at` int NOT NULL DEFAULT '0',
  `edited_at` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `thread_id` (`thread_id`),
  KEY `author_id` (`author_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `forum_threads`
--

CREATE TABLE `forum_threads` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `content` text COLLATE utf8mb4_general_ci,
  `author_id` int NOT NULL DEFAULT '0',
  `created_at` int NOT NULL DEFAULT '0',
  `last_post` int NOT NULL DEFAULT '0',
  `last_post_time` int NOT NULL DEFAULT '0',
  `is_deleted` tinyint(1) NOT NULL DEFAULT '0',
  `is_sticky` tinyint(1) NOT NULL DEFAULT '0',
  `locked` tinyint(1) NOT NULL DEFAULT '0',
  `pinned` tinyint(1) NOT NULL DEFAULT '0',
  `post_count` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  KEY `last_post` (`last_post`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `friend_invites`
--

CREATE TABLE `friend_invites` (
  `id` int NOT NULL AUTO_INCREMENT,
  `inviter_id` int NOT NULL COMMENT 'ID do jogador que enviou o convite',
  `email` varchar(255) NOT NULL COMMENT 'Email do convidado',
  `invite_code` varchar(50) NOT NULL COMMENT 'Código único do convite',
  `sent_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Data de envio',
  `accepted_date` datetime DEFAULT NULL COMMENT 'Data de aceitação',
  `new_user_id` int DEFAULT NULL COMMENT 'ID do novo utilizador (após registo)',
  `status` enum('pending','accepted','expired') DEFAULT 'pending' COMMENT 'Estado do convite',
  `x` int DEFAULT NULL,
  `y` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invite_code` (`invite_code`),
  KEY `idx_inviter` (`inviter_id`),
  KEY `idx_code` (`invite_code`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb3 COMMENT='Convites de amigos';

-- --------------------------------------------------------

--
-- Estrutura da tabela `friends`
--

CREATE TABLE `friends` (
  `id` int NOT NULL AUTO_INCREMENT,
  `type` enum('activ','pending') CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL DEFAULT 'pending',
  `id_from` int NOT NULL DEFAULT '-1',
  `id_to` int NOT NULL DEFAULT '-1',
  PRIMARY KEY (`id`),
  KEY `id` (`id`,`type`,`id_from`,`id_to`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `history`
--

CREATE TABLE `history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `graczid` int NOT NULL,
  `wioska` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `graczid` (`graczid`)
) ENGINE=MyISAM AUTO_INCREMENT=5051 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `inventory_history`
--

CREATE TABLE `inventory_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `item_id` int NOT NULL,
  `change_type` enum('add','use','expire','remove') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `source` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_date` (`user_id`,`created_at`),
  KEY `idx_change_type` (`change_type`)
) ENGINE=InnoDB AUTO_INCREMENT=827 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `items`
--

CREATE TABLE `items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('resource_pack','boost','protection','instant','special') COLLATE utf8mb4_unicode_ci NOT NULL,
  `effect_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `effect_data` json DEFAULT NULL,
  `stackable` tinyint(1) DEFAULT '1',
  `max_stack` int DEFAULT '999',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_type` (`type`)
) ENGINE=InnoDB AUTO_INCREMENT=4005 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `login`
--

CREATE TABLE `login` (
  `login_locked` enum('yes','no') CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL DEFAULT 'no',
  `start` varchar(50) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `first_visit` tinyint(1) NOT NULL DEFAULT '0',
  `extern_auth` varchar(32) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `login_logs`
--

CREATE TABLE `login_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT '0',
  `username` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `ip` varchar(45) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `logins`
--

CREATE TABLE `logins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(250) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `time` int NOT NULL,
  `ip` varchar(30) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `userid` int NOT NULL,
  `uv` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=124 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `logs`
--

CREATE TABLE `logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user` varchar(320) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `village` varchar(320) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `time` int NOT NULL,
  `log` text CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `event_id` int NOT NULL,
  `event_type` varchar(25) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mail_arch`
--

CREATE TABLE `mail_arch` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_id` int NOT NULL DEFAULT '0',
  `from_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `to_id` int NOT NULL DEFAULT '0',
  `to_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `subject` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_read` int NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `from_id` (`from_id`),
  KEY `idx_mail_out_is_archived` (`is_archived`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mail_block`
--

CREATE TABLE `mail_block` (
  `id` int NOT NULL AUTO_INCREMENT,
  `userid` int NOT NULL,
  `blocked_id` int NOT NULL,
  `blocked_name` varchar(150) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `blocked_id` (`blocked_id`),
  KEY `blocked_name` (`blocked_name`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mail_in`
--

CREATE TABLE `mail_in` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_id` int NOT NULL DEFAULT '0',
  `from_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `to_id` int NOT NULL DEFAULT '0',
  `to_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `subject` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_read` int NOT NULL DEFAULT '0',
  `is_answered` int NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `output_id` int NOT NULL DEFAULT '0',
  `time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `to_id` (`to_id`),
  KEY `idx_mail_in_is_read` (`is_read`),
  KEY `idx_mail_in_is_archived` (`is_archived`)
) ENGINE=MyISAM AUTO_INCREMENT=152 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mail_out`
--

CREATE TABLE `mail_out` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_id` int NOT NULL DEFAULT '0',
  `from_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `to_id` int NOT NULL DEFAULT '0',
  `to_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `subject` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_read` int NOT NULL DEFAULT '0',
  `is_archived` tinyint(1) NOT NULL DEFAULT '0',
  `time` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `from_id` (`from_id`),
  KEY `idx_mail_out_is_archived` (`is_archived`)
) ENGINE=MyISAM AUTO_INCREMENT=86 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `market_offers`
--

CREATE TABLE `market_offers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `userid` int NOT NULL,
  `villageid` int NOT NULL,
  `sell_wood` int NOT NULL DEFAULT '0',
  `sell_stone` int NOT NULL DEFAULT '0',
  `sell_iron` int NOT NULL DEFAULT '0',
  `buy_wood` int NOT NULL DEFAULT '0',
  `buy_stone` int NOT NULL DEFAULT '0',
  `buy_iron` int NOT NULL DEFAULT '0',
  `multi` int NOT NULL DEFAULT '1',
  `max_time` int NOT NULL DEFAULT '0',
  `create_time` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  KEY `villageid` (`villageid`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mbway_orders`
--

CREATE TABLE `mbway_orders` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mbway_order_id` varchar(50) NOT NULL,
  `user_id` int unsigned NOT NULL,
  `phone` varchar(20) NOT NULL,
  `package_index` tinyint unsigned NOT NULL,
  `points` int unsigned NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'EUR',
  `status` enum('PENDING','COMPLETED','FAILED','CANCELLED') NOT NULL DEFAULT 'PENDING',
  `created_at` datetime NOT NULL,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `mbway_order_id` (`mbway_order_id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mentor_assignments`
--

CREATE TABLE `mentor_assignments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `mentor_id` int NOT NULL,
  `mentee_id` int NOT NULL,
  `assigned_at` int NOT NULL,
  `completed_at` int DEFAULT NULL,
  `status` enum('active','completed','abandoned') DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `mentee_id` (`mentee_id`),
  KEY `idx_mentor` (`mentor_id`),
  KEY `idx_mentee` (`mentee_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `mentors`
--

CREATE TABLE `mentors` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `registered_at` int NOT NULL,
  `max_mentees` int DEFAULT '3',
  `active` tinyint DEFAULT '1',
  `total_mentees` int DEFAULT '0',
  `completed_mentees` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_active` (`active`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `messages`
--

CREATE TABLE `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_user` int NOT NULL DEFAULT '0',
  `to_user` int NOT NULL DEFAULT '0',
  `subject` varchar(150) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `message` text COLLATE utf8mb4_general_ci NOT NULL,
  `time` int NOT NULL DEFAULT '0',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `type` varchar(10) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'in',
  PRIMARY KEY (`id`),
  KEY `to_user` (`to_user`),
  KEY `from_user` (`from_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `movements`
--

CREATE TABLE `movements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_village` int DEFAULT NULL,
  `to_village` int DEFAULT NULL,
  `units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `type` varchar(15) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `start_time` int NOT NULL,
  `end_time` int NOT NULL,
  `building` varchar(60) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT NULL,
  `from_userid` int NOT NULL,
  `to_userid` int NOT NULL,
  `to_hidden` int DEFAULT '0',
  `wood` int NOT NULL DEFAULT '0',
  `stone` int NOT NULL DEFAULT '0',
  `iron` int NOT NULL DEFAULT '0',
  `send_from_village` int NOT NULL,
  `send_from_user` int NOT NULL,
  `send_to_user` int NOT NULL,
  `send_to_village` int NOT NULL,
  `die` int NOT NULL DEFAULT '0',
  `is_reloaded` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `end_time` (`end_time`),
  KEY `send_from_village` (`send_from_village`),
  KEY `send_from_user` (`send_from_user`),
  KEY `send_to_user` (`send_to_user`),
  KEY `send_to_village` (`send_to_village`),
  KEY `from_hidden` (`to_hidden`),
  KEY `type` (`type`),
  KEY `idx_movements_to_village_end` (`send_to_village`,`end_time`),
  KEY `idx_movements_to_village_time` (`to_village`,`end_time`)
) ENGINE=MyISAM AUTO_INCREMENT=181332 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `offers`
--

CREATE TABLE `offers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sell` int NOT NULL,
  `buy` int NOT NULL,
  `sell_ress` varchar(5) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `buy_ress` varchar(5) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `multi` int NOT NULL,
  `from_village` int NOT NULL,
  `time` int NOT NULL,
  `do_action` varchar(10) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `ratio_max` double NOT NULL,
  `userid` int NOT NULL,
  `x` int NOT NULL,
  `y` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `player_history`
--

CREATE TABLE `player_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `player_id` int NOT NULL DEFAULT '0',
  `date` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `player_id` (`player_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `player_inventory`
--

CREATE TABLE `player_inventory` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `item_id` int NOT NULL,
  `quantity` int DEFAULT '1',
  `acquired_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `expires_date` datetime DEFAULT NULL,
  `source` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `idx_user_item` (`user_id`,`item_id`),
  KEY `idx_expires` (`expires_date`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `player_statistics`
--

CREATE TABLE `player_statistics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `date` date NOT NULL,
  `points` int DEFAULT '0',
  `villages` int DEFAULT '0',
  `rank_position` int DEFAULT '0',
  `villages_looted` int DEFAULT '0',
  `resources_looted` int DEFAULT '0',
  `units_defeated_att` int DEFAULT '0',
  `units_defeated_def` int DEFAULT '0',
  `units_lost_att` int DEFAULT '0',
  `units_lost_def` int DEFAULT '0',
  `resources_spent_units` int DEFAULT '0',
  `resources_spent_buildings` int DEFAULT '0',
  `resources_spent_research` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_date` (`user_id`,`date`),
  KEY `idx_user_date` (`user_id`,`date`)
) ENGINE=InnoDB AUTO_INCREMENT=337 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `players`
--

CREATE TABLE `players` (
  `id` int NOT NULL AUTO_INCREMENT,
  `ilosc` int NOT NULL,
  `time` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_config`
--

CREATE TABLE `premium_config` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `feature` varchar(50) NOT NULL,
  `config` text,
  `enabled` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `construction_template` text COMMENT 'JSON template for construction queue',
  `troops_template` text COMMENT 'JSON template for troop recruitment',
  `research_template` text COMMENT 'JSON template for research queue',
  `stock_template` text COMMENT 'JSON template for stock distribution',
  `deliveries_template` text COMMENT 'JSON template for supply routes',
  `stock_settings` text,
  `notification_settings` text,
  `custom_templates` text COMMENT 'JSON object with custom building templates',
  `research_queue` text COMMENT 'JSON array of research queue items',
  `research_custom_templates` text COMMENT 'JSON object of custom research templates',
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_feature` (`user_id`,`feature`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_exchange_stock`
--

CREATE TABLE `premium_exchange_stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `world_id` int NOT NULL,
  `wood` bigint NOT NULL DEFAULT '500000',
  `stone` bigint NOT NULL DEFAULT '500000',
  `iron` bigint NOT NULL DEFAULT '500000',
  `wood_capacity` bigint NOT NULL DEFAULT '1000000',
  `stone_capacity` bigint NOT NULL DEFAULT '1000000',
  `iron_capacity` bigint NOT NULL DEFAULT '1000000',
  `last_update` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `world_id` (`world_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_features_log`
--

CREATE TABLE `premium_features_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `feature_name` varchar(100) NOT NULL COMMENT 'premium_account, account_manager, farm_assistant, etc',
  `reason` varchar(255) DEFAULT NULL COMMENT 'Activation reason',
  `duration_days` int NOT NULL,
  `points_spent` int NOT NULL,
  `old_expiry` int DEFAULT NULL COMMENT 'Unix timestamp',
  `new_expiry` int NOT NULL COMMENT 'Unix timestamp',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_feature` (`feature_name`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_gifts`
--

CREATE TABLE `premium_gifts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sender_id` int NOT NULL,
  `sender_username` varchar(255) NOT NULL,
  `recipient_id` int NOT NULL,
  `recipient_username` varchar(255) NOT NULL,
  `feature_name` varchar(50) NOT NULL,
  `duration_days` int NOT NULL,
  `points_spent` int NOT NULL,
  `status` enum('pending','accepted','rejected') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `accepted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_recipient` (`recipient_id`,`status`),
  KEY `idx_sender` (`sender_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_points_log`
--

CREATE TABLE `premium_points_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `transaction_type` varchar(50) NOT NULL COMMENT 'purchase, transfer_in, transfer_out, spend',
  `amount` int NOT NULL COMMENT 'Positive for additions, negative for deductions',
  `balance_after` int NOT NULL,
  `description` text,
  `related_user_id` int DEFAULT NULL COMMENT 'For transfers',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_recruitment`
--

CREATE TABLE `premium_recruitment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `village_id` int DEFAULT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `target_amount` int DEFAULT NULL,
  `priority` int DEFAULT '5',
  `enabled` tinyint(1) DEFAULT '1',
  `updated_at` datetime DEFAULT NULL,
  `template_name` varchar(50) DEFAULT NULL,
  `target_levels` text,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `village_id` (`village_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `premium_supply_routes`
--

CREATE TABLE `premium_supply_routes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `source_village_id` int NOT NULL,
  `target_village_id` int NOT NULL,
  `resource_type` enum('wood','stone','iron','all') DEFAULT 'all',
  `amount` int DEFAULT '0',
  `active` tinyint DEFAULT '1',
  `wood` int DEFAULT '0',
  `clay` int DEFAULT '0',
  `iron` int DEFAULT '0',
  `days` json DEFAULT NULL COMMENT 'Array of day names',
  `time` time DEFAULT '00:00:00',
  `last_executed` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_active` (`user_id`,`active`),
  KEY `idx_active_user` (`user_id`,`active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `public_reports`
--

CREATE TABLE `public_reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `hash` varchar(32) NOT NULL,
  `report_id` int NOT NULL,
  `user_id` int NOT NULL,
  `published_at` int NOT NULL,
  `view_count` int DEFAULT '0',
  `show_all` tinyint(1) DEFAULT '0',
  `show_own_village` tinyint(1) DEFAULT '1',
  `show_own_units` tinyint(1) DEFAULT '1',
  `show_casualties` tinyint(1) DEFAULT '1',
  `show_enemy_village` tinyint(1) DEFAULT '0',
  `show_enemy_units` tinyint(1) DEFAULT '0',
  `show_enemy_casualties` tinyint(1) DEFAULT '0',
  `show_loot` tinyint(1) DEFAULT '0',
  `show_buildings` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `hash` (`hash`),
  KEY `report_id` (`report_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `recruit`
--

CREATE TABLE `recruit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `unit` varchar(40) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `num_unit` int DEFAULT '0',
  `num_finished` int DEFAULT '0',
  `last_reload` int DEFAULT '-1',
  `time_finished` int NOT NULL,
  `time_start` int NOT NULL,
  `time_per_unit` varchar(30) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT NULL,
  `building` varchar(35) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `villageid` int NOT NULL,
  `userid` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `building` (`building`),
  KEY `villageid` (`villageid`),
  KEY `idx_recruit_village` (`villageid`),
  KEY `idx_recruit_time_finished` (`time_finished`)
) ENGINE=MyISAM AUTO_INCREMENT=4999026 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `recruit_templates`
--

CREATE TABLE `recruit_templates` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT '0',
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `template_data` text COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reports`
--

CREATE TABLE `reports` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(230) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `title_image` varchar(200) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `time` int NOT NULL,
  `type` varchar(40) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `a_units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `b_units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `c_units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `d_units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `e_units` varchar(350) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT NULL,
  `f_units` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `agreement` varchar(20) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `ram` varchar(15) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `catapult` varchar(40) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `to_user` int NOT NULL,
  `from_user` int NOT NULL,
  `to_village` int NOT NULL,
  `from_village` int NOT NULL,
  `receiver_userid` int NOT NULL,
  `is_new` int NOT NULL DEFAULT '1',
  `in_group` varchar(40) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT NULL,
  `luck` varchar(6) CHARACTER SET latin1 COLLATE latin1_german1_ci DEFAULT NULL,
  `moral` int DEFAULT NULL,
  `wins` varchar(15) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `hives` varchar(600) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `see_def_units` int NOT NULL DEFAULT '1',
  `ally` int NOT NULL,
  `allyname` varchar(200) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `from_username` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `to_username` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `sorowce_poz` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `budynki` varchar(300) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `att_pala_item` varchar(55) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `def_pala_item` varchar(55) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `att_pala_name` varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `def_pala_name` varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `pala_find_item` varchar(55) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `bonus_noc` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `receiver_userid` (`receiver_userid`),
  KEY `group` (`in_group`),
  KEY `idx_reports_is_new` (`is_new`),
  KEY `idx_reports_user_group` (`receiver_userid`,`in_group`,`id`),
  KEY `idx_reports_user_new` (`receiver_userid`,`is_new`),
  KEY `idx_reports_time` (`time`)
) ENGINE=MyISAM AUTO_INCREMENT=179461 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `research`
--

CREATE TABLE `research` (
  `id` int NOT NULL AUTO_INCREMENT,
  `research` varchar(30) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `villageid` int NOT NULL,
  `end_time` int NOT NULL,
  `trwanie` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `villageid` (`villageid`),
  KEY `idx_research_end_time` (`end_time`)
) ENGINE=MyISAM AUTO_INCREMENT=30359 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `research_queue`
--

CREATE TABLE `research_queue` (
  `id` int NOT NULL AUTO_INCREMENT,
  `villageid` int NOT NULL,
  `unit` varchar(20) NOT NULL,
  `level` int NOT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `villageid` (`villageid`)
) ENGINE=InnoDB AUTO_INCREMENT=238 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reservations`
--

CREATE TABLE `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `do_wioski` int NOT NULL,
  `od_gracza` int NOT NULL,
  `od_plemienia` int NOT NULL,
  `start` int NOT NULL,
  `koniec` int NOT NULL,
  `od_gname` varchar(100) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx1` (`od_gracza`),
  KEY `idx2` (`od_plemienia`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sessions`
--

CREATE TABLE `sessions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `userid` int NOT NULL,
  `sid` varchar(32) CHARACTER SET latin1 COLLATE latin1_german1_ci NOT NULL,
  `hkey` varchar(64) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `is_vacation` int NOT NULL DEFAULT '0',
  `expires_at` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `sid` (`sid`),
  KEY `userid` (`userid`)
) ENGINE=MyISAM AUTO_INCREMENT=1213 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `share_commands`
--

CREATE TABLE `share_commands` (
  `id` int NOT NULL AUTO_INCREMENT,
  `from_user_id` int NOT NULL,
  `to_user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_share` (`from_user_id`,`to_user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `share_internet`
--

CREATE TABLE `share_internet` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `shared_user_id` int NOT NULL,
  `created_at` int NOT NULL,
  `removed_at` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_share` (`user_id`,`shared_user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `sleep_mode`
--

CREATE TABLE `sleep_mode` (
  `user_id` int NOT NULL,
  `hours_left` int NOT NULL DEFAULT '0',
  `last_used` int NOT NULL DEFAULT '0',
  `started_at` int NOT NULL DEFAULT '0',
  `ends_at` int NOT NULL DEFAULT '0',
  `used_total` int NOT NULL DEFAULT '0',
  `last_used_seconds` int NOT NULL DEFAULT '0',
  `last_balance` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;

-- --------------------------------------------------------

--
-- Estrutura da tabela `support`
--

CREATE TABLE `support` (
  `id` int NOT NULL AUTO_INCREMENT,
  `subject` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `uid` int NOT NULL,
  `date` varchar(120) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `new` int NOT NULL DEFAULT '0',
  `block` int NOT NULL DEFAULT '0',
  `message` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `new_admin` int NOT NULL DEFAULT '0',
  `status` enum('open','answered','closed') COLLATE latin1_general_ci DEFAULT 'open',
  `admin_reply` text COLLATE latin1_general_ci,
  `answered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_support_uid` (`uid`,`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `support_post`
--

CREATE TABLE `support_post` (
  `id` int NOT NULL AUTO_INCREMENT,
  `uid` int NOT NULL,
  `date` varchar(120) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `message` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `id_ticket` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_support_post_ticket` (`id_ticket`)
) ENGINE=MyISAM AUTO_INCREMENT=16 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `topics`
--

CREATE TABLE `topics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nazwa` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `typ` int NOT NULL DEFAULT '0',
  `graczid` int NOT NULL,
  `forum` int NOT NULL,
  `last_ptime` int NOT NULL,
  `last_pauthor` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `last_puid` int NOT NULL,
  `odpowiedzi` int NOT NULL DEFAULT '0',
  `is_close` int NOT NULL DEFAULT '0',
  `important` int NOT NULL DEFAULT '0',
  `pierwszy_post_id` int NOT NULL,
  `czas_ut` int NOT NULL,
  `gracznazwa` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `show_wyn` int NOT NULL,
  `odp` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `wyn` text CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `forum` (`forum`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `unit_place`
--

CREATE TABLE `unit_place` (
  `unit_spear` int DEFAULT '0',
  `unit_sword` int DEFAULT '0',
  `unit_axe` int DEFAULT '0',
  `unit_mnich` int DEFAULT '0',
  `unit_archer` int NOT NULL DEFAULT '0',
  `unit_spy` int DEFAULT '0',
  `unit_light` int DEFAULT '0',
  `unit_cav_archer` int NOT NULL DEFAULT '0',
  `unit_heavy` int DEFAULT '0',
  `unit_ram` int DEFAULT '0',
  `unit_catapult` int DEFAULT '0',
  `unit_snob` int DEFAULT '0',
  `unit_paladin` int NOT NULL DEFAULT '0',
  `villages_from_id` int NOT NULL DEFAULT '0',
  `villages_to_id` int NOT NULL DEFAULT '0',
  `unit_militia` int NOT NULL DEFAULT '0',
  UNIQUE KEY `unique_place` (`villages_from_id`,`villages_to_id`),
  KEY `villages_from_id` (`villages_from_id`),
  KEY `villages_to_id` (`villages_to_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `user_cosmetics`
--

CREATE TABLE `user_cosmetics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `world_id` int NOT NULL DEFAULT '1',
  `cosmetic_type` enum('name_color','name_animation','village_skin') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cosmetic_value` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purchased_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_world_type` (`user_id`,`world_id`,`cosmetic_type`),
  KEY `idx_user_world` (`user_id`,`world_id`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `user_flags`
--

CREATE TABLE `user_flags` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `flag_type` varchar(50) NOT NULL,
  `flag_level` int NOT NULL DEFAULT '1',
  `count` int NOT NULL DEFAULT '1',
  `is_active` tinyint(1) DEFAULT '0',
  `acquired_at` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_flag` (`user_id`,`flag_type`,`flag_level`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=236 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `users`
--

CREATE TABLE `users` (
  `tw_id` int NOT NULL,
  `id` int NOT NULL AUTO_INCREMENT,
  `hkey` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `username` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '',
  `start_gaming` int NOT NULL,
  `last_restart` int DEFAULT '0',
  `banned` enum('0','1') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `powod_banu` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `poczatek_banu` int NOT NULL,
  `koniec_banu` int NOT NULL,
  `nr_banu` int NOT NULL DEFAULT '0',
  `admin` enum('0','1') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `memo_name` varchar(50) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Notatka',
  `premium_p` int NOT NULL DEFAULT '0',
  `villages` int NOT NULL,
  `points` int NOT NULL,
  `ennobled_by` varchar(90) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `support_new` int NOT NULL DEFAULT '0',
  `new_post` int NOT NULL DEFAULT '0',
  `ally` int NOT NULL DEFAULT '-1',
  `ally_titel` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `ally_found` int NOT NULL DEFAULT '0',
  `ally_lead` int NOT NULL DEFAULT '0',
  `ally_invite` int NOT NULL DEFAULT '0',
  `ally_diplomacy` int NOT NULL DEFAULT '0',
  `ally_mass_mail` int NOT NULL DEFAULT '0',
  `ally_mod_forum` int NOT NULL DEFAULT '0',
  `ally_forum_switch` int NOT NULL DEFAULT '0',
  `ally_forum_trust` int NOT NULL DEFAULT '0',
  `rang` int NOT NULL,
  `villages_mode` varchar(25) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'prod',
  `attacks` int DEFAULT '0',
  `new_report` int NOT NULL DEFAULT '0',
  `new_mail` int DEFAULT '0',
  `mails_per_page` int NOT NULL DEFAULT '12',
  `reports_per_page` int NOT NULL DEFAULT '15',
  `market_sell` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'all',
  `market_buy` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'all',
  `market_ratio_max` varchar(5) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '3',
  `killed_units_att` int NOT NULL,
  `killed_units_att_rank` int NOT NULL,
  `killed_units_def` int NOT NULL,
  `killed_units_def_rank` int NOT NULL,
  `killed_units_altogether` int NOT NULL,
  `killed_units_altogether_rank` int NOT NULL,
  `do_action` varchar(32) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  `birthday` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `vacation_id` int NOT NULL DEFAULT '-1',
  `vacation_name` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `vacation_accept` int NOT NULL DEFAULT '0',
  `b_day` int NOT NULL,
  `b_month` int NOT NULL,
  `b_year` int NOT NULL,
  `sex` enum('f','m','x') CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'x',
  `home` varchar(150) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `image` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `personal_text` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `personal_text_bb` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `window_width` int NOT NULL DEFAULT '840',
  `show_toolbar` int NOT NULL DEFAULT '1',
  `quickbar_buildings` text COLLATE utf8mb3_unicode_ci COMMENT 'JSON array of building keys for custom quickbar (max 8)',
  `dyn_menu` int NOT NULL DEFAULT '1',
  `confirm_queue` int NOT NULL DEFAULT '1',
  `map_size` int NOT NULL DEFAULT '9',
  `classic_graphics` int NOT NULL DEFAULT '0',
  `memo` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `memo_bb` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `map_reload` text CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `aktu_vpage` int NOT NULL DEFAULT '0',
  `o_labels` smallint NOT NULL DEFAULT '1',
  `o_style` smallint NOT NULL DEFAULT '1',
  `o_anims` smallint NOT NULL DEFAULT '0',
  `monety` bigint NOT NULL DEFAULT '0',
  `zlupione_sur` bigint NOT NULL DEFAULT '0',
  `sfarmione_wioski` int NOT NULL DEFAULT '0',
  `zniszczone_bud` int NOT NULL DEFAULT '0',
  `zniszczone_mury` int NOT NULL DEFAULT '0',
  `zab_szlachta` int NOT NULL DEFAULT '0',
  `attacked_players` int NOT NULL DEFAULT '0',
  `def_spy_attacks` int NOT NULL DEFAULT '0',
  `zniszczone_armie` int NOT NULL DEFAULT '0',
  `a_oferty` int NOT NULL DEFAULT '0',
  `dni_w_plemieniu` int NOT NULL DEFAULT '0',
  `awards_ally` int NOT NULL DEFAULT '0',
  `awards_lastarel` int NOT NULL DEFAULT '0',
  `podbicie_siebie` int NOT NULL DEFAULT '0',
  `pech_szlachta` int NOT NULL DEFAULT '0',
  `rycek_all_items` int NOT NULL DEFAULT '0',
  `pok_ownunits` bigint NOT NULL DEFAULT '0',
  `zab_jed_wwsp` bigint NOT NULL DEFAULT '0',
  `wspieranie_inngr` int NOT NULL DEFAULT '0',
  `zabite_jednostki` bigint NOT NULL DEFAULT '0',
  `udane_rezerwacje` int NOT NULL DEFAULT '0',
  `razy_rozp_nwg` int NOT NULL DEFAULT '0',
  `day_zlupione_sur` int NOT NULL DEFAULT '0',
  `day_sfarmione_wioski` int NOT NULL DEFAULT '0',
  `day_pok_att` int NOT NULL DEFAULT '0',
  `day_pok_def` int NOT NULL DEFAULT '0',
  `day_podbicia` int NOT NULL DEFAULT '0',
  `levele_odzanczen` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `paladins` int NOT NULL DEFAULT '0',
  `pala_name` varchar(35) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Paladino',
  `pala_train` int NOT NULL DEFAULT '0',
  `pala_items` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `pala_vill` int NOT NULL,
  `pala_to_next_item` int NOT NULL DEFAULT '0',
  `pala_aktu_item` varchar(55) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `dzienne_odznaczenia` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `rezerwacje_nstr` int NOT NULL DEFAULT '10',
  `awards_points` int NOT NULL DEFAULT '0',
  `day_aw_points` int NOT NULL DEFAULT '0',
  `awards_points_all` int NOT NULL DEFAULT '0',
  `szcz_szlachta` int NOT NULL DEFAULT '0',
  `award_rang` int NOT NULL DEFAULT '1',
  `groups` longtext CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `aktu_group` varchar(75) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'all',
  `villages_per_page` int NOT NULL DEFAULT '30',
  `toolbar` varchar(15000) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'a:9:{i:0;a:3:{s:7:"obrazek";s:30:"/ds_graphic/buildings/main.png";s:5:"nazwa";s:6:"Edificio Principal";s:4:"link";s:45:"game.php?village=[akuvillage]&amp;screen=main";}i:1;a:3:{s:7:"foto";s:34:"/ds_graphic/buildings/barracks.png";s:5:"nome";s:7:"quartel";s:4:"link";s:49:"game.php?village=[akuvillage]&amp;screen=barracks";}i:2;a:3:{s:7:"foto";s:32:"/ds_graphic/buildings/stable.png";s:5:"nazwa";s:7:"EstÃ¡bulo";s:4:"link";s:47:"game.php?village=[akuvillage]&amp;screen=stable";}i:3;a:3:{s:7:"obrazek";s:32:"/ds_graphic/buildings/garage.png";s:5:"nazwa";s:8:"Warsztat";s:4:"link";s:47:"game.php?village=[akuvillage]&amp;screen=garage";}i:4;a:3:{s:7:"obrazek";s:30:"/ds_graphic/buildings/snob.png";s:5:"nazwa";s:5:"Paï¿½ac";s:4:"link";s:45:"game.php?village=[akuvillage]&amp;screen=snob";}i:5;a:3:{s:7:"obrazek";s:31:"/ds_graphic/buildings/smith.png";s:5:"nazwa";s:6:"Kuï¿½nia";s:4:"link";s:46:"game.php?village=[akuvillage]&amp;screen=smith";}i:6;a:3:{s:7:"obrazek";s:31:"/ds_graphic/buildings/place.png";s:5:"nazwa";s:4:"Plac";s:4:"link";s:46:"game.php?village=[akuvillage]&amp;screen=place";}i:7;a:3:{s:7:"obrazek";s:32:"/ds_graphic/buildings/market.png";s:5:"nazwa";s:5:"Rynek";s:4:"link";s:47:"game.php?village=[akuvillage]&amp;screen=market";}i:8;a:3:{s:7:"obrazek";s:34:"/ds_graphic/buildings/barracks.png";s:5:"nazwa";s:10:"Rekrutacja";s:4:"link";s:46:"game.php?village=[akuvillage]&amp;screen=train";}}',
  `hide_own_awards` int NOT NULL DEFAULT '1',
  `hide_own_wtwaw` int NOT NULL DEFAULT '1',
  `last_move` int NOT NULL DEFAULT '0',
  `last_command` varchar(11) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `map_show_moral` int NOT NULL DEFAULT '1',
  `map_show_ressis` int NOT NULL DEFAULT '1',
  `map_show_workers` int NOT NULL DEFAULT '1',
  `map_show_traders` int NOT NULL DEFAULT '1',
  `map_show_troups` int NOT NULL DEFAULT '1',
  `map_show_runtimes` int NOT NULL DEFAULT '1',
  `map_show_mule_runtimes` int NOT NULL DEFAULT '1',
  `snob_coins` int NOT NULL DEFAULT '0',
  `snob_max_coins` int NOT NULL DEFAULT '0',
  `bot` tinyint(1) DEFAULT '0',
  `premium_points` int DEFAULT '0' COMMENT 'Premium points balance',
  `premium_active` tinyint DEFAULT '0' COMMENT 'Premium status',
  `premium_expires` bigint DEFAULT '0' COMMENT 'Premium expiration timestamp',
  `farm_templates` text COLLATE utf8mb3_unicode_ci COMMENT 'Farm assistant templates A and B',
  `research_targets` text COLLATE utf8mb3_unicode_ci COMMENT 'Research target levels',
  `account_manager_expires` datetime DEFAULT NULL,
  `farm_assistant_expires` datetime DEFAULT NULL,
  `wood_production_expires` datetime DEFAULT NULL,
  `clay_production_expires` datetime DEFAULT NULL,
  `iron_production_expires` datetime DEFAULT NULL,
  `premium_exchange_expires` int DEFAULT '0',
  `show_active_worlds` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Show awards from other active worlds (0=hide, 1=show)',
  `show_closed_worlds` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Show awards from closed worlds (0=hide, 1=show)',
  `farm_assistant_auto_renew` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Auto-renew Farm Assistant subscription',
  `account_manager_auto_renew` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Auto-renew Account Manager subscription',
  `avatar` int DEFAULT NULL,
  `ban_end` int NOT NULL DEFAULT '0',
  `ort` varchar(64) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `wood_production_auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `stone_production_auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `iron_production_auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `farm_auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `storage_auto_renew` tinyint(1) NOT NULL DEFAULT '0',
  `next_defeat_milestone` int DEFAULT '200',
  `next_achievement_milestone` int DEFAULT '150',
  `invite_reward_claimed` tinyint DEFAULT '0',
  `clay_production_auto_renew` tinyint(1) DEFAULT '0',
  `player_colors` text COLLATE utf8mb3_unicode_ci,
  `email_attack_alerts` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `rang` (`rang`),
  KEY `vacation_id` (`vacation_id`),
  KEY `idx_users_points` (`points`),
  KEY `idx_points` (`points`)
) ENGINE=MyISAM AUTO_INCREMENT=199005 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `village_groups`
--

CREATE TABLE `village_groups` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `village_history`
--

CREATE TABLE `village_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `village_id` int NOT NULL DEFAULT '0',
  `date` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `village_id` (`village_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `village_rings`
--

CREATE TABLE `village_rings` (
  `okrag` int NOT NULL DEFAULT '1',
  `osad_na_okragu` int NOT NULL DEFAULT '0',
  `suma_wiosek` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`okrag`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `villages`
--

CREATE TABLE `villages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `x` int NOT NULL,
  `y` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `userid` int NOT NULL,
  `r_wood` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '500',
  `r_stone` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '500',
  `r_iron` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '400',
  `r_bh` int DEFAULT '52',
  `last_prod_aktu` int NOT NULL,
  `points` int DEFAULT '26',
  `continent` int NOT NULL,
  `main` int DEFAULT '1',
  `barracks` int DEFAULT '0',
  `stable` int DEFAULT '0',
  `church` int DEFAULT '0',
  `garage` int DEFAULT '0',
  `snob` int DEFAULT '0',
  `smith` int DEFAULT '0',
  `place` int DEFAULT '1',
  `market` int DEFAULT '0',
  `wood` int DEFAULT '0',
  `stone` int DEFAULT '0',
  `iron` int DEFAULT '0',
  `storage` int DEFAULT '1',
  `farm` int DEFAULT '1',
  `hide` int DEFAULT '0',
  `wall` int DEFAULT '0',
  `watchtower` int DEFAULT '0',
  `unit_spear_tec_level` int DEFAULT '1' COMMENT 'Pesquisa',
  `unit_sword_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_axe_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_archer_tec_level` int NOT NULL DEFAULT '0' COMMENT 'Pesquisa',
  `unit_spy_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_light_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_cav_archer_tec_level` int NOT NULL DEFAULT '0' COMMENT 'Pesquisa',
  `unit_heavy_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_ram_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_catapult_tec_level` int DEFAULT '0' COMMENT 'Pesquisa',
  `unit_snob_tec_level` int DEFAULT '1' COMMENT 'Pesquisa',
  `unit_mnich_tec_level` int DEFAULT '1' COMMENT 'Pesquisa',
  `trader_away` int DEFAULT '0',
  `main_build` varchar(20) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL COMMENT '	',
  `all_unit_spear` int NOT NULL DEFAULT '0' COMMENT 'ocupado na aldeia',
  `all_unit_sword` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_axe` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_mnich` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_archer` int NOT NULL DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_spy` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_light` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_cav_archer` int NOT NULL DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_heavy` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_ram` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_catapult` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_snob` int DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `all_unit_paladin` int NOT NULL DEFAULT '0' COMMENT 'ocupado na aldeia	',
  `recruited_snobs` int DEFAULT '0',
  `control_villages` int DEFAULT '0',
  `attacks` int DEFAULT '0',
  `agreement` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '100',
  `agreement_aktu` int NOT NULL,
  `snobed_by` int DEFAULT '-1',
  `dealers_outside` int NOT NULL DEFAULT '0',
  `create_time` int NOT NULL,
  `smith_tec` varchar(200) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `conmap_con` varchar(10) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL,
  `statue` int DEFAULT '1',
  `last_barbar_build` int NOT NULL DEFAULT '0',
  `bonus` int NOT NULL DEFAULT '0',
  `group` varchar(75) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'all',
  `allw` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `alls` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `alli` varchar(230) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT '0',
  `botgroup` varchar(3) CHARACTER SET utf8mb3 COLLATE utf8mb3_unicode_ci DEFAULT '',
  `militia_end_time` int NOT NULL DEFAULT '0',
  `all_unit_militia` int NOT NULL DEFAULT '0',
  `all_spear` int NOT NULL DEFAULT '0',
  `all_sword` int NOT NULL DEFAULT '0',
  `all_axe` int NOT NULL DEFAULT '0',
  `all_archer` int NOT NULL DEFAULT '0',
  `all_spy` int NOT NULL DEFAULT '0',
  `all_light` int NOT NULL DEFAULT '0',
  `all_marcher` int NOT NULL DEFAULT '0',
  `all_heavy` int NOT NULL DEFAULT '0',
  `all_ram` int NOT NULL DEFAULT '0',
  `all_catapult` int NOT NULL DEFAULT '0',
  `all_knight` int NOT NULL DEFAULT '0',
  `all_snob` int NOT NULL DEFAULT '0',
  `active_flag_type` varchar(50) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `active_flag_level` int DEFAULT '0',
  `group_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `x_2` (`x`,`y`),
  KEY `name` (`name`),
  KEY `userid` (`userid`),
  KEY `g1` (`group`),
  KEY `continent` (`continent`),
  KEY `idx_villages_userid_points` (`userid`,`points`),
  KEY `idx_coords` (`x`,`y`),
  KEY `idx_userid_points` (`userid`,`points`)
) ENGINE=MyISAM AUTO_INCREMENT=199007 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `weekly_top_rewards`
--

CREATE TABLE `weekly_top_rewards` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `week` varchar(8) COLLATE utf8mb4_general_ci NOT NULL,
  `category` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `rank_position` int NOT NULL DEFAULT '0',
  `points` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_week_category` (`user_id`,`week`,`category`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `world_statistics`
--

CREATE TABLE `world_statistics` (
  `id` int NOT NULL AUTO_INCREMENT,
  `players` int NOT NULL DEFAULT '0',
  `villages` int NOT NULL DEFAULT '0',
  `points` bigint NOT NULL DEFAULT '0',
  `date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `date` (`date`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb3;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
