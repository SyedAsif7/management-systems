<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\MyClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Clear old faculty & assignments to guarantee ONLY the 7 official profiles exist
        DB::table('course_faculty')->delete();
        DB::table('faculties')->delete();

        // 2. Define the official seven faculty members
        $facultiesData = [
            [
                'name' => 'Ustadha Ayesha Khan',
                'slug' => 'ayesha-khan',
                'designation' => 'Principal',
                'department' => 'Islamic Studies & Academic Leadership',
                'credentials' => 'Alimiyyah Degree · Academic Leadership',
                'experience' => '12+ Years Experience',
                'languages' => 'Urdu · English · Arabic',
                'cohort' => 'Sisters Only',
                'specialization' => 'Tafseer, Curriculum Oversight & Advanced Islamic Studies',
                'biography' => 'Leads the academic framework of AL-Taqwa Institute of Islamic Studies, overseeing curriculum quality, faculty development and structured Islamic education. Dedicated to maintaining authentic scholarship and academic excellence.',
                'responsibilities' => "Overall academic supervision\nCurriculum and syllabus monitoring\nFaculty coordination and supervision\nExamination and assessment oversight\nAcademic quality assurance\nStudent academic progress monitoring",
                'photo' => 'assets/images/faculty/ayesha-khan.png',
                'order' => 1,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'alima-course-advanced-diploma-in-islamic-studies',
                        'role' => 'Academic Supervisor/Principal',
                    ],
                    [
                        'slug' => 'tafseer-ul-quran-weekend-program',
                        'role' => 'Primary Scholar',
                    ],
                ],
            ],
            [
                'name' => 'Ustadha Shama Turk',
                'slug' => 'shama-turk',
                'designation' => 'Senior Faculty',
                'department' => 'Seerah & Islamic Studies',
                'credentials' => 'Graduate in Islamic Studies & Seerah',
                'experience' => '8+ Years Experience',
                'languages' => 'Urdu · English',
                'cohort' => 'Sisters Only',
                'specialization' => 'Seerat-un-Nabi ﷺ, Sunnah Lifestyle & Character Development',
                'biography' => 'Focuses on connecting students with the life, character and teachings of Prophet Muhammad ﷺ through structured lessons and practical Islamic guidance. Encourages students to implement Prophetic teachings in their daily lives.',
                'responsibilities' => "Teaching the life and teachings of Prophet Muhammad ﷺ\nExplaining Prophetic character and Sunnah\nPractical Islamic guidance\nStudent learning and assessments",
                'photo' => 'assets/images/faculty/shama-turk.png',
                'order' => 2,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'seerat-un-nabi-program',
                        'role' => 'Senior Faculty',
                    ],
                    [
                        'slug' => 'certificate-in-salah-duas-and-sunnah-lifestyle',
                        'role' => 'Senior Faculty',
                    ],
                ],
            ],
            [
                'name' => 'Ustadha Afifa Fatima',
                'slug' => 'afifa-fatima',
                'designation' => 'Faculty Member',
                'department' => "Qur'an Foundation & Tajweed",
                'credentials' => "Ijazah in Tajweed & Qur'an Phonetics",
                'experience' => '6+ Years Experience',
                'languages' => 'Urdu · English',
                'cohort' => 'Sisters & Children',
                'specialization' => 'Makharij, Sifaat & Foundation Recitation',
                'biography' => "Dedicated to building strong Qur'anic reading foundations through structured instruction, correct pronunciation and guided recitation. Helps students develop confidence and accuracy in Qur'an reading.",
                'responsibilities' => "Arabic letter recognition and pronunciation\nMakharij and Sifaat\nBasic Qur'anic recitation\nTajweed rules and practical application\nRecitation correction and assessments",
                'photo' => 'assets/images/faculty/afifa-fatima.png',
                'order' => 3,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'certificate-in-basic-arabic-reading-noorani-qaida',
                        'role' => 'Tajweed & Foundation Faculty',
                    ],
                    [
                        'slug' => 'diploma-in-tajweed-e-quran',
                        'role' => 'Faculty Member',
                    ],
                ],
            ],
            [
                'name' => 'Ustadh Md Yousuf',
                'slug' => 'md-yousuf',
                'designation' => 'Faculty Lead',
                'department' => 'Islamic Studies, Aqeedah & Arabic',
                'credentials' => 'Fazil in Islamic Sciences · Classical Arabic',
                'experience' => '10+ Years Experience',
                'languages' => 'Urdu · Arabic · English',
                'cohort' => 'Brothers & Sisters',
                'specialization' => 'Classical Arabic Grammar, Tawheed & Islamic Theology',
                'biography' => 'Supports faculty coordination and academic delivery while focusing on Islamic beliefs, foundational Islamic knowledge and Arabic language education. Committed to maintaining structured learning and consistent academic standards.',
                'responsibilities' => "Faculty coordination\nAcademic scheduling\nTeaching quality monitoring\nStudent progress coordination\nCoordination with the Principal\nAcademic delivery management",
                'photo' => 'assets/images/faculty/md-yousuf.png',
                'order' => 4,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'certificate-in-basic-islamic-beliefs-tawheed-and-aqeedah',
                        'role' => 'Faculty Lead',
                    ],
                    [
                        'slug' => 'diploma-in-arabic-language',
                        'role' => 'Faculty Lead',
                    ],
                ],
            ],
            [
                'name' => 'Qari Farhan',
                'slug' => 'qari-farhan',
                'designation' => 'Faculty Member',
                'department' => "Qur'an Memorization & Recitation",
                'credentials' => "Hafiz-ul-Qur'an · Sanad in Hafs 'an 'Asim",
                'experience' => '9+ Years Experience',
                'languages' => 'Urdu · Arabic · Hindi',
                'cohort' => 'Brothers & Sisters',
                'specialization' => 'Hifz Retention Cycles, Tajweed Mastery & Recitation',
                'biography' => "Focuses on systematic Qur'an memorization, accurate recitation and consistent revision through structured learning methods. Encourages students to develop a strong and lasting connection with the Noble Qur'an.",
                'responsibilities' => "Sabaq, Sabqi and Manzil management\nDaily memorization targets\nRevision and retention monitoring\nQur'anic recitation correction\nStudent memorization progress",
                'photo' => 'assets/images/faculty/qari-farhan.png',
                'order' => 5,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'hifz-ul-quran-program-advanced-diploma',
                        'role' => 'Head of Hifz Recitation',
                    ],
                    [
                        'slug' => 'diploma-in-tajweed-e-quran',
                        'role' => 'Faculty Member',
                    ],
                ],
            ],
            [
                'name' => 'Ustadha Abida',
                'slug' => 'ustadha-abida',
                'designation' => 'Faculty Member',
                'department' => "Qur'anic Foundation & Women's Islamic Education",
                'credentials' => 'Specialist in Urdu Pedagogy & Masnoon Duas',
                'experience' => '7+ Years Experience',
                'languages' => 'Urdu · Hindi',
                'cohort' => 'Sisters & Children',
                'specialization' => 'Urdu Literacy, Practical Salah & Daily Masnoon Duas',
                'biography' => 'Dedicated to making essential Islamic knowledge accessible through foundational language education and practical learning of daily worship. Focuses on helping students develop confidence in their everyday Islamic practices.',
                'responsibilities' => "Urdu reading and writing instruction\nPractical Salah education\nDaily Masnoon Duas\nBasic Islamic learning\nStudent practice and assessments",
                'photo' => 'assets/images/faculty/ustadha-abida.png',
                'order' => 6,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'certificate-in-urdu-reading-and-writing',
                        'role' => 'Faculty Member',
                    ],
                    [
                        'slug' => 'certificate-in-salah-duas-and-sunnah-lifestyle',
                        'role' => 'Faculty Member',
                    ],
                ],
            ],
            [
                'name' => 'Saba',
                'slug' => 'saba',
                'designation' => 'Faculty Member',
                'department' => 'Islamic Education & Communication',
                'credentials' => 'Islamic Communication & Dawah Presentation',
                'experience' => '5+ Years Experience',
                'languages' => 'English · Urdu · Hindi',
                'cohort' => 'Sisters & Youth',
                'specialization' => 'Public Speaking, Content Creation & Prayer Translation',
                'biography' => 'Encourages students to develop effective communication skills and a deeper understanding of Islamic teachings through interactive and practical learning. Focuses on building confidence in Islamic communication and presentation.',
                'responsibilities' => "Islamic public speaking fundamentals\nPresentation and communication skills\nIslamic content creation\nSalah translation and understanding\nStudent confidence development",
                'photo' => 'assets/images/faculty/saba.png',
                'order' => 7,
                'is_active' => true,
                'programs' => [
                    [
                        'slug' => 'certificate-in-islamic-public-speaking-and-content-creation',
                        'role' => 'Faculty Member',
                    ],
                    [
                        'slug' => 'free-namaz-translation-workshop',
                        'role' => 'Faculty Member',
                    ],
                ],
            ],
        ];

        // 3. Insert and attach to courses
        foreach ($facultiesData as $data) {
            $programs = $data['programs'] ?? [];
            unset($data['programs']);

            $faculty = Faculty::create($data);

            foreach ($programs as $prog) {
                $course = MyClass::where('slug', $prog['slug'])->first();
                if ($course) {
                    $faculty->courses()->attach($course->id, [
                        'role_title' => $prog['role'] ?? 'Instructor',
                        'order' => 0,
                    ]);
                }
            }
        }
    }
}
