<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayGrades\Repository\PayGradeRepository;
use PHPUnit\Framework\TestCase;
class PayGradeRepositoryTest extends TestCase {
    protected function setUp(): void { \DbStub::reset(); }
    public function testFindAllReturnsRows(): void {
        \DbStub::setRows([[
            'id' => 1, 'grade_code' => 'P1', 'grade_name' => 'Grade 1', 'min_salary' => '50000',
            'max_salary' => '70000', 'pay_frequency' => 'Monthly', 'description' => 'Entry grade',
        ]]);
        $repo = new PayGradeRepository();
        $rows = $repo->findAll();
        $this->assertCount(1, $rows);
        $this->assertSame('P1', $rows[0]['grade_code']);
        $this->assertStringContainsString('hrm_pay_grades', \DbStub::$lastSql);
    }
    public function testFindAllDbFailureReturnsEmpty(): void {
        \DbStub::$queryResult = false;
        $repo = new PayGradeRepository();
        $this->assertSame([], $repo->findAll());
    }
    public function testFindByIdReturnsRow(): void {
        \DbStub::setRows([['id' => 3, 'grade_code' => 'P3', 'grade_name' => 'Grade 3', 'min_salary' => '90000', 'max_salary' => '120000', 'pay_frequency' => 'Monthly', 'description' => '']]);
        $repo = new PayGradeRepository();
        $row = $repo->findById(3);
        $this->assertSame(3, $row['id']);
        $this->assertSame('P3', $row['grade_code']);
        $this->assertStringContainsString('WHERE id = 3', \DbStub::$lastSql);
    }
    public function testFindByIdNotFoundReturnsNull(): void {
        \DbStub::setRows([]);
        $repo = new PayGradeRepository();
        $this->assertNull($repo->findById(99));
    }
    public function testFindByCodeReturnsRow(): void {
        \DbStub::setRows([['id' => 2, 'grade_code' => 'P2', 'grade_name' => 'Grade 2', 'min_salary' => '60000', 'max_salary' => '80000', 'pay_frequency' => 'Monthly', 'description' => '']]);
        $repo = new PayGradeRepository();
        $row = $repo->findByCode('P2');
        $this->assertSame('P2', $row['grade_code']);
        $this->assertStringContainsString("WHERE grade_code = ", \DbStub::$lastSql);
    }
    public function testFindByCodeNotFoundReturnsNull(): void {
        \DbStub::setRows([]);
        $repo = new PayGradeRepository();
        $this->assertNull($repo->findByCode('NOPE'));
    }
    public function testSaveReturnsInsertId(): void {
        \DbStub::$insertId = 77;
        $repo = new PayGradeRepository();
        $id = $repo->save(['grade_code' => 'P5', 'grade_name' => 'Grade 5', 'min_salary' => '100000', 'max_salary' => '130000', 'pay_frequency' => 'Monthly', 'description' => 'Senior']);
        $this->assertSame(77, $id);
        $this->assertStringContainsString('INSERT INTO', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_pay_grades', \DbStub::$lastSql);
        $this->assertTrue(in_array('P5', \DbStub::$escaped, true));
    }
    public function testUpdateCallsDbQuery(): void {
        $repo = new PayGradeRepository();
        $repo->update(4, ['min_salary' => '55000', 'max_salary' => '75000']);
        $this->assertStringContainsString('UPDATE', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_pay_grades', \DbStub::$lastSql);
        $this->assertStringContainsString('WHERE id = 4', \DbStub::$lastSql);
    }
    public function testUpdateNoSetsDoesNothing(): void {
        $repo = new PayGradeRepository();
        $repo->update(4, []);
        $this->assertNull(\DbStub::$lastSql);
    }
    public function testDeleteCallsDbQuery(): void {
        $repo = new PayGradeRepository();
        $repo->delete(6);
        $this->assertStringContainsString('DELETE FROM', \DbStub::$lastSql);
        $this->assertStringContainsString('hrm_pay_grades', \DbStub::$lastSql);
        $this->assertStringContainsString('WHERE id = 6', \DbStub::$lastSql);
    }
}
