<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Service;
use Ksfraser\FrontAccounting\HRM\PayGrades\DTO\PayGradeDTO;
use Ksfraser\FrontAccounting\HRM\PayGrades\Repository\PayGradeRepository;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
final class PayGradeService {
    private $repo;
    public function __construct(?PayGradeRepository $repo = null) { $this->repo = $repo ?? new PayGradeRepository(); }
    public function resolveById(int $id, ?RelatedRecordDto $dto = null): array {
        $row = $this->repo->findById($id);
        if ($row === null) {
            return array('dto' => new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null), 'fields' => $this->fieldMap(), 'labels' => $this->labelMap(), 'url' => '#', 'label' => _('Grade #') . (string) $id);
        }
        $g = PayGradeDTO::fromArray($row);
        $dto = $dto ?? new RelatedRecordDto('pay_grade', (string) $g->id, 'pay_grade', (string) $g->id, null);
        return array('dto' => $dto, 'fields' => array('gradeCode' => $g->gradeCode, 'gradeName' => $g->gradeName, 'minSalary' => $g->minSalary, 'maxSalary' => $g->maxSalary, 'payFrequency' => $g->payFrequency), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_HRM_PayGrades/pages/pay_grade_form.php?action=edit&grade_id=' . $g->id, 'label' => $g->getDisplayLabel());
    }
    public function listAll(): array {
        $rows = $this->repo->findAll();
        $results = array();
        foreach ($rows as $row) {
            $g = PayGradeDTO::fromArray($row);
            $results[] = array('id' => $g->id, 'dto' => new RelatedRecordDto('pay_grade', (string) $g->id, 'pay_grade', (string) $g->id, null), 'fields' => array('gradeCode' => $g->gradeCode, 'gradeName' => $g->gradeName, 'minSalary' => $g->minSalary, 'maxSalary' => $g->maxSalary, 'payFrequency' => $g->payFrequency), 'labels' => $this->labelMap(), 'url' => '/modules/ksf_FA_HRM_PayGrades/pages/pay_grade_form.php?action=edit&grade_id=' . $g->id, 'label' => $g->getDisplayLabel());
        }
        return $results;
    }
    public function fieldMap(): array { return $this->labelMap(); }
    public function labelMap(): array {
        return array('gradeCode' => _('Grade Code'), 'gradeName' => _('Grade Name'), 'minSalary' => _('Min Salary'), 'maxSalary' => _('Max Salary'), 'payFrequency' => _('Pay Frequency'));
    }
}
