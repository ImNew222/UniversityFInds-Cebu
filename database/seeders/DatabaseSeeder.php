<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AcademicProgramSkillSeeder::class, // <-- Make sure this class name is correct
            // Other seeders can be listed here
        ]);
    }
}
