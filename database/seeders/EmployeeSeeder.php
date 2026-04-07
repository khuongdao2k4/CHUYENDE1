<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $departments = Department::query()->pluck('id', 'name');

        $employees = [
            [
                'name' => 'Nguyen Van A',
                'email' => 'a@gmail.com',
                'position' => 'Dev',
                'department_id' => $departments['Engineering'] ?? null,
            ],
            [
                'name' => 'Tran Thi B',
                'email' => 'b@gmail.com',
                'position' => 'QA',
                'department_id' => $departments['Engineering'] ?? null,
            ],
            [
                'name' => 'Le Van C',
                'email' => 'c@gmail.com',
                'position' => 'HR Executive',
                'department_id' => $departments['Human Resources'] ?? null,
            ],
            [
                'name' => 'Pham Thi D',
                'email' => 'd@gmail.com',
                'position' => 'Accountant',
                'department_id' => $departments['Finance'] ?? null,
            ],
            [
                'name' => 'Hoang Van E',
                'email' => 'e@gmail.com',
                'position' => 'Dev',
                'department_id' => $departments['Engineering'] ?? null,
            ],
            [
                'name' => 'Vo Thi F',
                'email' => 'f@gmail.com',
                'position' => 'Designer',
                'department_id' => $departments['Marketing'] ?? null,
            ],
            [
                'name' => 'Dang Van G',
                'email' => 'g@gmail.com',
                'position' => 'DevOps',
                'department_id' => $departments['Operations'] ?? null,
            ],
            [
                'name' => 'Bui Thi H',
                'email' => 'h@gmail.com',
                'position' => 'Data Analyst',
                'department_id' => $departments['Operations'] ?? null,
            ],
            [
                'name' => 'Ngo Van I',
                'email' => 'i@gmail.com',
                'position' => 'Dev',
                'department_id' => $departments['Engineering'] ?? null,
            ],
            [
                'name' => 'Do Thi K',
                'email' => 'k@gmail.com',
                'position' => 'Product Owner',
                'department_id' => $departments['Engineering'] ?? null,
            ],
            [
                'name' => 'Mai Van L',
                'email' => 'l@gmail.com',
                'position' => 'Sales',
                'department_id' => $departments['Marketing'] ?? null,
            ],
            [
                'name' => 'Vu Thi M',
                'email' => 'm@gmail.com',
                'position' => 'Dev',
                'department_id' => $departments['Engineering'] ?? null,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::query()->updateOrCreate(
                ['email' => $employee['email']],
                $employee
            );
        }
    }
}
