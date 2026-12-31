<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Repository;
/**
 * @BABOK Related: BR-PG-001
 */
final class PayGradeRepository {
    private string $table = 'hrm_pay_grades';
    /**
     * @BABOK Related: BR-PG-001
     */
    public function findAll(): array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return array(); }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " ORDER BY grade_code ASC";
        $result = db_query($sql, 'Could not load pay grades');
        if ($result === false) { return array(); }
        $rows = array();
        while (($row = db_fetch_assoc($result)) !== false && $row !== null) { $rows[] = $row; }
        return $rows;
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function findById(int $id): ?array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return null; }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " WHERE id = " . (int) $id;
        $result = db_query($sql, 'Could not load pay grade');
        if ($result === false) { return null; }
        $row = db_fetch_assoc($result);
        return $row === false ? null : $row;
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function findByCode(string $code): ?array {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return null; }
        $sql = "SELECT * FROM " . TB_PREF . $this->table . " WHERE grade_code = " . $this->escape($code);
        $result = db_query($sql, 'Could not load pay grade by code');
        if ($result === false) { return null; }
        $row = db_fetch_assoc($result);
        return $row === false ? null : $row;
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function save(array $data): int {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return 0; }
        $sql = "INSERT INTO " . TB_PREF . $this->table . " (
                grade_code, grade_name, min_salary, max_salary, pay_frequency, description)
            VALUES ("
            . $this->escape($data['grade_code'] ?? '') . ", "
            . $this->escape($data['grade_name'] ?? '') . ", "
            . $this->escape($data['min_salary'] ?? '0') . ", "
            . $this->escape($data['max_salary'] ?? '0') . ", "
            . $this->escape($data['pay_frequency'] ?? 'Monthly') . ", "
            . $this->escape($data['description'] ?? '') . ")";
        db_query($sql, 'Could not save pay grade');
        return db_insert_id();
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function update(int $id, array $data): void {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return; }
        $sets = [];
        foreach (['grade_code', 'grade_name', 'min_salary', 'max_salary', 'pay_frequency', 'description'] as $col) {
            if (array_key_exists($col, $data)) { $sets[] = "$col = " . $this->escape($data[$col]); }
        }
        if (empty($sets)) { return; }
        $sql = "UPDATE " . TB_PREF . $this->table . " SET " . implode(', ', $sets) . " WHERE id = " . (int) $id;
        db_query($sql, 'Could not update pay grade');
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function delete(int $id): void {
        if (!function_exists('db_query') || !defined('TB_PREF')) { return; }
        $sql = "DELETE FROM " . TB_PREF . $this->table . " WHERE id = " . (int) $id;
        db_query($sql, 'Could not delete pay grade');
    }
    private function escape($value): string {
        return function_exists('db_escape') ? db_escape($value) : addslashes((string) $value);
    }
}
