<?php

namespace Tests\Feature;

use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    public function testListEmployeesReturns200()
    {
        $response = $this->get('/api/employees');

        $response->assertStatus(200);
    }

    public function testListEmployeesReturnsJson()
    {
        $response = $this->get('/api/employees');

        $response->assertHeader('Content-Type', 'application/json');
    }

    public function testListEmployeesHasCorrectStructure()
    {
        $response = $this->get('/api/employees');

        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => ['id', 'name', 'email', 'position_id', 'department_id', 'salary', 'hire_date'],
            ],
            'count',
        ]);
    }

    public function testListEmployeesReturnsCorrectCount()
    {
        $response = $this->get('/api/employees');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(6, $data['count']);
        $this->assertCount(6, $data['data']);
    }

    public function testShowEmployeeReturns200()
    {
        $response = $this->get('/api/employees/1');

        $response->assertStatus(200);
    }

    public function testShowEmployeeReturnsCorrectData()
    {
        $response = $this->get('/api/employees/1');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(1, $data['data']['id']);
        $this->assertEquals('Alice Silva', $data['data']['name']);
        $this->assertEquals('alice@company.com', $data['data']['email']);
    }

    public function testShowEmployeeReturns404ForInvalidId()
    {
        $response = $this->get('/api/employees/999');

        $response->assertStatus(404);
    }

    public function testShowEmployeeReturnsErrorMessageForInvalidId()
    {
        $response = $this->get('/api/employees/999');
        $data = json_decode($response->getContent(), true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Employee not found', $data['message']);
    }
}
