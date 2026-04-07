<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Engineering',
                'description' => 'Build and maintain software products.',
            ],
            [
                'name' => 'Human Resources',
                'description' => 'Manage people, recruitment, and policy.',
            ],
            [
                'name' => 'Finance',
                'description' => 'Control budgets and accounting flows.',
            ],
            [
                'name' => 'Marketing',
                'description' => 'Drive branding and growth campaigns.',
            ],
            [
                'name' => 'Operations',
                'description' => 'Support daily company operations.',
            ],
        ];

        foreach ($departments as $department) {
            Department::query()->updateOrCreate(
                ['name' => $department['name']],
                ['description' => $department['description']]
            );
        }
    }
}
