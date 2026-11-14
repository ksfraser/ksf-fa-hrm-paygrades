<?php
declare(strict_types=1);
namespace Ksfraser\FrontAccounting\HRM\PayGrades\Tests\Unit;
use Ksfraser\FrontAccounting\HRM\PayGrades\DTO\PayGradeDTO;
use PHPUnit\Framework\TestCase;
class PayGradeDtoTest extends TestCase {
    public function testGetDisplayLabel(): void {
        $dto = new PayGradeDTO(7, 'S5', 'Senior Specialist', '60000', '90000', 'Monthly', '', '');
        $this->assertSame('S5 — Senior Specialist', $dto->getDisplayLabel());
    }
    public function testGetDisplayLabelMinimal(): void {
        $dto = new PayGradeDTO(3, '', '', '', '', '', '', '');
        $this->assertSame('Grade #3', $dto->getDisplayLabel());
    }
    public function testToArrayShape(): void {
        $dto = new PayGradeDTO(7, 'S5', 'Senior Specialist', '60000', '90000', 'Monthly', '', '');
        $array = $dto->toArray();
        $this->assertSame(7, $array['id']);
        $this->assertSame('S5', $array['grade_code']);
        $this->assertSame('Senior Specialist', $array['grade_name']);
    }
    public function testFromArrayReconstructs(): void {
        $dto = PayGradeDTO::fromArray(array('id' => 9, 'grade_code' => 'M3', 'grade_name' => 'Manager', 'min_salary' => '80000', 'max_salary' => '120000', 'pay_frequency' => 'Annually', 'description' => '', 'created_at' => ''));
        $this->assertSame(9, $dto->id);
        $this->assertSame('M3', $dto->gradeCode);
        $this->assertSame('Manager', $dto->gradeName);
        $this->assertSame('80000', $dto->minSalary);
    }
}
