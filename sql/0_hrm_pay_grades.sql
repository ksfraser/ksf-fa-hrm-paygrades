-- ksf_FA_HRM_PayGrades: salary bands keyed to CodeMaster pay grade codes
--
-- Grade code definitions live in ksf_FA_CodeMaster (0_ksf_code_master,
-- code_type = 'hrm.pay_grade'). This table adds salary band data
-- (min_salary, max_salary, pay_frequency) on top of each code.

CREATE TABLE IF NOT EXISTS `0_hrm_pay_grades` (
  `id`          INT(11) NOT NULL AUTO_INCREMENT,
  `grade_code`  VARCHAR(20)  NOT NULL DEFAULT '' COMMENT 'Ref code to 0_ksf_code_master.code_value where code_type = ''hrm.pay_grade''',
  `min_salary`  DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Minimum annual salary for this grade',
  `max_salary`  DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT 'Maximum annual salary for this grade',
  `pay_frequency` VARCHAR(20) NOT NULL DEFAULT 'Monthly' COMMENT 'Monthly|BiWeekly|Weekly|Hourly|Annually',
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_grade_code` (`grade_code`),
  KEY `idx_min_salary` (`min_salary`),
  KEY `idx_max_salary` (`max_salary`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
