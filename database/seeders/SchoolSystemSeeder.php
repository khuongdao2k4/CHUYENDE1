<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Database\Seeder;

class SchoolSystemSeeder extends Seeder
{
    public function run(): void
    {
        $classA = SchoolClass::query()->updateOrCreate(
            ['name' => 'SE-01'],
            ['description' => 'Software engineering first class']
        );

        $classB = SchoolClass::query()->updateOrCreate(
            ['name' => 'SE-02'],
            ['description' => 'Software engineering second class']
        );

        $subjects = collect([
            ['code' => 'SUB001', 'name' => 'Database Fundamentals'],
            ['code' => 'SUB002', 'name' => 'Web Development'],
            ['code' => 'SUB003', 'name' => 'Object Oriented Programming'],
        ])->map(function (array $item) {
            return Subject::query()->updateOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name']]
            );
        });

        $studentOne = Student::query()->updateOrCreate(
            ['name' => 'Nguyen Student'],
            ['major' => 'Software Engineering', 'school_class_id' => $classA->id]
        );

        $studentTwo = Student::query()->updateOrCreate(
            ['name' => 'Tran Student'],
            ['major' => 'Information Systems', 'school_class_id' => $classB->id]
        );

        $studentOne->subjects()->syncWithoutDetaching($subjects->take(2)->pluck('id')->all());
        $studentTwo->subjects()->syncWithoutDetaching($subjects->skip(1)->pluck('id')->all());
    }
}
