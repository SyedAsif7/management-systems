<?php

namespace App\Support;

use App\Models\MyClass;

/**
 * Central catalog for the 7 AL-TAQWA Academic Departments and course taxonomy.
 */
class AcademicCatalog
{
    /**
     * Return the 7 official Academic Departments in display order.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function departments(): array
    {
        return [
            [
                'number' => '01',
                'anchor' => 'dept-1',
                'slug' => 'quranic-studies',
                'name' => "Department of Qur’anic Studies",
                'short_name' => "Qur’anic Studies",
                'image' => '/assets/images/departments/quranic-studies.jpg',
                'coming_soon' => false,
                'tagline' => 'Recitation, Tajweed, Memorization, Exegesis & Sciences of Revelation',
                'description' => "Comprehensive mastery of the Book of Allah — from foundational Noorani phonetics and Tajweed correction to structured 4-year Hifz, classical Tafsir, and Uloom-ul-Qur'an.",
                'preview_bullets' => [
                    "Qur'an Reading",
                    'Tajweed',
                    'Tafseer',
                ],
                'programs' => [
                    "Qur'an Reading",
                    'Basic Tajweed',
                    'Advanced Tajweed',
                    "Hifz-ul-Qur'an",
                    "Tafsir-ul-Qur'an",
                    'Usool-ut-Tafsir',
                    "Uloom-ul-Qur'an",
                    "Qira'at Studies",
                ],
            ],
            [
                'number' => '02',
                'anchor' => 'dept-2',
                'slug' => 'hadith',
                'name' => 'Department of Hadith & Sunnah Studies',
                'short_name' => 'Hadith & Sunnah',
                'image' => '/assets/images/departments/hadith.jpg',
                'coming_soon' => true,
                'tagline' => 'Prophetic Traditions, Terminology, Chains & Classical Hadith Compendiums',
                'description' => 'Dedicated scholarly pathways into the preserved Sunnah of Prophet Muhammad ﷺ, spanning Arbaeen Nawawi, Riyad-us-Saliheen, Mustalah-ul-Hadith, and the Sahihayn.',
                'preview_bullets' => [
                    'Introduction to Hadith Studies',
                    'Forty Hadith (Arbaeen Nawawi)',
                    'Selected Hadith Studies',
                ],
                'programs' => [
                    'Introduction to Hadith Studies',
                    'Forty Hadith (Arbaeen Nawawi)',
                    'Selected Hadith Studies',
                    'Riyad-us-Saliheen',
                    'Usool-ul-Hadith',
                    'Mustalah-ul-Hadith',
                    'Hadith Classification & Methodology',
                    'Study of Sahih Bukhari & Sahih Muslim',
                ],
            ],
            [
                'number' => '03',
                'anchor' => 'dept-3',
                'slug' => 'fiqh',
                'name' => 'Department of Fiqh & Shariah Studies',
                'short_name' => 'Fiqh & Shariah',
                'image' => '/assets/images/departments/fiqh.jpg',
                'coming_soon' => false,
                'tagline' => 'Sacred Law, Worship, Transactions, Family Jurisprudence & Legal Principles',
                'description' => 'Grounded instruction in authentic Islamic jurisprudence covering Taharah, Salah, Zakah, transactions, inheritance (Faraid), and contemporary rulings with scholarly rigor.',
                'preview_bullets' => [
                    'Basic Islamic Fiqh',
                    'Fiqh-ul-Ibadat',
                    'Fiqh-ul-Muamalat',
                ],
                'programs' => [
                    'Basic Islamic Fiqh',
                    'Fiqh-ul-Ibadat',
                    'Fiqh-ul-Muamalat',
                    'Fiqh-ul-Usrah',
                    'Usool-e-Fiqh',
                    'Comparative Fiqh',
                    'Ilm-ul-Faraid',
                    'Contemporary Fiqhi Issues',
                ],
            ],
            [
                'number' => '04',
                'anchor' => 'dept-4',
                'slug' => 'aqeedah',
                'name' => 'Department of Aqeedah & Islamic Theology',
                'short_name' => 'Aqeedah & Theology',
                'image' => '/assets/images/departments/aqeedah.jpg',
                'coming_soon' => false,
                'tagline' => 'Creed of Ahl-us-Sunnah, Pillars of Iman, Divine Attributes & Intellectual Clarity',
                'description' => "Build unshakeable certainty in core Islamic creed, Tawheed, Prophethood, and responses to contemporary ideological questions rooted in Ahl-us-Sunnah wal-Jama'ah.",
                'preview_bullets' => [
                    'Fundamentals of Islamic Aqeedah',
                    "Aqeedah Ahl-us-Sunnah wal-Jama'ah",
                    'Arkan-e-Iman (Pillars of Faith)',
                ],
                'programs' => [
                    'Fundamentals of Islamic Aqeedah',
                    "Aqeedah Ahl-us-Sunnah wal-Jama'ah",
                    'Arkan-e-Iman',
                    'Asma wa Sifat',
                    'Usool-ul-Aqeedah',
                    'Ilm-ul-Kalam',
                    'Comparative Religion & Theology',
                ],
            ],
            [
                'number' => '05',
                'anchor' => 'dept-5',
                'slug' => 'history',
                'name' => 'Department of Islamic History & Civilization',
                'short_name' => 'Islamic History',
                'image' => '/assets/images/departments/history.jpg',
                'coming_soon' => false,
                'tagline' => 'Seerah, Prophetic Chronicles, Caliphates, Subcontinental Heritage & Scholarship',
                'description' => 'Explore the transformative arc of Islamic civilization — from the Prophets and Seerat-un-Nabi ﷺ to the Khulafa-e-Rashideen, classical empires, India, and Muslim scientific heritage.',
                'preview_bullets' => [
                    'Seerat-un-Nabi ﷺ',
                    'History of the Prophets',
                    'Khulafa-e-Rashideen',
                ],
                'programs' => [
                    'Seerat-un-Nabi ﷺ',
                    'History of the Prophets',
                    'Khulafa-e-Rashideen',
                    'Umayyad & Abbasid Caliphates',
                    'Islamic History of India',
                    'Islamic Civilization & Culture',
                    'History of Islamic Scholars',
                    'Muslim Contributions to Science & Knowledge',
                ],
            ],
            [
                'number' => '06',
                'anchor' => 'dept-6',
                'slug' => 'arabic',
                'name' => 'Department of Arabic & Islamic Languages',
                'short_name' => 'Arabic & Languages',
                'image' => '/assets/images/departments/arabic.jpg',
                'coming_soon' => false,
                'tagline' => 'Classical Grammar (Nahw & Sarf), Rhetoric, Conversation & Urdu Literacy',
                'description' => 'Direct linguistic access to primary Islamic texts through progressive Arabic levels, syntax, morphology, Balagha, spoken fluency, and classical Urdu reading & writing.',
                'preview_bullets' => [
                    'Arabic Language',
                    'Urdu Language & Literature',
                ],
                'programs' => [
                    'Arabic Beginner',
                    'Intermediate',
                    'Advanced',
                    'Ilm-un-Nahw',
                    'Ilm-us-Sarf',
                    'Ilm-ul-Balagha',
                    'Arabic Literature',
                    'Arabic Conversation & Communication',
                    'Urdu Language & Literature',
                ],
            ],
            [
                'number' => '07',
                'anchor' => 'dept-7',
                'slug' => 'education',
                'name' => 'Department of Islamic Education & Community Development',
                'short_name' => 'Education & Community',
                'image' => '/assets/images/departments/education.jpg',
                'coming_soon' => false,
                'tagline' => 'Tarbiyah, Tazkiyah, Character Building, Dawah, Leadership & Family Ethics',
                'description' => 'Practical character formation and community impact — nurturing educators, parents, youth speakers, and ethical leaders rooted in Adab, Tazkiyah, and service.',
                'preview_bullets' => [
                    'Tarbiyah',
                    'Akhlaq & Character Development',
                    'Family & Parenting Education',
                ],
                'programs' => [
                    'Islamic Education & Pedagogy',
                    'Islamic Tarbiyah',
                    'Tazkiyat-un-Nafs',
                    'Akhlaq & Character Development',
                    'Adab',
                    'Dawah & Islamic Communication',
                    'Islamic Leadership & Management',
                    'Family & Parenting Education',
                    'Community Development & Social Responsibility',
                ],
            ],
        ];
    }

    /**
     * Program type pills and specialized groups for the course filter widget.
     *
     * @return array<string, mixed>
     */
    public static function programTypes(): array
    {
        return [
            'primary' => [
                ['slug' => 'certificate', 'label' => 'Certificate'],
                ['slug' => 'diploma', 'label' => 'Diploma'],
                ['slug' => 'short-course', 'label' => 'Short Course'],
                ['slug' => 'workshop', 'label' => 'Workshop'],
                ['slug' => 'master-class', 'label' => 'Master Class'],
            ],
            'specialized' => [
                ['slug' => 'womens-programs', 'label' => "Women's Programs"],
                ['slug' => 'childrens-programs', 'label' => "Children's Programs"],
            ],
        ];
    }

    /**
     * Map any MyClass course record to its department slugs and program type slugs.
     *
     * @return array{departments: array<int, string>, program_types: array<int, string>}
     */
    public static function resolveCourseMeta(MyClass $course): array
    {
        $explicitMap = [
            'tafseer-ul-quran-weekend-program' => [
                'departments' => ['quranic-studies'],
                'program_types' => ['diploma'],
            ],
            'seerat-un-nabi-program' => [
                'departments' => ['history'],
                'program_types' => ['short-course', 'certificate'],
            ],
            'free-namaz-translation-workshop' => [
                'departments' => ['fiqh', 'education'],
                'program_types' => ['workshop', 'short-course'],
            ],
            'diploma-in-tajweed-e-quran' => [
                'departments' => ['quranic-studies'],
                'program_types' => ['diploma'],
            ],
            'certificate-in-urdu-reading-and-writing' => [
                'departments' => ['arabic'],
                'program_types' => ['certificate', 'short-course'],
            ],
            'certificate-in-basic-arabic-reading-noorani-qaida' => [
                'departments' => ['arabic', 'quranic-studies'],
                'program_types' => ['certificate', 'childrens-programs'],
            ],
            'certificate-in-islamic-public-speaking-and-content-creation' => [
                'departments' => ['education'],
                'program_types' => ['certificate', 'workshop', 'master-class'],
            ],
            'certificate-in-basic-islamic-beliefs-tawheed-and-aqeedah' => [
                'departments' => ['aqeedah'],
                'program_types' => ['certificate', 'short-course'],
            ],
            'certificate-in-salah-duas-and-sunnah-lifestyle' => [
                'departments' => ['fiqh', 'education'],
                'program_types' => ['certificate', 'short-course'],
            ],
            'diploma-in-arabic-language' => [
                'departments' => ['arabic'],
                'program_types' => ['diploma'],
            ],
            'hifz-ul-quran-program-advanced-diploma' => [
                'departments' => ['quranic-studies'],
                'program_types' => ['diploma', 'childrens-programs'],
            ],
            'alima-course-advanced-diploma-in-islamic-studies' => [
                'departments' => ['fiqh', 'quranic-studies', 'arabic'],
                'program_types' => ['diploma', 'womens-programs'],
            ],
        ];

        $slug = strtolower((string) $course->slug);
        if (isset($explicitMap[$slug])) {
            return $explicitMap[$slug];
        }

        // Dynamic inference for newly added courses from Admin panel
        $haystack = strtolower(trim($course->name . ' ' . ($course->subtitle ?? '') . ' ' . ($course->duration_label ?? '')));
        $depts = [];
        if (preg_match('/quran|qur\'an|tajweed|tafseer|tafsir|hifz|qira/i', $haystack)) {
            $depts[] = 'quranic-studies';
        }
        if (preg_match('/hadith|sunnah|bukhari|muslim|arbaeen|riyad/i', $haystack)) {
            $depts[] = 'hadith';
        }
        if (preg_match('/fiqh|shariah|salah|namaz|faraid|ibadat/i', $haystack)) {
            $depts[] = 'fiqh';
        }
        if (preg_match('/aqeedah|tawheed|iman|kalam|theology/i', $haystack)) {
            $depts[] = 'aqeedah';
        }
        if (preg_match('/seerat|seerah|history|khulafa|caliph|prophets/i', $haystack)) {
            $depts[] = 'history';
        }
        if (preg_match('/arabic|urdu|nahw|sarf|balagha|qaida/i', $haystack)) {
            $depts[] = 'arabic';
        }
        if (preg_match('/education|tarbiyah|tazkiya|akhlaq|adab|dawah|speaking|leadership|parent|community/i', $haystack)) {
            $depts[] = 'education';
        }

        if (empty($depts)) {
            $catCode = $course->category ? strtoupper((string) $course->category->code) : '';
            $catFallback = [
                'QT' => ['quranic-studies'],
                'IS' => ['fiqh'],
                'AU' => ['arabic'],
                'WS' => ['education'],
            ];
            $depts = $catFallback[$catCode] ?? ['education'];
        }

        $types = [];
        if (strpos($haystack, 'diploma') !== false || preg_match('/year|12 month/i', $haystack)) {
            $types[] = 'diploma';
        }
        if (strpos($haystack, 'certificate') !== false) {
            $types[] = 'certificate';
        }
        if (strpos($haystack, 'workshop') !== false) {
            $types[] = 'workshop';
        }
        if (strpos($haystack, 'master') !== false) {
            $types[] = 'master-class';
        }
        if (preg_match('/day|week|3 month|5 month|6 month|short/i', $haystack)) {
            $types[] = 'short-course';
        }
        if (($course->gender_eligibility ?? '') === 'sisters_only' || preg_match('/sister|women|alima/i', $haystack)) {
            $types[] = 'womens-programs';
        }
        if (preg_match('/child|kid|qaida|hifz/i', $haystack)) {
            $types[] = 'childrens-programs';
        }
        if (empty($types)) {
            $types[] = 'certificate';
        }

        return [
            'departments' => array_values(array_unique($depts)),
            'program_types' => array_values(array_unique($types)),
        ];
    }

    /**
     * Check whether a course matches the active server/client filter criteria.
     */
    public static function matchesFilter(
        MyClass $course,
        array $meta,
        string $department = '',
        string $type = '',
        string $search = '',
        string $categoryCode = ''
    ): bool {
        if ($department !== '' && $department !== 'all' && !in_array($department, $meta['departments'], true)) {
            return false;
        }
        if ($type !== '' && $type !== 'all' && !in_array($type, $meta['program_types'], true)) {
            return false;
        }
        if ($categoryCode !== '') {
            $courseCat = $course->category ? strtoupper((string) $course->category->code) : '';
            if ($courseCat !== strtoupper($categoryCode)) {
                return false;
            }
        }
        if ($search !== '') {
            $haystack = strtolower($course->name . ' ' . ($course->subtitle ?? '') . ' ' . ($course->overview ?? ''));
            if (strpos($haystack, strtolower($search)) === false) {
                return false;
            }
        }

        return true;
    }
}
