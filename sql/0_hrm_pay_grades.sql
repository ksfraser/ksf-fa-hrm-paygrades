-- ksf_FA_HRM_PayGrades: salary grade master table

CREATE TABLE IF NOT EXISTS `0_hrm_pay_grades` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `grade_code`  VARCHAR(20)  NOT NULL DEFAULT '' COMMENT 'Ref code used for cross-referencing (e.g., S5, M3, E1)',
  `grade_name`  VARCHAR(100) NOT NULL DEFAULT '' COMMENT 'Human-readable grade name',
  `min_salary`  DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Minimum annual salary for this grade',
  `max_salary`  DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Maximum annual salary for this grade',
  `pay_frequency` VARCHAR(20) NOT NULL DEFAULT 'Monthly' COMMENT 'Monthly|BiWeekly|Weekly|Hourly|Annually',
  `description` TEXT,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_grade_code` (`grade_code`),
  KEY `idx_min_salary` (`min_salary`),
  KEY `idx_max_salary` (`max_salary`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
