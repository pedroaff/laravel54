<?php

namespace Tests\Unit;

use App\Data\MockData;
use PHPUnit\Framework\TestCase;

class MockDataTest extends TestCase
{
    // ── Employees ──

    public function testGetEmployeesReturnsArray()
    {
        $employees = MockData::getEmployees();

        $this->assertTrue(is_array($employees));
        $this->assertNotEmpty($employees);
    }

    public function testGetEmployeesCount()
    {
        $employees = MockData::getEmployees();

        $this->assertCount(6, $employees);
    }

    public function testEmployeeHasRequiredFields()
    {
        $employee = MockData::getEmployees()[0];

        $this->assertArrayHasKey('id', $employee);
        $this->assertArrayHasKey('name', $employee);
        $this->assertArrayHasKey('email', $employee);
        $this->assertArrayHasKey('position_id', $employee);
        $this->assertArrayHasKey('department_id', $employee);
        $this->assertArrayHasKey('salary', $employee);
        $this->assertArrayHasKey('hire_date', $employee);
    }

    public function testGetEmployeeByIdReturnsCorrectEmployee()
    {
        $employee = MockData::getEmployeeById(1);

        $this->assertNotNull($employee);
        $this->assertEquals(1, $employee['id']);
        $this->assertEquals('Alice Silva', $employee['name']);
        $this->assertEquals('alice@company.com', $employee['email']);
    }

    public function testGetEmployeeByIdReturnsNullForInvalidId()
    {
        $employee = MockData::getEmployeeById(999);

        $this->assertNull($employee);
    }

    public function testAllEmployeeIdsAreUnique()
    {
        $employees = MockData::getEmployees();
        $ids = array_column($employees, 'id');

        $this->assertEquals(count($ids), count(array_unique($ids)));
    }

    public function testAllEmployeeEmailsAreUnique()
    {
        $employees = MockData::getEmployees();
        $emails = array_column($employees, 'email');

        $this->assertEquals(count($emails), count(array_unique($emails)));
    }

    // ── Positions ──

    public function testGetPositionsReturnsArray()
    {
        $positions = MockData::getPositions();

        $this->assertTrue(is_array($positions));
        $this->assertNotEmpty($positions);
    }

    public function testGetPositionsCount()
    {
        $positions = MockData::getPositions();

        $this->assertCount(4, $positions);
    }

    public function testPositionHasRequiredFields()
    {
        $position = MockData::getPositions()[0];

        $this->assertArrayHasKey('id', $position);
        $this->assertArrayHasKey('name', $position);
        $this->assertArrayHasKey('description', $position);
    }

    public function testGetPositionByIdReturnsCorrectPosition()
    {
        $position = MockData::getPositionById(2);

        $this->assertNotNull($position);
        $this->assertEquals(2, $position['id']);
        $this->assertEquals('Product Manager', $position['name']);
    }

    public function testGetPositionByIdReturnsNullForInvalidId()
    {
        $position = MockData::getPositionById(999);

        $this->assertNull($position);
    }

    public function testAllPositionIdsAreUnique()
    {
        $positions = MockData::getPositions();
        $ids = array_column($positions, 'id');

        $this->assertEquals(count($ids), count(array_unique($ids)));
    }

    // ── Departments ──

    public function testGetDepartmentsReturnsArray()
    {
        $departments = MockData::getDepartments();

        $this->assertTrue(is_array($departments));
        $this->assertNotEmpty($departments);
    }

    public function testGetDepartmentsCount()
    {
        $departments = MockData::getDepartments();

        $this->assertCount(4, $departments);
    }

    public function testDepartmentHasRequiredFields()
    {
        $department = MockData::getDepartments()[0];

        $this->assertArrayHasKey('id', $department);
        $this->assertArrayHasKey('name', $department);
        $this->assertArrayHasKey('description', $department);
        $this->assertArrayHasKey('manager', $department);
    }

    public function testGetDepartmentByIdReturnsCorrectDepartment()
    {
        $department = MockData::getDepartmentById(1);

        $this->assertNotNull($department);
        $this->assertEquals(1, $department['id']);
        $this->assertEquals('Engineering', $department['name']);
        $this->assertEquals('John Smith', $department['manager']);
    }

    public function testGetDepartmentByIdReturnsNullForInvalidId()
    {
        $department = MockData::getDepartmentById(999);

        $this->assertNull($department);
    }

    public function testAllDepartmentIdsAreUnique()
    {
        $departments = MockData::getDepartments();
        $ids = array_column($departments, 'id');

        $this->assertEquals(count($ids), count(array_unique($ids)));
    }

    // ── Cross-reference integrity ──

    public function testEmployeePositionIdsExistInPositions()
    {
        $employees = MockData::getEmployees();
        $positionIds = array_column(MockData::getPositions(), 'id');

        foreach ($employees as $employee) {
            $this->assertContains(
                $employee['position_id'],
                $positionIds,
                "Employee '{$employee['name']}' has invalid position_id: {$employee['position_id']}"
            );
        }
    }

    public function testEmployeeDepartmentIdsExistInDepartments()
    {
        $employees = MockData::getEmployees();
        $departmentIds = array_column(MockData::getDepartments(), 'id');

        foreach ($employees as $employee) {
            $this->assertContains(
                $employee['department_id'],
                $departmentIds,
                "Employee '{$employee['name']}' has invalid department_id: {$employee['department_id']}"
            );
        }
    }
}
