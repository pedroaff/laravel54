<?php

namespace Tests\Feature;

use Tests\TestCase;

class DepartmentApiTest extends TestCase
{
    public function testListDepartmentsReturns200()
    {
        $response = $this->get('/api/departments');

        $response->assertStatus(200);
    }

    public function testListDepartmentsReturnsJson()
    {
        $response = $this->get('/api/departments');

        $response->assertHeader('Content-Type', 'application/json');
    }

    public function testListDepartmentsHasCorrectStructure()
    {
        $response = $this->get('/api/departments');

        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => ['id', 'name', 'description', 'manager'],
            ],
            'count',
        ]);
    }

    public function testListDepartmentsReturnsCorrectCount()
    {
        $response = $this->get('/api/departments');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(4, $data['count']);
        $this->assertCount(4, $data['data']);
    }

    public function testShowDepartmentReturns200()
    {
        $response = $this->get('/api/departments/1');

        $response->assertStatus(200);
    }

    public function testShowDepartmentReturnsCorrectData()
    {
        $response = $this->get('/api/departments/1');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(1, $data['data']['id']);
        $this->assertEquals('Engineering', $data['data']['name']);
        $this->assertEquals('John Smith', $data['data']['manager']);
    }

    public function testShowDepartmentReturns404ForInvalidId()
    {
        $response = $this->get('/api/departments/999');

        $response->assertStatus(404);
    }

    public function testShowDepartmentReturnsErrorMessageForInvalidId()
    {
        $response = $this->get('/api/departments/999');
        $data = json_decode($response->getContent(), true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Department not found', $data['message']);
    }
}
