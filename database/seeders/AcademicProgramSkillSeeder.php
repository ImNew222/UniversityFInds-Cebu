<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use App\Models\Skill; // <--- Use new model name
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AcademicProgramSkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting AcademicProgramSkillSeeder...');

        // Use the path where you saved the CSV
        $csvFilePath = database_path('seeders/data/courses_data.csv');

        if (! file_exists($csvFilePath) || ! is_readable($csvFilePath)) {
            $this->command->error("CSV file not found or not readable at: {$csvFilePath}");
            Log::error('AcademicProgramSkillSeeder: CSV file not found or not readable.', ['path' => $csvFilePath]);

            return;
        }

        $header = null;
        $data = [];

        if (($handle = fopen($csvFilePath, 'r')) !== false) {
            $this->command->info("Reading CSV file: {$csvFilePath}");
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                if (! $header) {
                    $header = $row;
                    // Basic header check (adjust if your headers are different)
                    if ($header[0] !== 'CourseName' || $header[1] !== 'AssociatedSkills' || $header[2] !== 'Description') {
                        $this->command->error('CSV header mismatch. Expected "CourseName,AssociatedSkills,Description". Found: '.implode(',', $header));
                        Log::error('AcademicProgramSkillSeeder: CSV header mismatch.');
                        fclose($handle);

                        return;
                    }
                } else {
                    if (count($row) === count($header)) {
                        $data[] = array_combine($header, $row);
                    } else {
                        $this->command->warn('Skipping CSV row due to column count mismatch: '.implode(',', $row));
                        Log::warning('AcademicProgramSkillSeeder: Skipping row due to column count mismatch.', ['row_data' => $row]);
                    }
                }
            }
            fclose($handle);
        } else {
            $this->command->error("Could not open CSV file: {$csvFilePath}");
            Log::error('AcademicProgramSkillSeeder: Could not open CSV file.', ['path' => $csvFilePath]);

            return;
        }

        $this->command->info('Processing '.count($data).' rows from CSV...');
        $countCreated = 0;

        foreach ($data as $row) {
            $programName = trim($row['CourseName']); // Use 'CourseName' header
            $description = trim($row['Description']);
            $associatedSkillsString = trim($row['AssociatedSkills']);

            if (empty($programName) || empty($associatedSkillsString)) {
                $this->command->warn("Skipping row due to missing Program Name or Associated Skills: {$programName}");
                Log::warning('AcademicProgramSkillSeeder: Skipping row due to missing data.', ['row' => $row]);

                continue;
            }

            // Find or Create the AcademicProgram
            $program = AcademicProgram::firstOrCreate( // <--- Use new model name
                ['name' => $programName],
                ['description' => $description]
            );

            // Process Skills
            $skillNames = array_map('trim', explode(',', $associatedSkillsString));
            $skillIds = [];

            // === Find this loop in your seeder ===
            foreach ($skillNames as $skillName) {
                if (! empty($skillName)) {
                    $slug = Str::slug($skillName);
                    $iconPath = 'images/icons/'.$slug.'.png'; // Generate path

                    $fileExists = file_exists(public_path($iconPath)); // Check if file exists

                    // === ADD DETAILED LOGGING HERE ===
                    // Check storage/logs/laravel.log for these messages
                    Log::debug('Processing Skill:', [
                        'name' => $skillName,
                        'slug' => $slug,
                        'generated_path' => $iconPath,
                        'absolute_path_checked' => public_path($iconPath),
                        'file_exists' => $fileExists ? 'Yes' : 'No',
                    ]);
                    // ===============================

                    if (! $fileExists) {
                        // Log::warning("Icon file not found for skill '{$skillName}' at path: {$iconPath}"); // Keep if you want warnings for missing files
                        $iconPath = null; // Set path to null if file doesn't exist
                    }

                    // === TRY EXPLICIT FIND AND UPDATE/CREATE ===
                    try {
                        // Find existing skill by name
                        $skill = Skill::where('name', $skillName)->first();

                        // Prepare attributes to save (including the potentially null icon path)
                        $attributesToSave = [
                            'slug' => $slug,
                            'icon_path' => $iconPath,
                        ];

                        if ($skill) {
                            // Skill exists, update it
                            $skill->update($attributesToSave);
                            Log::debug('Updated Skill', ['id' => $skill->id, 'attributes' => $attributesToSave]);
                        } else {
                            // Skill doesn't exist, create it
                            // Include name only when creating
                            $attributesToSave['name'] = $skillName;
                            $skill = Skill::create($attributesToSave);
                            Log::debug('Created Skill', ['id' => $skill->id, 'attributes' => $attributesToSave]);
                        }
                        $skillIds[] = $skill->id; // Collect the ID

                    } catch (\Exception $e) {
                        Log::error("Error saving skill '{$skillName}': ".$e->getMessage());
                        $this->command->error("Error saving skill '{$skillName}'. Check logs.");
                    }
                    // === END EXPLICIT FIND AND UPDATE/CREATE ===

                    /* // Keep original updateOrCreate commented out for now
                    $skill = Skill::updateOrCreate(
                        ['name' => $skillName],
                        [
                            'slug' => $slug,
                            'icon_path' => $iconPath
                        ]
                    );
                    $skillIds[] = $skill->id;
                    */
                }
            } // === End of foreach ($skillNames as $skillName) loop ===

            // Attach Skills to the Program
            if (! empty($skillIds)) {
                // Use syncWithoutDetaching to avoid removing relations if seeder runs multiple times
                $program->skills()->syncWithoutDetaching($skillIds);
            }
            $countCreated++;

            $this->command->info("AcademicProgramSkillSeeder finished. Processed {$countCreated} program rows.");

        }
    }
}
