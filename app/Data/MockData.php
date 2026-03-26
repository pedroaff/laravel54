<?php

namespace App\Data;

class MockData
{
    public static function getPositions()
    {
        return [
            [
                'id' => 1,
                'name' => 'Software Engineer',
                'description' => 'Develops and maintains software applications',
            ],
            [
                'id' => 2,
                'name' => 'Product Manager',
                'description' => 'Manages product strategy and development',
            ],
            [
                'id' => 3,
                'name' => 'UI/UX Designer',
                'description' => 'Designs user interfaces and experiences',
            ],
            [
                'id' => 4,
                'name' => 'DevOps Engineer',
                'description' => 'Manages infrastructure and deployment',
            ],
        ];
    }

    public static function getDepartments()
    {
        return [
            [
                'id' => 1,
                'name' => 'Engineering',
                'description' => 'Responsible for software development',
                'manager' => 'John Smith',
            ],
            [
                'id' => 2,
                'name' => 'Product',
                'description' => 'Handles product management and strategy',
                'manager' => 'Sarah Johnson',
            ],
            [
                'id' => 3,
                'name' => 'Design',
                'description' => 'Creates design and user experience',
                'manager' => 'Emma Wilson',
            ],
            [
                'id' => 4,
                'name' => 'Infrastructure',
                'description' => 'Manages cloud and infrastructure',
                'manager' => 'Michael Brown',
            ],
        ];
    }

    public static function getEmployees()
    {
        return [
            [
                'id' => 1,
                'name' => 'Alice Silva',
                'email' => 'alice@company.com',
                'position_id' => 1,
                'department_id' => 1,
                'salary' => 120000,
                'hire_date' => '2020-01-15',
            ],
            [
                'id' => 2,
                'name' => 'Bob Santos',
                'email' => 'bob@company.com',
                'position_id' => 1,
                'department_id' => 1,
                'salary' => 115000,
                'hire_date' => '2020-03-20',
            ],
            [
                'id' => 3,
                'name' => 'Carol Oliveira',
                'email' => 'carol@company.com',
                'position_id' => 2,
                'department_id' => 2,
                'salary' => 130000,
                'hire_date' => '2019-06-10',
            ],
            [
                'id' => 4,
                'name' => 'Diana Costa',
                'email' => 'diana@company.com',
                'position_id' => 3,
                'department_id' => 3,
                'salary' => 110000,
                'hire_date' => '2021-02-01',
            ],
            [
                'id' => 5,
                'name' => 'Eduardo Martins',
                'email' => 'eduardo@company.com',
                'position_id' => 4,
                'department_id' => 4,
                'salary' => 125000,
                'hire_date' => '2020-07-15',
            ],
            [
                'id' => 6,
                'name' => 'Fátima Alves',
                'email' => 'fatima@company.com',
                'position_id' => 1,
                'department_id' => 1,
                'salary' => 118000,
                'hire_date' => '2021-05-10',
            ],
        ];
    }

    public static function getPositionById($id)
    {
        $positions = self::getPositions();
        foreach ($positions as $position) {
            if ($position['id'] == $id) {
                return $position;
            }
        }
        return null;
    }

    public static function getDepartmentById($id)
    {
        $departments = self::getDepartments();
        foreach ($departments as $department) {
            if ($department['id'] == $id) {
                return $department;
            }
        }
        return null;
    }

    public static function getEmployeeById($id)
    {
        $employees = self::getEmployees();
        foreach ($employees as $employee) {
            if ($employee['id'] == $id) {
                return $employee;
            }
        }
        return null;
    }
}
