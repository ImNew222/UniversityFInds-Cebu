<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        $schools = [
            [
                'name' => 'University of San Carlos',
                'type' => 'private',
                'address' => 'P. del Rosario St, Cebu City, 6000 Cebu',
                'latitude' => 10.2992204,
                'longitude' => 123.8987217,
                'about' => 'The University of San Carlos (USC) is a private Catholic research university in Cebu City. Founded in 1595 by the Society of Jesus, it is one of the oldest schools in the Philippines. USC offers a wide range of programs in arts, sciences, engineering, business, and more.',
                'programs' => [
                    'BS Computer Science', 'BS Information Technology', 'BS Civil Engineering',
                    'BS Mechanical Engineering', 'BS Architecture', 'BS Accountancy',
                    'BS Business Administration', 'BS Nursing', 'BS Pharmacy', 'BS Education',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'Entrance Exam Results',
                ],
            ],
            [
                'name' => 'Cebu Institute of Technology - University',
                'type' => 'private',
                'address' => 'N. Bacalso Ave, Cebu City, 6000 Cebu',
                'latitude' => 10.294976,
                'longitude' => 123.880492,
                'about' => 'Cebu Institute of Technology - University (CIT-U) is a private non-sectarian university in Cebu City. Known for its strong engineering and technology programs, CIT-U has been producing competent graduates since 1946.',
                'programs' => [
                    'BS Computer Engineering', 'BS Computer Science', 'BS Information Technology',
                    'BS Electronics Engineering', 'BS Civil Engineering', 'BS Architecture',
                    'BS Accountancy', 'BS Hospitality Management',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'CIT-U Entrance Exam',
                ],
            ],
            [
                'name' => 'University of Cebu',
                'type' => 'private',
                'address' => 'Sanciangko St, Cebu City, 6000 Cebu',
                'latitude' => 10.298262,
                'longitude' => 123.897704,
                'about' => 'The University of Cebu (UC) is one of the largest private universities in Cebu. Established in 1964, UC offers affordable quality education across multiple campuses with programs ranging from maritime studies to information technology.',
                'programs' => [
                    'BS Information Technology', 'BS Computer Science', 'BS Marine Transportation',
                    'BS Marine Engineering', 'BS Criminology', 'BS Education',
                    'BS Business Administration', 'BS Customs Administration',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'UC Admission Test',
                ],
            ],
            [
                'name' => 'Cebu Normal University',
                'type' => 'public',
                'address' => 'Osmeña Blvd, Cebu City, 6000 Cebu',
                'latitude' => 10.301724,
                'longitude' => 123.896752,
                'about' => 'Cebu Normal University (CNU) is a state university and the only Center of Excellence for Teacher Education in the Visayas. Established in 1902, CNU is one of the premier teacher-training institutions in the Philippines.',
                'programs' => [
                    'Bachelor of Elementary Education', 'Bachelor of Secondary Education',
                    'BS Nursing', 'BS Psychology', 'BS Industrial Technology',
                    'Master of Arts in Education',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'CNU Admission Test (CNUAT)',
                ],
            ],
            [
                'name' => "Cebu Doctors' University",
                'type' => 'private',
                'address' => 'Osmeña Blvd, Mandaue City, 6014 Cebu',
                'latitude' => 10.320293,
                'longitude' => 123.932996,
                'about' => "Cebu Doctors' University (CDU) is a private university known for its medical and health science programs. CDU operates the Cebu Doctors' University Hospital, providing students with hands-on clinical training.",
                'programs' => [
                    'Doctor of Medicine', 'BS Nursing', 'BS Pharmacy', 'BS Physical Therapy',
                    'BS Medical Technology', 'BS Radiologic Technology', 'BS Dentistry',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'CDU Entrance Exam',
                    'Medical Certificate',
                ],
            ],
            [
                'name' => 'University of the Visayas',
                'type' => 'private',
                'address' => 'Colon St, Cebu City, 6000 Cebu',
                'latitude' => 10.298481,
                'longitude' => 123.901286,
                'about' => 'University of the Visayas (UV) is a private non-sectarian university founded in 1919. It is one of the oldest and most established universities in Cebu, offering programs across various disciplines including law, engineering, and business.',
                'programs' => [
                    'BS Computer Science', 'BS Criminology', 'BS Accountancy',
                    'BS Business Administration', 'Bachelor of Laws', 'BS Nursing',
                    'BS Education', 'BS Hotel and Restaurant Management',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'UV Admission Test',
                ],
            ],
            [
                'name' => 'Southwestern University PHINMA',
                'type' => 'private',
                'address' => 'Villa Aznar, Urgello St, Cebu City, 6000 Cebu',
                'latitude' => 10.303209,
                'longitude' => 123.891311,
                'about' => 'Southwestern University (SWU) PHINMA is a private university established in 1946. Known for its medical and health science programs, SWU operates the Southwestern University Medical Center.',
                'programs' => [
                    'Doctor of Medicine', 'BS Nursing', 'BS Pharmacy',
                    'BS Medical Technology', 'BS Physical Therapy', 'BS Dentistry',
                    'BS Computer Science',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos', 'SWU Entrance Exam',
                ],
            ],
            [
                'name' => 'Rizwoods Colleges',
                'type' => 'private',
                'address' => 'Osmeña Blvd, Cebu City, 6000 Cebu',
                'latitude' => 10.298724,
                'longitude' => 123.893505,
                'about' => 'Rizwoods Colleges is a private educational institution in Cebu City offering affordable diploma and degree programs primarily in technology and business fields.',
                'programs' => [
                    'BS Information Technology', 'BS Business Administration',
                    'BS Hospitality Management', 'BS Criminology',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos',
                ],
            ],
            [
                'name' => 'Cebu Eastern College',
                'type' => 'private',
                'address' => 'Leon Kilat St, Cebu City, 6000 Cebu',
                'latitude' => 10.294467,
                'longitude' => 123.896017,
                'about' => 'Cebu Eastern College (CEC) is a private institution offering programs in education, technology, and business. Founded to serve the educational needs of the eastern Cebu community.',
                'programs' => [
                    'BS Education', 'BS Information Technology',
                    'BS Business Administration', 'BS Criminology',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos',
                ],
            ],
            [
                'name' => 'College of Technological Sciences - Cebu',
                'type' => 'private',
                'address' => 'Osmeña Blvd, Cebu City, 6000 Cebu',
                'latitude' => 10.297973,
                'longitude' => 123.890627,
                'about' => 'College of Technological Sciences - Cebu (CTS) is a private institution offering technology-focused programs. CTS provides hands-on training in various technical disciplines.',
                'programs' => [
                    'BS Information Technology', 'BS Computer Science',
                    'BS Electronics Technology', 'BS Industrial Technology',
                ],
                'requirements' => [
                    'Form 138 (Report Card)', 'Certificate of Good Moral Character',
                    'PSA Birth Certificate', '2x2 ID Photos',
                ],
            ],
        ];

        $now = now();

        foreach ($schools as $data) {
            $schoolId = DB::table('schools')->insertGetId([
                'name' => $data['name'],
                'slug' => Str::slug($data['name']),
                'type' => $data['type'],
                'address' => $data['address'],
                'about' => $data['about'],
                'latitude' => $data['latitude'],
                'longitude' => $data['longitude'],
                'logo_path' => null,
                'main_image_path' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            // Seed programs
            foreach ($data['programs'] as $program) {
                DB::table('programs')->insert([
                    'school_id' => $schoolId,
                    'name' => $program,
                    'icon_class' => 'fas fa-graduation-cap',
                    'description' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Seed requirements
            foreach ($data['requirements'] as $req) {
                DB::table('requirements')->insert([
                    'school_id' => $schoolId,
                    'name' => $req,
                    'icon_class' => 'fas fa-check-circle',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Link schools to academic programs via pivot table
        $this->seedAcademicProgramSchool();
    }

    private function seedAcademicProgramSchool(): void
    {
        $academicPrograms = DB::table('academic_programs')->pluck('id', 'name');
        $schools = DB::table('schools')->pluck('id', 'name');

        $links = [
            'BS Computer Science' => ['University of San Carlos', 'Cebu Institute of Technology - University', 'University of Cebu', 'University of the Visayas', 'Southwestern University PHINMA', 'College of Technological Sciences - Cebu'],
            'BS Information Technology' => ['University of San Carlos', 'Cebu Institute of Technology - University', 'University of Cebu', 'Rizwoods Colleges', 'Cebu Eastern College', 'College of Technological Sciences - Cebu'],
            'BS Nursing' => ['University of San Carlos', 'Cebu Normal University', "Cebu Doctors' University", 'University of the Visayas', 'Southwestern University PHINMA'],
            'BS Civil Engineering' => ['University of San Carlos', 'Cebu Institute of Technology - University'],
            'BS Accountancy' => ['University of San Carlos', 'University of the Visayas'],
            'BS Computer Engineering' => ['Cebu Institute of Technology - University'],
            'BS Electronics Engineering' => ['Cebu Institute of Technology - University'],
            'BS Business Administration' => ['University of San Carlos', 'University of Cebu', 'University of the Visayas', 'Rizwoods Colleges', 'Cebu Eastern College'],
            'BS Hospitality Management' => ['Cebu Institute of Technology - University', 'Rizwoods Colleges'],
            'BS Psychology' => ['Cebu Normal University'],
            'Bachelor of Elementary Education' => ['Cebu Normal University', 'University of the Visayas', 'Cebu Eastern College'],
            'Bachelor of Secondary Education' => ['Cebu Normal University', 'University of the Visayas', 'Cebu Eastern College'],
            'BA Communication' => ['University of San Carlos', 'University of the Visayas'],
            'Bachelor of Multimedia Arts' => ['University of San Carlos', 'Cebu Institute of Technology - University'],
            'BS Tourism Management' => ['University of Cebu', 'University of the Visayas'],
        ];

        foreach ($links as $programName => $schoolNames) {
            $programId = $academicPrograms->get($programName);
            if (!$programId) continue;

            foreach ($schoolNames as $schoolName) {
                $schoolId = $schools->get($schoolName);
                if (!$schoolId) continue;

                DB::table('academic_program_school')->insertOrIgnore([
                    'academic_program_id' => $programId,
                    'school_id' => $schoolId,
                ]);
            }
        }
    }
}
