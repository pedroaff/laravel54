<?php

namespace Tests\Feature;

use Tests\TestCase;

class PositionApiTest extends TestCase
{
    public function testListPositionsReturns200()
    {
        $response = $this->get('/api/positions');

        $response->assertStatus(200);
    }

    public function testListPositionsReturnsJson()
    {
        $response = $this->get('/api/positions');

        $response->assertHeader('Content-Type', 'application/json');
    }

    public function testListPositionsHasCorrectStructure()
    {
        $response = $this->get('/api/positions');

        $response->assertJsonStructure([
            'success',
            'data' => [
                '*' => ['id', 'name', 'description'],
            ],
            'count',
        ]);
    }

    public function testListPositionsReturnsCorrectCount()
    {
        $response = $this->get('/api/positions');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(4, $data['count']);
        $this->assertCount(4, $data['data']);
    }

    public function testShowPositionReturns200()
    {
        $response = $this->get('/api/positions/1');

        $response->assertStatus(200);
    }

    public function testShowPositionReturnsCorrectData()
    {
        $response = $this->get('/api/positions/2');
        $data = json_decode($response->getContent(), true);

        $this->assertTrue($data['success']);
        $this->assertEquals(2, $data['data']['id']);
        $this->assertEquals('Product Manager', $data['data']['name']);
    }

    public function testShowPositionReturns404ForInvalidId()
    {
        $response = $this->get('/api/positions/999');

        $response->assertStatus(404);
    }

    public function testShowPositionReturnsErrorMessageForInvalidId()
    {
        $response = $this->get('/api/positions/999');
        $data = json_decode($response->getContent(), true);

        $this->assertFalse($data['success']);
        $this->assertEquals('Position not found', $data['message']);
    }
}
