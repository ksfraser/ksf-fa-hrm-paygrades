<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\DTO;
/**
 * @BABOK Related: BR-PG-001
 * @BABOK Related: BR-PG-002
 */
final class PayGradeDTO {
    public $id;
    public $gradeCode;
    public $gradeName;
    public $minSalary;
    public $maxSalary;
    public $payFrequency;
    public $description;
    public $createdAt;
    /**
     * @BABOK Related: BR-PG-001
     */
    public function __construct(int $id, string $gradeCode = '', string $gradeName = '', string $minSalary = '0', string $maxSalary = '0', string $payFrequency = 'Monthly', string $description = '', string $createdAt = '') {
        $this->id = $id; $this->gradeCode = $gradeCode; $this->gradeName = $gradeName; $this->minSalary = $minSalary;
        $this->maxSalary = $maxSalary; $this->payFrequency = $payFrequency; $this->description = $description; $this->createdAt = $createdAt;
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function getDisplayLabel(): string {
        $parts = array();
        if ($this->gradeCode !== '') { $parts[] = $this->gradeCode; }
        if ($this->gradeName !== '') { $parts[] = $this->gradeName; }
        return $parts === [] ? _('Grade #') . (string) $this->id : implode(' — ', $parts);
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public function toArray(): array {
        return array('id' => $this->id, 'grade_code' => $this->gradeCode, 'grade_name' => $this->gradeName, 'min_salary' => $this->minSalary, 'max_salary' => $this->maxSalary, 'pay_frequency' => $this->payFrequency, 'description' => $this->description, 'created_at' => $this->createdAt);
    }
    /**
     * @BABOK Related: BR-PG-001
     */
    public static function fromArray(array $data): self {
        return new self((int) ($data['id'] ?? 0), (string) ($data['grade_code'] ?? ''), (string) ($data['grade_name'] ?? ''), (string) ($data['min_salary'] ?? '0'), (string) ($data['max_salary'] ?? '0'), (string) ($data['pay_frequency'] ?? 'Monthly'), (string) ($data['description'] ?? ''), (string) ($data['created_at'] ?? ''));
    }
}
