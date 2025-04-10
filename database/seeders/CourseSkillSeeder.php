<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course; // Import the Course model
use App\Models\Skill;  // Import the Skill model
use Illuminate\Support\Facades\Log; // For logging errors/info
use Illuminate\Support\Str; // For generating slugs (optional)

class CourseSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting CourseSkillSeeder...'); // Progress message

        // Path to your CSV file relative to the project root
        $csvFilePath = database_path('seeders/data/courses_data.csv');

        if (!file_exists($csvFilePath) || !is_readable($csvFilePath)) {
            $this->command->error("CSV file not found or not readable at: {$csvFilePath}");
            Log::error("CourseSkillSeeder: CSV file not found or not readable at: {$csvFilePath}");
            return; // Stop execution if file is missing
        }

        $header = null; // To store header row
        $data = [];     // To store processed data rows

        // Attempt to open and read the CSV file
        if (($handle = fopen($csvFilePath, 'r')) !== false) {
            $this->command->info("Reading CSV file: {$csvFilePath}");
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (!$header) {
                    // First row is the header
                    $header = $row;
                    // Optional: Validate header columns if needed
                    if ($header[0] !== 'CourseName' || $header[1] !== 'AssociatedSkills' || $header[2] !== 'Description') {
                         $this->command->error('CSV header mismatch. Expected "CourseName,AssociatedSkills,Description". Found: '. implode(',', $header));
                         Log::error('CourseSkillSeeder: CSV header mismatch.');
                         fclose($handle);
                         return;
                    }
                } else {
                    // Process data rows, ensuring correct number of columns
                    if (count($row) === count($header)) {
                        $data[] = array_combine($header, $row);
                    } else {
                         $this->command->warn('Skipping row due to column count mismatch: ' . implode(',', $row));
                         Log::warning('CourseSkillSeeder: Skipping row due to column count mismatch.', ['row_data' => $row]);
                    }
                }
            }
            fclose($handle);
        } else {
             $this->command->error("Could not open CSV file: {$csvFilePath}");
             Log::error("CourseSkillSeeder: Could not open CSV file: {$csvFilePath}");
             return;
        }

        $this->command->info('Processing ' . count($data) . ' rows from CSV...');

        // Loop through the processed data from the CSV
        foreach ($data as $row) {
            $courseName = trim($row['CourseName']);
            $description = trim($row['Description']);
            $associatedSkillsString = trim($row['AssociatedSkills']);

            // Skip if essential data is missing
            if (empty($courseName) || empty($associatedSkillsString)) {
                $this->command->warn("Skipping row due to missing CourseName or AssociatedSkills: {$courseName}");
                Log::warning("CourseSkillSeeder: Skipping row due to missing CourseName or AssociatedSkills.", ['row' => $row]);
                continue;
            }

            // Find or create the Course
            // 'firstOrCreate' checks if a course with this name exists; if not, it creates it.
            $course = Course::firstOrCreate(
                ['name' => $courseName], // Attributes to find by
                ['description' => $description] // Attributes to set if creating
            );

            // Process the skills string (split by comma, trim whitespace)
            $skillNames = array_map('trim', explode(',', $associatedSkillsString));

            $skillIds = []; // To store IDs of skills for syncing
            foreach ($skillNames as $skillName) {
                if (!empty($skillName)) {
                    // Find or create the Skill
                    $skill = Skill::firstOrCreate(
                        ['name' => $skillName], // Find by name
                        // Optional: Generate a slug or set icon path if creating
                        ['slug' => Str::slug($skillName)] // Example: create a URL-friendly slug
                        // ['icon_path' => 'images/icons/' . Str::slug($skillName) . '-icon.png'] // Example icon path
                    );
                    $skillIds[] = $skill->id; // Collect the ID
                }
            }

            // Attach the skills to the course using the pivot table
            // 'syncWithoutDetaching' adds new links without removing existing ones.
            // If you want to ensure ONLY these skills are linked (replacing old links), use 'sync'.
            if (!empty($skillIds)) {
                $course->skills()->syncWithoutDetaching($skillIds);
            }
        }

        $this->command->info('CourseSkillSeeder finished successfully!');
    }
}