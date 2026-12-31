<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayGrades\Repository\PayGradeRepository;
use Ksfraser\FrontAccounting\HRM\PayGrades\Service\PayGradeService;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;
class PayGradeServiceTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    private function bandRow($id = 1, $code = 'P1', $name = 'Grade 1') {
        return ['id' => $id, 'grade_code' => $code, 'grade_name' => $name, 'min_salary' => '50000',
            'max_salary' => '70000', 'pay_frequency' => 'Monthly', 'description' => 'Entry'];
    }
    public function testResolveByGradeCodeDefaults(): void {
        \DbStub::setRows([$this->bandRow(1, 'P1', 'Grade 1')]);
        $service = new PayGradeService();
        $result = $service->resolveByGradeCode('P1');
        $this->assertSame('P1', $result['fields']['code']);
        $this->assertSame('P1', $result['fields']['name']);
        $this->assertSame('', $result['fields']['description']);
        $this->assertSame('50000', $result['fields']['minSalary']);
        $this->assertSame('70000', $result['fields']['maxSalary']);
        $this->assertSame('Monthly', $result['fields']['payFrequency']);
        $this->assertSame('P1', $result['label']);
        $this->assertSame('/modules/ksf_FA_HRM_PayGrades/pages/pay_grade_form.php?action=edit&grade_code=P1', $result['url']);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('P1', $result['dto']->rhsId);
        $this->assertSame('P1', $result['salaryBand']['grade_code']);
        $this->assertSame('Grade 1', $result['salaryBand']['grade_name']);
    }
    public function testResolveByGradeCodeWithCodeResult(): void {
        \DbStub::setRows([$this->bandRow(1, 'P1', 'Grade 1')]);
        $service = new PayGradeService();
        $result = $service->resolveByGradeCode('P1', ['fields' => ['name' => 'Executive Grade', 'description' => 'Exec', 'usage_instructions' => 'Use me']]);
        $this->assertSame('Executive Grade', $result['fields']['name']);
        $this->assertSame('Exec', $result['fields']['description']);
        $this->assertSame('Use me', $result['fields']['usage_instructions']);
        $this->assertSame('Executive Grade', $result['label']);
    }
    public function testResolveByGradeCodeNoBand(): void {
        \DbStub::setRows([]);
        $service = new PayGradeService();
        $result = $service->resolveByGradeCode('MISSING');
        $this->assertSame('0', $result['fields']['minSalary']);
        $this->assertSame('0', $result['fields']['maxSalary']);
        $this->assertSame('Monthly', $result['fields']['payFrequency']);
        $this->assertSame('MISSING', $result['label']);
    }
    public function testResolveByIdFound(): void {
        \DbStub::setRows([$this->bandRow(3, 'P3', 'Grade 3'), $this->bandRow(3, 'P3', 'Grade 3')]);
        $service = new PayGradeService();
        $result = $service->resolveById(3);
        $this->assertSame('P3', $result['fields']['name']);
        $this->assertSame('P3', $result['fields']['code']);
        $this->assertSame('P3', $result['label']);
    }
    public function testResolveByIdNotFound(): void {
        \DbStub::setRows([]);
        $service = new PayGradeService();
        $result = $service->resolveById(99);
        $this->assertSame('Grade not found', $result['label']);
        $this->assertSame('#', $result['url']);
        $this->assertInstanceOf(RelatedRecordDto::class, $result['dto']);
        $this->assertSame('0', $result['dto']->rhsId);
    }
    public function testListAll(): void {
        \DbStub::setRows([$this->bandRow(1, 'P1', 'Grade 1'), $this->bandRow(2, 'P2', 'Grade 2')]);
        $service = new PayGradeService();
        $results = $service->listAll();
        $this->assertCount(2, $results);
        $this->assertSame(1, $results[0]['id']);
        $this->assertSame('P1', $results[0]['fields']['code']);
        $this->assertSame(2, $results[1]['id']);
        $this->assertSame('P2', $results[1]['fields']['code']);
        $this->assertInstanceOf(RelatedRecordDto::class, $results[0]['dto']);
    }
    public function testListAllEmpty(): void {
        \DbStub::setRows([]);
        $service = new PayGradeService();
        $this->assertSame([], $service->listAll());
    }
    public function testFieldMapEqualsLabelMap(): void {
        $service = new PayGradeService();
        $this->assertSame($service->labelMap(), $service->fieldMap());
    }
    public function testLabelMapKeysAndValues(): void {
        $service = new PayGradeService();
        $this->assertSame([
            'code' => 'Grade Code',
            'name' => 'Grade Name',
            'description' => 'Description',
            'usage_instructions' => 'Usage Instructions',
            'minSalary' => 'Min Salary',
            'maxSalary' => 'Max Salary',
            'payFrequency' => 'Pay Frequency',
        ], $service->labelMap());
    }
}
