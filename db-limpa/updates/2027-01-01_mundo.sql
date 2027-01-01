-- ============================================================
-- NobleWars - atualizacao da base de dados do host (mundo (repetir em cada lan_X))
-- Gerado em 2027-01-01 a partir de db-limpa/*_mdb.sql (MariaDB 10.11)
-- Executar UMA VEZ na base de dados mundo (repetir em cada lan_X) (fazer backup antes).
-- Usa IF EXISTS / IF NOT EXISTS (MariaDB): pode ser repetido sem erro
-- em colunas/indices/tabelas ja atualizados.
-- ============================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- Tabela antiga `rezerwacje` -> `reservations` (so renomeia se a nova ainda nao existir)
SET @has_old := (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'rezerwacje');
SET @has_new := (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'reservations');
SET @sql := IF(@has_old > 0 AND @has_new = 0, 'RENAME TABLE `rezerwacje` TO `reservations`', 'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Tabela antiga `kontrakty` -> `contracts` (so renomeia se a nova ainda nao existir)
SET @has_old := (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'kontrakty');
SET @has_new := (SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = 'contracts');
SET @sql := IF(@has_old > 0 AND @has_new = 0, 'RENAME TABLE `kontrakty` TO `contracts`', 'DO 0');
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Tabela `ally`: colunas
ALTER TABLE `ally`
  CHANGE COLUMN IF EXISTS `rezerwacje_czas` `reservation_time` int(11) NOT NULL DEFAULT 3,
  CHANGE COLUMN IF EXISTS `rezerwacje_max` `reservation_max` int(11) NOT NULL DEFAULT 5,
  CHANGE COLUMN IF EXISTS `killed_units_att_rang` `killed_units_att_rank` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `killed_units_def_rang` `killed_units_def_rank` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `killed_units_altogether_rang` `killed_units_altogether_rank` int(11) NOT NULL DEFAULT 0;

-- Tabela `awards`: colunas
ALTER TABLE `awards`
  CHANGE COLUMN IF EXISTS `od_gracza` `from_player` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `do_gracza` `to_player` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `kolor` `color` varchar(15) NOT NULL;

-- Tabela `awards`: renomear indices
ALTER TABLE `awards`
  RENAME INDEX IF EXISTS `od_gracza` TO `from_player`,
  RENAME INDEX IF EXISTS `do_gracza` TO `to_player`;

-- Nova tabela `chat`
CREATE TABLE IF NOT EXISTS `chat` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `message` varchar(200) NOT NULL DEFAULT '',
  `time` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `codigos`
CREATE TABLE IF NOT EXISTS `codigos` (
  `id` int(11) NOT NULL,
  `type` varchar(64) NOT NULL DEFAULT '',
  `code` varchar(64) NOT NULL DEFAULT '',
  `used` char(1) NOT NULL DEFAULT 'N',
  `userid` int(11) NOT NULL DEFAULT 0,
  `used_at` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `contracts`: colunas
ALTER TABLE `contracts`
  CHANGE COLUMN IF EXISTS `od_plemienia` `from_ally` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `do_plemienia` `to_ally` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `typ` `type` varchar(10) NOT NULL;

-- Tabela `decoration`: colunas
ALTER TABLE `decoration`
  CHANGE COLUMN IF EXISTS `typ` `type` varchar(25) NOT NULL,
  CHANGE COLUMN IF EXISTS `typ2` `type2` varchar(10) NOT NULL DEFAULT 'k';

-- Nova tabela `decoration_rings`
CREATE TABLE IF NOT EXISTS `decoration_rings` (
  `id` int(11) NOT NULL,
  `ring` int(11) NOT NULL DEFAULT 1,
  `villages_in_ring` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Nova tabela `descobertas`
CREATE TABLE IF NOT EXISTS `descobertas` (
  `id` int(11) NOT NULL,
  `village` int(11) NOT NULL DEFAULT 0,
  `type` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `village` (`village`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `destory`: colunas
ALTER TABLE `destory`
  CHANGE COLUMN IF EXISTS `trwanie` `duration` int(11) NOT NULL;

-- Tabela `events`: indices em falta
ALTER TABLE `events`
  ADD KEY IF NOT EXISTS `idx_event_type_id` (`event_type`,`event_id`),
  ADD KEY IF NOT EXISTS `idx_events_user_time` (`user_id`,`event_time`),
  ADD KEY IF NOT EXISTS `idx_events_village_time` (`villageid`,`event_time`);

-- Nova tabela `event_barricade_data`
CREATE TABLE IF NOT EXISTS `event_barricade_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `currency` int(11) NOT NULL DEFAULT 0,
  `units_sent` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `unit_skirmisher` int(11) NOT NULL DEFAULT 0,
  `unit_longbow` int(11) NOT NULL DEFAULT 0,
  `unit_bill` int(11) NOT NULL DEFAULT 0,
  `unit_knight` int(11) NOT NULL DEFAULT 0,
  `unit_pike` int(11) NOT NULL DEFAULT 0,
  `granted` tinyint(1) NOT NULL DEFAULT 0,
  `stage` int(11) NOT NULL DEFAULT 1,
  `last_refill` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `event_catapult_data`
CREATE TABLE IF NOT EXISTS `event_catapult_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `energy` int(11) NOT NULL DEFAULT 0,
  `last_energy` int(11) NOT NULL DEFAULT 0,
  `currency` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `destroyed` int(11) NOT NULL DEFAULT 0,
  `shots` int(11) NOT NULL DEFAULT 0,
  `hits` int(11) NOT NULL DEFAULT 0,
  `camps` int(11) NOT NULL DEFAULT 1,
  `map_size` tinyint(4) NOT NULL DEFAULT 5,
  `map_json` mediumtext NOT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `event_cave_data`
CREATE TABLE IF NOT EXISTS `event_cave_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `energy` int(11) NOT NULL DEFAULT 0,
  `last_energy` int(11) NOT NULL DEFAULT 0,
  `health` int(11) NOT NULL DEFAULT 100,
  `last_health` int(11) NOT NULL DEFAULT 0,
  `node` int(11) NOT NULL DEFAULT 0,
  `monster_hp` int(11) NOT NULL DEFAULT 0,
  `rubies` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `done` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `kills` int(11) NOT NULL DEFAULT 0,
  `looted` tinyint(1) NOT NULL DEFAULT 0,
  `best` int(11) NOT NULL DEFAULT 0,
  `path` varchar(120) NOT NULL DEFAULT '',
  `cave_ver` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `event_horse_race`: colunas
ALTER TABLE `event_horse_race`
  ADD COLUMN IF NOT EXISTS `race_cycle` int(11) DEFAULT 0;

-- Nova tabela `event_monster_data`
CREATE TABLE IF NOT EXISTS `event_monster_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `energy` int(11) NOT NULL DEFAULT 0,
  `last_energy` int(11) NOT NULL DEFAULT 0,
  `crystals` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `completed` text NOT NULL,
  `hp` text NOT NULL,
  `equipment` text NOT NULL,
  `mountain` int(11) NOT NULL DEFAULT 1,
  `cleared` tinyint(1) NOT NULL DEFAULT 0,
  `best` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `event_notices`
CREATE TABLE IF NOT EXISTS `event_notices` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `event_key` varchar(20) NOT NULL,
  `phase` varchar(10) NOT NULL,
  `marker` varchar(32) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_event_phase_marker` (`user_id`,`event_key`,`phase`,`marker`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `event_paladin_data`
CREATE TABLE IF NOT EXISTS `event_paladin_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tickets` int(11) NOT NULL DEFAULT 0,
  `last_ticket` int(11) NOT NULL DEFAULT 0,
  `currency` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `matches` int(11) NOT NULL DEFAULT 0,
  `wins` int(11) NOT NULL DEFAULT 0,
  `pass_claimed` text NOT NULL,
  `game_state` mediumtext NOT NULL,
  `last_result` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `event_spring_data`: colunas
ALTER TABLE `event_spring_data`
  ADD COLUMN IF NOT EXISTS `last_point_time` int(11) NOT NULL DEFAULT 0;

-- Nova tabela `event_wheel_data`
CREATE TABLE IF NOT EXISTS `event_wheel_data` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `spins` int(11) NOT NULL DEFAULT 0,
  `last_spin` int(11) NOT NULL DEFAULT 0,
  `activity_count` int(11) NOT NULL DEFAULT 0,
  `last_activity` int(11) NOT NULL DEFAULT 0,
  `faster_animation` tinyint(4) NOT NULL DEFAULT 0,
  `wheel_json` text NOT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `event_winter_data`
CREATE TABLE IF NOT EXISTS `event_winter_data` (
  `user_id` int(11) NOT NULL,
  `points` int(11) DEFAULT 0,
  `opened_boxes` text DEFAULT NULL,
  `last_point_time` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela `favorite`: colunas
ALTER TABLE `favorite`
  CHANGE COLUMN IF EXISTS `gracz` `player` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `wioska` `village` int(11) NOT NULL;

-- Tabela `favorite`: renomear indices
ALTER TABLE `favorite`
  RENAME INDEX IF EXISTS `gracz` TO `player`,
  RENAME INDEX IF EXISTS `wioska` TO `village`;

-- Nova tabela `forum_polls`
CREATE TABLE IF NOT EXISTS `forum_polls` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL DEFAULT '',
  `created_by` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `forum_poll_options`
CREATE TABLE IF NOT EXISTS `forum_poll_options` (
  `id` int(11) NOT NULL,
  `poll_id` int(11) NOT NULL DEFAULT 0,
  `option_text` varchar(255) NOT NULL DEFAULT '',
  PRIMARY KEY (`id`),
  KEY `poll_id` (`poll_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `forum_posts`
CREATE TABLE IF NOT EXISTS `forum_posts` (
  `id` int(11) NOT NULL,
  `thread_id` int(11) NOT NULL DEFAULT 0,
  `author_id` int(11) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `edited_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `thread_id` (`thread_id`),
  KEY `author_id` (`author_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `forum_threads`
CREATE TABLE IF NOT EXISTS `forum_threads` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL DEFAULT '',
  `content` text DEFAULT NULL,
  `author_id` int(11) NOT NULL DEFAULT 0,
  `created_at` int(11) NOT NULL DEFAULT 0,
  `last_post` int(11) NOT NULL DEFAULT 0,
  `last_post_time` int(11) NOT NULL DEFAULT 0,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `is_sticky` tinyint(1) NOT NULL DEFAULT 0,
  `locked` tinyint(1) NOT NULL DEFAULT 0,
  `pinned` tinyint(1) NOT NULL DEFAULT 0,
  `post_count` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `author_id` (`author_id`),
  KEY `last_post` (`last_post`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `friend_invites`: colunas
ALTER TABLE `friend_invites`
  ADD COLUMN IF NOT EXISTS `x` int(11) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `y` int(11) DEFAULT NULL;

-- Tabela `history`: colunas
ALTER TABLE `history`
  CHANGE COLUMN IF EXISTS `graczid` `player_id` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `wioska` `village` int(11) NOT NULL;

-- Tabela `history`: renomear indices
ALTER TABLE `history`
  RENAME INDEX IF EXISTS `graczid` TO `player_id`,
  RENAME INDEX IF EXISTS `wioska` TO `village`;

-- Nova tabela `login_logs`
CREATE TABLE IF NOT EXISTS `login_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `username` varchar(100) NOT NULL DEFAULT '',
  `ip` varchar(45) NOT NULL DEFAULT '',
  `time` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `time` (`time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `mail_arch`
CREATE TABLE IF NOT EXISTS `mail_arch` (
  `id` int(11) NOT NULL,
  `from_id` int(11) NOT NULL DEFAULT 0,
  `from_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `to_id` int(11) NOT NULL DEFAULT 0,
  `to_username` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `subject` varchar(150) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL DEFAULT '',
  `text` text CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `is_read` int(11) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `time` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `from_id` (`from_id`),
  KEY `idx_mail_out_is_archived` (`is_archived`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

-- Nova tabela `mbway_orders`
CREATE TABLE IF NOT EXISTS `mbway_orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `mbway_order_id` varchar(50) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `phone` varchar(20) NOT NULL,
  `package_index` tinyint(3) UNSIGNED NOT NULL,
  `points` int(10) UNSIGNED NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nova tabela `messages`
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int(11) NOT NULL,
  `from_user` int(11) NOT NULL DEFAULT 0,
  `to_user` int(11) NOT NULL DEFAULT 0,
  `subject` varchar(150) NOT NULL DEFAULT '',
  `message` text NOT NULL,
  `time` int(11) NOT NULL DEFAULT 0,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `type` varchar(10) NOT NULL DEFAULT 'in',
  PRIMARY KEY (`id`),
  KEY `to_user` (`to_user`),
  KEY `from_user` (`from_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `movements`: indices em falta
ALTER TABLE `movements`
  ADD KEY IF NOT EXISTS `idx_movements_to_village_end` (`send_to_village`,`end_time`),
  ADD KEY IF NOT EXISTS `idx_movements_to_village_time` (`to_village`,`end_time`);

-- Tabela `players`: colunas
ALTER TABLE `players`
  CHANGE COLUMN IF EXISTS `ilosc` `amount` int(11) NOT NULL;

-- Nova tabela `player_history`
CREATE TABLE IF NOT EXISTS `player_history` (
  `id` int(11) NOT NULL,
  `player_id` int(11) NOT NULL DEFAULT 0,
  `date` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `player_id` (`player_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `player_inventory`: colunas
ALTER TABLE `player_inventory`
  ADD COLUMN IF NOT EXISTS `is_new` tinyint(1) NOT NULL DEFAULT 0;

-- Tabela `premium_recruitment`: colunas
ALTER TABLE `premium_recruitment`
  ADD COLUMN IF NOT EXISTS `updated_at` datetime DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `template_name` varchar(50) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `target_levels` text DEFAULT NULL;

-- Tabela `recruit`: indices em falta
ALTER TABLE `recruit`
  ADD KEY IF NOT EXISTS `idx_recruit_time_finished` (`time_finished`);

-- Nova tabela `recruit_templates`
CREATE TABLE IF NOT EXISTS `recruit_templates` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 0,
  `name` varchar(100) NOT NULL DEFAULT '',
  `template_data` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela `reports`: colunas
ALTER TABLE `reports`
  CHANGE COLUMN IF EXISTS `sorowce_poz` `resources` varchar(100) NOT NULL,
  CHANGE COLUMN IF EXISTS `budynki` `buildings` varchar(300) NOT NULL,
  CHANGE COLUMN IF EXISTS `att_pala_item` `att_paladin_item` varchar(55) NOT NULL,
  CHANGE COLUMN IF EXISTS `def_pala_item` `def_paladin_item` varchar(55) NOT NULL,
  CHANGE COLUMN IF EXISTS `att_pala_name` `att_paladin_name` varchar(35) NOT NULL,
  CHANGE COLUMN IF EXISTS `def_pala_name` `def_paladin_name` varchar(35) NOT NULL,
  CHANGE COLUMN IF EXISTS `pala_find_item` `paladin_find_item` varchar(55) NOT NULL,
  CHANGE COLUMN IF EXISTS `bonus_noc` `night_bonus` int(11) NOT NULL DEFAULT 0;

-- Tabela `reports`: indices em falta
ALTER TABLE `reports`
  ADD KEY IF NOT EXISTS `idx_reports_user_group` (`receiver_userid`,`in_group`,`id`),
  ADD KEY IF NOT EXISTS `idx_reports_user_new` (`receiver_userid`,`is_new`),
  ADD KEY IF NOT EXISTS `idx_reports_time` (`time`);

-- Tabela `research`: colunas
ALTER TABLE `research`
  CHANGE COLUMN IF EXISTS `trwanie` `duration` int(11) NOT NULL;

-- Tabela `research`: indices em falta
ALTER TABLE `research`
  ADD KEY IF NOT EXISTS `idx_research_end_time` (`end_time`);

-- Tabela `reservations`: colunas
ALTER TABLE `reservations`
  CHANGE COLUMN IF EXISTS `do_wioski` `to_village` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `od_gracza` `from_player` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `od_plemienia` `from_ally` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `koniec` `end_time` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `od_gname` `from_name` varchar(100) NOT NULL,
  CHANGE COLUMN IF EXISTS `end` `end_time` int(11) NOT NULL;

-- Tabela `sessions`: colunas
ALTER TABLE `sessions`
  ADD COLUMN IF NOT EXISTS `expires_at` int(11) NOT NULL DEFAULT 0;

-- Nova tabela `share_internet`
CREATE TABLE IF NOT EXISTS `share_internet` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `shared_user_id` int(11) NOT NULL,
  `created_at` int(11) NOT NULL,
  `removed_at` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_share` (`user_id`,`shared_user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Nova tabela `sleep_mode`
CREATE TABLE IF NOT EXISTS `sleep_mode` (
  `user_id` int(11) NOT NULL,
  `hours_left` int(11) NOT NULL DEFAULT 0,
  `last_used` int(11) NOT NULL DEFAULT 0,
  `started_at` int(11) NOT NULL DEFAULT 0,
  `ends_at` int(11) NOT NULL DEFAULT 0,
  `used_total` int(11) NOT NULL DEFAULT 0,
  `last_used_seconds` int(11) NOT NULL DEFAULT 0,
  `last_balance` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

-- Tabela `support`: indices em falta
ALTER TABLE `support`
  ADD KEY IF NOT EXISTS `idx_support_uid` (`uid`,`id`);

-- Tabela `support_post`: indices em falta
ALTER TABLE `support_post`
  ADD KEY IF NOT EXISTS `idx_support_post_ticket` (`id_ticket`);

-- Tabela `topics`: colunas
ALTER TABLE `topics`
  CHANGE COLUMN IF EXISTS `nazwa` `name` text NOT NULL,
  CHANGE COLUMN IF EXISTS `typ` `type` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `graczid` `player_id` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `odpowiedzi` `replies` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `pierwszy_post_id` `first_post_id` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `czas_ut` `created_at` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `gracznazwa` `player_name` text NOT NULL,
  CHANGE COLUMN IF EXISTS `show_wyn` `show_results` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `odp` `answer` text NOT NULL,
  CHANGE COLUMN IF EXISTS `wyn` `results` text NOT NULL;

-- Tabela `unit_place`: colunas
ALTER TABLE `unit_place`
  CHANGE COLUMN IF EXISTS `unit_mnich` `unit_monk` int(11) DEFAULT 0;

-- Tabela `users`: colunas
ALTER TABLE `users`
  CHANGE COLUMN IF EXISTS `powod_banu` `ban_reason` text NOT NULL,
  CHANGE COLUMN IF EXISTS `poczatek_banu` `ban_start` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `koniec_banu` `ban_end_time` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `nr_banu` `ban_number` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `ally_titel` `ally_title` varchar(200) NOT NULL,
  CHANGE COLUMN IF EXISTS `rang` `rank` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `aktu_vpage` `current_page` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `monety` `coins` bigint(20) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zlupione_sur` `looted_resources` bigint(20) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `sfarmione_wioski` `farmed_villages` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zniszczone_bud` `destroyed_buildings` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zniszczone_mury` `destroyed_walls` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zab_szlachta` `killed_nobles` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zniszczone_armie` `destroyed_armies` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `a_oferty` `offers` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `dni_w_plemieniu` `days_in_ally` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `podbicie_siebie` `conquered_self` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `pech_szlachta` `noble_bad_luck` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `rycek_all_items` `knight_all_items` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `pok_ownunits` `own_units_lost` bigint(20) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zab_jed_wwsp` `killed_units_support` bigint(20) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `wspieranie_inngr` `support_other_players` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `zabite_jednostki` `killed_units` bigint(20) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `udane_rezerwacje` `successful_reservations` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `razy_rozp_nwg` `game_starts` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `day_zlupione_sur` `daily_looted_resources` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `day_sfarmione_wioski` `daily_farmed_villages` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `day_pok_att` `daily_killed_att` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `day_pok_def` `daily_killed_def` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `day_podbicia` `daily_conquests` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `levele_odzanczen` `award_levels` longtext NOT NULL,
  CHANGE COLUMN IF EXISTS `pala_name` `paladin_name` varchar(35) NOT NULL DEFAULT 'Paladino',
  CHANGE COLUMN IF EXISTS `pala_train` `paladin_train` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `pala_items` `paladin_items` varchar(500) NOT NULL,
  CHANGE COLUMN IF EXISTS `pala_vill` `paladin_village` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `pala_to_next_item` `paladin_to_next_item` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `pala_aktu_item` `paladin_current_item` varchar(55) NOT NULL,
  CHANGE COLUMN IF EXISTS `dzienne_odznaczenia` `daily_awards` longtext NOT NULL,
  CHANGE COLUMN IF EXISTS `rezerwacje_nstr` `reservation_limit` int(11) NOT NULL DEFAULT 10,
  CHANGE COLUMN IF EXISTS `szcz_szlachta` `noble_good_luck` int(11) NOT NULL DEFAULT 0,
  CHANGE COLUMN IF EXISTS `award_rang` `award_rank` int(11) NOT NULL DEFAULT 1,
  CHANGE COLUMN IF EXISTS `aktu_group` `current_group` varchar(75) NOT NULL DEFAULT 'all',
  CHANGE COLUMN IF EXISTS `hide_own_wtwaw` `hide_own_ranking` int(11) NOT NULL DEFAULT 1,
  ADD COLUMN IF NOT EXISTS `player_colors` text DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `email_attack_alerts` tinyint(1) NOT NULL DEFAULT 1;

-- Tabela `users`: renomear indices
ALTER TABLE `users`
  RENAME INDEX IF EXISTS `rang` TO `rank`;

-- Tabela `users`: indices em falta
ALTER TABLE `users`
  ADD KEY IF NOT EXISTS `idx_users_points` (`points`),
  ADD KEY IF NOT EXISTS `idx_points` (`points`);

-- Tabela `villages`: colunas
ALTER TABLE `villages`
  CHANGE COLUMN IF EXISTS `last_prod_aktu` `last_prod_time` int(11) NOT NULL,
  CHANGE COLUMN IF EXISTS `unit_mnich_tec_level` `unit_monk_tec_level` int(11) DEFAULT 1 COMMENT 'Pesquisa',
  CHANGE COLUMN IF EXISTS `all_unit_mnich` `all_unit_monk` int(11) DEFAULT 0 COMMENT 'ocupado na aldeia	',
  CHANGE COLUMN IF EXISTS `agreement_aktu` `agreement_current` int(11) NOT NULL;

-- Tabela `villages`: indices em falta
ALTER TABLE `villages`
  ADD KEY IF NOT EXISTS `idx_userid_points` (`userid`,`points`);

-- Nova tabela `village_history`
CREATE TABLE IF NOT EXISTS `village_history` (
  `id` int(11) NOT NULL,
  `village_id` int(11) NOT NULL DEFAULT 0,
  `date` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `village_id` (`village_id`),
  KEY `date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Nova tabela `village_rings`
CREATE TABLE IF NOT EXISTS `village_rings` (
  `ring` int(11) NOT NULL DEFAULT 1,
  `villages_in_ring` int(11) NOT NULL DEFAULT 0,
  `village_total` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`ring`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- Nova tabela `weekly_top_rewards`
CREATE TABLE IF NOT EXISTS `weekly_top_rewards` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `week` varchar(8) NOT NULL,
  `category` varchar(20) NOT NULL,
  `rank_position` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_week_category` (`user_id`,`week`,`category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `chat` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `codigos` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `decoration_rings` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `descobertas` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_barricade_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_catapult_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_cave_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_monster_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_notices` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_paladin_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `event_wheel_data` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `forum_polls` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `forum_poll_options` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `forum_posts` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `forum_threads` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `login_logs` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `mail_arch` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `mbway_orders` MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
ALTER TABLE `messages` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `player_history` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `recruit_templates` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `share_internet` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `village_history` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
ALTER TABLE `weekly_top_rewards` MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

-- Fim da atualizacao (mundo (repetir em cada lan_X))
