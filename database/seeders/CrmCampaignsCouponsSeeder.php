<?php

namespace Database\Seeders;

use App\Models\AiLead;
use App\Models\Community;
use App\Models\CommunityMessage;
use App\Models\Coupon;
use App\Models\EmailCampaign;
use App\Models\Enquiry;
use App\Models\MyClass;
use App\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CrmCampaignsCouponsSeeder extends Seeder
{
    public function run()
    {
        $admin = User::whereIn('user_type', ['admin', 'super_admin'])->first();
        $adminId = $admin ? $admin->id : 1;

        // 1. Seed Enquiries
        if (Enquiry::count() === 0) {
            Enquiry::create([
                'name' => 'Zaid Khan',
                'phone' => '+91 98765 43210',
                'email' => 'zaid.khan@gmail.com',
                'message' => 'Assalamu Alaikum, I want to inquire about the Tafseer-ul-Qur\'an weekend batch timings and monthly fee structure.',
                'status' => 'new',
            ]);

            Enquiry::create([
                'name' => 'Fatima Zahra',
                'phone' => '+91 91234 56789',
                'email' => 'fatima.z@outlook.com',
                'message' => 'Can sisters join the Tajweed diploma online from the UK? Are the timings flexible or recorded?',
                'status' => 'contacted',
            ]);

            Enquiry::create([
                'name' => 'Mohammad Umar',
                'phone' => '+91 98111 22334',
                'email' => 'umar.m@yahoo.com',
                'message' => 'Need guidance regarding official Sanad digital certificate verification and syllabus.',
                'status' => 'resolved',
            ]);
        }

        // 2. Seed AI Leads
        if (AiLead::count() === 0) {
            $class = MyClass::first();
            AiLead::create([
                'name' => 'Amina Begum',
                'phone' => '+91 99887 76655',
                'email' => 'amina.begum@gmail.com',
                'course_name' => $class ? $class->name : 'Diploma in Tajweed-e-Quran',
                'my_class_id' => $class ? $class->id : null,
                'source' => 'ai_assistant',
                'status' => 'new',
                'notes' => 'Asked AI assistant about sisters-only live timings and course certification.',
                'last_activity' => Carbon::now()->subHours(2),
            ]);

            AiLead::create([
                'name' => 'Hamza Sheikh',
                'phone' => '+91 97766 55443',
                'email' => 'hamza.s@gmail.com',
                'course_name' => 'Tafseer-ul-Qur\'an — Weekend Program',
                'source' => 'checkout_abandoned',
                'status' => 'contacted',
                'notes' => 'Reached payment checkout page but dropped off before entering card details.',
                'last_activity' => Carbon::now()->subHours(12),
            ]);

            AiLead::create([
                'name' => 'Bilal Qureshi',
                'phone' => '+91 96655 44332',
                'email' => 'bilal.q@hotmail.com',
                'course_name' => 'Certificate in Basic Arabic Reading',
                'source' => 'whatsapp_widget',
                'status' => 'converted',
                'notes' => 'Contacted through WhatsApp floating pill, successfully completed enrollment.',
                'last_activity' => Carbon::now()->subDays(1),
            ]);
        }

        // 3. Seed Email Campaigns
        if (EmailCampaign::count() === 0) {
            EmailCampaign::create([
                'title' => 'Ramadan Early Bird Admission Drive',
                'subject' => 'Special Ramadan Scholarship & 50% Off on Tafseer Programs',
                'target_audience' => 'all_learners',
                'message' => '<p>Assalamu Alaikum wa Rahmatullahi wa Barakatuh,</p><p>We are delighted to announce our special Ramadan Scholarship for students at <strong>AL-TAQWA Institute</strong>. Enroll this week to receive a 50% fee discount and unlock access to live evening halqas.</p><p>Barakallahu Feekum,<br><strong>Faculty of Islamic Studies</strong></p>',
                'status' => 'sent',
                'total_sent' => 120,
                'success_count' => 118,
                'failed_count' => 2,
                'created_by' => $adminId,
                'scheduled_at' => Carbon::now()->subDays(2),
            ]);

            EmailCampaign::create([
                'title' => 'Weekly Quranic Reflection & Live Halqa Reminder',
                'subject' => 'Join Ustadh this Sunday: Tafseer of Surah Al-Kahf',
                'target_audience' => 'enrolled_students',
                'message' => '<p>Dear Enrolled Learner,</p><p>Don\'t forget our weekly live interactive halqa this Sunday at 07:30 AM IST. Please review your lecture notes in the student portal before class.</p>',
                'status' => 'sent',
                'total_sent' => 45,
                'success_count' => 45,
                'failed_count' => 0,
                'created_by' => $adminId,
                'scheduled_at' => Carbon::now()->subHours(5),
            ]);
        }

        // 4. Seed Communities & Messages
        if (Community::count() === 0) {
            $c1 = Community::create([
                'name' => 'Tafseer-ul-Qur\'an Weekend Circle',
                'slug' => 'tafseer-weekend-circle',
                'type' => 'group',
                'description' => 'Official student community and discussion circle for the Tafseer-ul-Qur\'an Weekend Program.',
                'is_announcement_only' => false,
                'created_by' => $adminId,
            ]);

            $c2 = Community::create([
                'name' => 'Tajweed & Qira\'ah Academic Halqa',
                'slug' => 'tajweed-qiraah-halqa',
                'type' => 'group',
                'description' => 'Makharij practice, recitation voice-notes, and faculty Q&A.',
                'is_announcement_only' => false,
                'created_by' => $adminId,
            ]);

            $c3 = Community::create([
                'name' => 'Admissions & Academic Advisory Helpdesk',
                'slug' => 'admissions-advisory-helpdesk',
                'type' => 'inbox',
                'description' => 'Direct one-to-one communication between students and the AL-TAQWA academic support desk.',
                'is_announcement_only' => false,
                'created_by' => $adminId,
            ]);

            // Add sample messages to c1
            CommunityMessage::create([
                'community_id' => $c1->id,
                'sender_id' => $adminId,
                'message' => 'Assalamu Alaikum dear students! Welcome to the official Tafseer circle. Lecture notes for Surah Al-Baqarah (Ayah 1-20) have been published.',
                'is_announcement' => true,
                'created_at' => Carbon::now()->subHours(8),
            ]);

            $student = User::where('user_type', 'student')->first();
            if ($student) {
                CommunityMessage::create([
                    'community_id' => $c1->id,
                    'sender_id' => $student->id,
                    'message' => 'Jazakallahu Khair Ustadh! Are the Sunday live recordings available on the student hub?',
                    'is_announcement' => false,
                    'created_at' => Carbon::now()->subHours(6),
                ]);

                CommunityMessage::create([
                    'community_id' => $c1->id,
                    'sender_id' => $adminId,
                    'message' => 'Wa Iyyakum! Yes, recordings are automatically rendered and available within 2 hours after every live halqa.',
                    'is_announcement' => false,
                    'created_at' => Carbon::now()->subHours(4),
                ]);
            }
        }

        // 5. Seed Coupons
        if (Coupon::count() === 0) {
            Coupon::create([
                'code' => 'TAQWA50',
                'discount' => 50,
                'type' => 'percentage',
                'min_order_amount' => 99,
                'max_discount_amount' => 500,
                'used_count' => 14,
                'usage_limit' => 200,
                'valid_from' => Carbon::now()->subDays(10),
                'valid_to' => Carbon::now()->addMonths(6),
                'status' => 'active',
            ]);

            Coupon::create([
                'code' => 'FREE10',
                'discount' => 10,
                'type' => 'percentage',
                'min_order_amount' => 0,
                'used_count' => 28,
                'usage_limit' => 500,
                'valid_from' => Carbon::now()->subDays(15),
                'valid_to' => Carbon::now()->addMonths(12),
                'status' => 'active',
            ]);

            Coupon::create([
                'code' => 'BISMILLAH100',
                'discount' => 100,
                'type' => 'fixed',
                'min_order_amount' => 299,
                'used_count' => 5,
                'usage_limit' => 50,
                'valid_from' => Carbon::now()->subDays(5),
                'valid_to' => Carbon::now()->addMonths(3),
                'status' => 'active',
            ]);
        }

        // 6. Update sample users with realistic last_login_at
        User::whereNull('last_login_at')->update([
            'last_login_at' => Carbon::now()->subDays(rand(0, 5))->subHours(rand(1, 23)),
            'is_active' => true,
        ]);
    }
}
