<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Make sure the four default departments exist.
     */
    public function run(): void
    {
        foreach (['hr' => 'HR', 'finance' => 'Finance', 'it' => 'IT', 'marketing' => 'Marketing'] as $code => $name) {
            Department::firstOrCreate(['code' => $code], ['name' => $name]);
        }
    }
}
