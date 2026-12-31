<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Service;
use Ksfraser\FrontAccounting\HRM\PayGrades\Repository\PayGradeRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
/**
 * @BABOK Related: BR-PG-001
 * @BABOK Related: BR-PG-002
 * @BABOK Related: BR-PG-003
 */
final class PayGradeService {
    private $repo;
    /**
     * @BABOK Related: BR-PG-001
     */
    public function __construct(?PayGradeRepository $repo = null) { $this->repo = $repo ?? new PayGradeRepository(); }
    /**
     * @BABOK Related: BR-PG-001
     * @BABOK Related: BR-PG-002
     * @BABOK Related: BR-PG-003
     */
    public function resolveByGradeCode(string $gradeCode, array $codeResult = null, ?RelatedRecordDto $dto = null): array {
        // Get salary band data from this module's table
        $band = $this->repo->findByCode($gradeCode);
        // Build the display label from CodeMaster result if available
        $label = $gradeCode;
        $fields = array(
            'code' => $gradeCode,
            'name' => $gradeCode,
            'description' => '',
            'usage_instructions' => '',
            'minSalary' => $band !== null ? (string) ($band['min_salary'] ?? '0') : '0',
            'maxSalary' => $band !== null ? (string) ($band['max_salary'] ?? '0') : '0',
            'payFrequency' => $band !== null ? (string) ($band['pay_frequency'] ?? 'Monthly') : 'Monthly',
        );
        $labels = array(
            'code' => _('Grade Code'),
            'name' => _('Grade Name'),
            'description' => _('Description'),
            'usage_instructions' => _('Usage Instructions'),
            'minSalary' => _('Min Salary'),
            'maxSalary' => _('Max Salary'),
            'payFrequency' => _('Pay Frequency'),
        );
        // Override with CodeMaster data if available
        if ($codeResult !== null && is_array($codeResult) && isset($codeResult['fields'])) {
            $cf = $codeResult['fields'];
            $fields['name'] = $cf['name'] ?? $fields['name'];
            $fields['description'] = $cf['description'] ?? $fields['description'];
            $fields['usage_instructions'] = $cf['usage_instructions'] ?? $fields['usage_instructions'];
            $label = $cf['name'] ?? $label;
        }
        $dto = $dto ?? new RelatedRecordDto('pay_grade', $gradeCode, 'pay_grade', $gradeCode, null);
        return array(
            'dto'    => $dto,
            'fields' => $fields,
            'labels' => $labels,
            'url'    => '/modules/ksf_FA_HRM_PayGrades/pages/pay_grade_form.php?action=edit&grade_code=' . urlencode($gradeCode),
            'label'  => $label,
            'salaryBand' => $band,
        );
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        // Backward compatibility: resolve by internal id from salary band table
        $band = $this->repo->findById($id);
        if ($band === null) {
            return array('dto' => new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Grade not found'));
        }
        return $this->resolveByGradeCode((string) ($band['grade_code'] ?? ''), null, $dto);
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function listAll(): array {
        $bands = $this->repo->findAll();
        $results = array();
        foreach ($bands as $band) {
            $gradeCode = (string) ($band['grade_code'] ?? '');
            $resolved = $this->resolveByGradeCode($gradeCode, null);
            $results[] = array(
                'id'    => (int) ($band['id'] ?? 0),
                'dto'   => $resolved['dto'],
                'fields' => $resolved['fields'],
                'labels' => $resolved['labels'],
                'url'    => $resolved['url'],
                'label'  => $resolved['label'],
                'salaryBand' => $band,
            );
        }
        return $results;
    }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function fieldMap(): array { return $this->labelMap(); }
    /**
     * @BABOK Related: BR-PG-002
     */
    public function labelMap(): array {
        return array(
            'code' => _('Grade Code'),
            'name' => _('Grade Name'),
            'description' => _('Description'),
            'usage_instructions' => _('Usage Instructions'),
            'minSalary' => _('Min Salary'),
            'maxSalary' => _('Max Salary'),
            'payFrequency' => _('Pay Frequency'),
        );
    }
}
