-- Minimal schema & data for the assessment
-- NOTE: Adjust table options/engine/charset as needed.
CREATE TABLE IF NOT EXISTS `user` (
                                      `id` int PRIMARY KEY AUTO_INCREMENT,
                                      `username` varchar(64) NULL,
                                      `password` varchar(255) NULL,
    `auth_key` varchar(64) NULL,
    `is_admin` tinyint(1) DEFAULT 0
    );

CREATE TABLE IF NOT EXISTS `plan` (
                                      `id` int PRIMARY KEY AUTO_INCREMENT,
                                      `name` varchar(64) NOT NULL,
    `price` decimal(10,2) NOT NULL DEFAULT 0.00
    );

INSERT INTO `plan` (`name`, `price`) VALUES
                                         ('Basic', 9.99),
                                         ('Pro', 19.99),
                                         ('Enterprise', 99.00);

INSERT INTO `user` (`username`, `password`, `is_admin`) VALUES
                                                ('alice', 'alice123', 0), ('bob', 'bob123', 1), ('charlie', 'charlie123', 0);

-- You will run the migration to create `subscription`
-- Below are optional seed rows; if table exists manually insert:
-- INSERT INTO `subscription`(...) VALUES (...);
INSERT INTO `subscription` (`user_id`, `plan_id`, `status`, `type`, `trial_end_at`, `started_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'active', 'paid', NULL, '2023-01-01 10:00:00', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(1, 2, 'active', 'trial', '2026-02-10 15:10:00', '2026-02-03 15:10:00', UNIX_TIMESTAMP(), UNIX_TIMESTAMP()),
(3, 1, 'active', 'trial', '2023-01-08 10:00:00', '2023-01-01 10:00:00', UNIX_TIMESTAMP(), UNIX_TIMESTAMP());
