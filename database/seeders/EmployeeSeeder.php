<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        $departments = [
            'IT',
            'Finance',
            'Human Resources',
            'Marketing',
            'Operations',
            'Sales',
            'Administration',
        ];

        $positions = [
            'Software Developer',
            'Accountant',
            'HR Officer',
            'Marketing Executive',
            'Operations Manager',
            'Sales Representative',
            'System Administrator',
        ];

        for ($i = 1; $i <= 17; $i++) {
            Employee::create([
                'employee_number' => 'EMP' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'email' => "employee{$i}@example.com",
                'phone' => '07' . $faker->numerify('########'),
                'gender' => $faker->randomElement(['Male', 'Female']),
                'department' => $faker->randomElement($departments),
                'position' => $faker->randomElement($positions),
                'date_of_birth' => $faker->dateTimeBetween('-45 years', '-22 years'),
                'hire_date' => $faker->dateTimeBetween('-5 years', 'now'),
                'basic_salary' => $faker->randomFloat(2, 25000, 150000),
                'employment_status' => $faker->randomElement([
                    'active',
                    'active',
                    'active',
                    'inactive',
                ]),
            ]);
        }
    }
}