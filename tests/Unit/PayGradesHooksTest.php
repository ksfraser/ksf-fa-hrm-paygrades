<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Tests\Unit;
use ksfraser\RelatedTo\DTO\RelatedRecordDto;
use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../../hooks.php';
class PayGradesHooksTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    private function hooks(): \hooks_ksf_FA_HRM_PayGrades {
        return new \hooks_ksf_FA_HRM_PayGrades();
    }
    public function testRespondersConstant(): void {
        $responders = \hooks_ksf_FA_HRM_PayGrades::RESPONDERS;
        $this->assertTrue(in_array('RELATED_TO_FIELDS', $responders, true));
        $this->assertTrue(in_array('PAYGRADE_RESOLVE', $responders, true));
        $this->assertTrue(in_array('PAYGRADE_FIELDS', $responders, true));
    }
    public function testRelatedToFieldsPayGradeType(): void {
        $data = ['module' => 'ksf_FA_HRM_PayGrades', 'type' => 'pay_grade', 'fields' => []];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertSame('Grade Code', $data['fields']['code']);
        $this->assertSame('Min Salary', $data['fields']['minSalary']);
        $this->assertSame('Pay Frequency', $data['fields']['payFrequency']);
    }
    public function testRelatedToFieldsNonPayGradeTypeNoOp(): void {
        $data = ['module' => 'x', 'type' => 'payroll', 'fields' => ['a' => 1]];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertSame(['a' => 1], $data['fields']);
    }
    public function testRelatedToFieldsMissingModuleError(): void {
        $data = ['type' => 'pay_grade'];
        $this->hooks()->RELATED_TO_FIELDS($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPaygradeResolveUsesCodeMasterResult(): void {
        \DbStub::setRows([['id' => 1, 'grade_code' => '5', 'grade_name' => '5', 'min_salary' => '50000', 'max_salary' => '70000', 'pay_frequency' => 'Monthly', 'description' => '']]);
        \DbStub::$hookResult = ['fields' => ['name' => 'Executive Grade', 'description' => 'Exec', 'usage_instructions' => 'Use']];
        $dto = new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null);
        $data = ['grade_id' => '5', 'dto' => $dto];
        $this->hooks()->PAYGRADE_RESOLVE($data);
        $this->assertArrayHasKey('result', $data);
        $this->assertSame('Executive Grade', $data['result']['fields']['name']);
        $this->assertSame('Exec', $data['result']['fields']['description']);
        $this->assertSame('Executive Grade', $data['result']['label']);
        $this->assertCount(1, \DbStub::$hookCalls);
        $this->assertSame('ksf_FA_CodeMaster', \DbStub::$hookCalls[0][0]);
        $this->assertSame('CODEMASTER_RESOLVE', \DbStub::$hookCalls[0][1]);
        \DbStub::$hookResult = null;
    }
    public function testPaygradeResolveDefaultsWhenCodeMasterSilent(): void {
        \DbStub::setRows([['id' => 1, 'grade_code' => '5', 'grade_name' => '5', 'min_salary' => '50000', 'max_salary' => '70000', 'pay_frequency' => 'Monthly', 'description' => '']]);
        $dto = new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null);
        $data = ['grade_id' => '5', 'dto' => $dto];
        $this->hooks()->PAYGRADE_RESOLVE($data);
        $this->assertArrayHasKey('result', $data);
        $this->assertSame('5', $data['result']['fields']['name']);
        $this->assertSame('5', $data['result']['label']);
    }
    public function testPaygradeResolveMissingGradeIdError(): void {
        $data = ['dto' => new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null)];
        $this->hooks()->PAYGRADE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPaygradeResolveMissingDtoError(): void {
        $data = ['grade_id' => 'PG1'];
        $this->hooks()->PAYGRADE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPaygradeResolveNonNumericGradeIdError(): void {
        $data = ['grade_id' => 'abc', 'dto' => new RelatedRecordDto('pay_grade', '0', 'pay_grade', '0', null)];
        $this->hooks()->PAYGRADE_RESOLVE($data);
        $this->assertArrayHasKey('error', $data);
    }
    public function testPaygradeFields(): void {
        $data = ['fields' => []];
        $this->hooks()->PAYGRADE_FIELDS($data);
        $this->assertSame('Grade Code', $data['fields']['code']);
        $this->assertSame('Pay Frequency', $data['fields']['payFrequency']);
    }
}
