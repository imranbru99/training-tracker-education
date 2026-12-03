<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TrainingTrackerEducationRecord;
use App\Models\TrainingTrackerEducationParty;
use App\Models\TrainingTrackerEducationCash;
use App\Models\TrainingTrackerEducationCrew;
use App\Models\TrainingTrackerEducationSupply;
use App\Models\TrainingTrackerEducationDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Riverroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000361',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@training-tracker-education.test'],
            [
                'name' => 'Hana Sato Riverroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000003611',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@training-tracker-education.test'],
            [
                'name' => 'Kenji Suzuki Riverroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000003612',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Riverroom',
            'legal_name' => 'Riverroom Training Tracker Education',
            'tagline' => 'Training Tracker Education in Singapore',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '461 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000361',
            'company_email' => 'hello@training-tracker-education.test',
            'whatsapp' => '6500000361',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'RIVE-0361',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TrainingTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Training Tracker Education record 1 · Hana Sato Riverroom · Riverroom'],
            [
                'student_code' => 'Training Tracker Education record 1 · Hana Sato Riverroom · Riverroom',
                'course_name' => 'Hana Sato Riverroom',
                'session_on' => '2026-12-11',
                'present_flag' => true,
                'reference_code' => 'Singapore Reference 1',
                'location_name' => 'Hana Sato Riverroom'
            ]
        );
        TrainingTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Training Tracker Education record 2 · Kenji Suzuki Riverroom · Riverroom'],
            [
                'student_code' => 'Training Tracker Education record 2 · Kenji Suzuki Riverroom · Riverroom',
                'course_name' => 'Kenji Suzuki Riverroom',
                'session_on' => '2026-12-12',
                'present_flag' => false,
                'reference_code' => 'Singapore Reference 2',
                'location_name' => 'Kenji Suzuki Riverroom'
            ]
        );
        TrainingTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Training Tracker Education record 3 · Mei Sato Riverroom · Riverroom'],
            [
                'student_code' => 'Training Tracker Education record 3 · Mei Sato Riverroom · Riverroom',
                'course_name' => 'Mei Sato Riverroom',
                'session_on' => '2026-12-13',
                'present_flag' => true,
                'reference_code' => 'Singapore Reference 3',
                'location_name' => 'Mei Sato Riverroom'
            ]
        );
        TrainingTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Training Tracker Education record 4 · Sora Suzuki Riverroom · Riverroom'],
            [
                'student_code' => 'Training Tracker Education record 4 · Sora Suzuki Riverroom · Riverroom',
                'course_name' => 'Sora Suzuki Riverroom',
                'session_on' => '2026-12-14',
                'present_flag' => false,
                'reference_code' => 'Singapore Reference 4',
                'location_name' => 'Sora Suzuki Riverroom'
            ]
        );
        TrainingTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Training Tracker Education party 1 · Minh Sato Riverroom · Riverroom'],
            [
                'learner_name' => 'Training Tracker Education party 1 · Minh Sato Riverroom · Riverroom',
                'guardian_name' => 'Minh Sato Riverroom',
                'attendance_pct' => 3,
                'enrolled_on' => '2026-12-11',
                'channel_name' => 'Minh Sato Riverroom',
                'location_name' => 'Minh Sato Riverroom'
            ]
        );
        TrainingTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Training Tracker Education party 2 · Aya Suzuki Riverroom · Riverroom'],
            [
                'learner_name' => 'Training Tracker Education party 2 · Aya Suzuki Riverroom · Riverroom',
                'guardian_name' => 'Aya Suzuki Riverroom',
                'attendance_pct' => 8,
                'enrolled_on' => '2026-12-12',
                'channel_name' => 'Aya Suzuki Riverroom',
                'location_name' => 'Aya Suzuki Riverroom'
            ]
        );
        TrainingTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Training Tracker Education party 3 · Wei Sato Riverroom · Riverroom'],
            [
                'learner_name' => 'Training Tracker Education party 3 · Wei Sato Riverroom · Riverroom',
                'guardian_name' => 'Wei Sato Riverroom',
                'attendance_pct' => 13,
                'enrolled_on' => '2026-12-13',
                'channel_name' => 'Wei Sato Riverroom',
                'location_name' => 'Wei Sato Riverroom'
            ]
        );
        TrainingTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Training Tracker Education party 4 · Haruto Suzuki Riverroom · Riverroom'],
            [
                'learner_name' => 'Training Tracker Education party 4 · Haruto Suzuki Riverroom · Riverroom',
                'guardian_name' => 'Haruto Suzuki Riverroom',
                'attendance_pct' => 18,
                'enrolled_on' => '2026-12-14',
                'channel_name' => 'Haruto Suzuki Riverroom',
                'location_name' => 'Haruto Suzuki Riverroom'
            ]
        );
        TrainingTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Training Tracker Education cash 1 · Linh Sato Riverroom · Riverroom'],
            [
                'reference_code' => 'Training Tracker Education cash 1 · Linh Sato Riverroom · Riverroom',
                'receipt_sent' => true,
                'currency_code' => 'Singapore Currency 1',
                'due_on' => '2026-12-11',
                'net_amount' => 2121.00,
                'tax_amount' => 2121.00
            ]
        );
        TrainingTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Training Tracker Education cash 2 · Jiwoo Suzuki Riverroom · Riverroom'],
            [
                'reference_code' => 'Training Tracker Education cash 2 · Jiwoo Suzuki Riverroom · Riverroom',
                'receipt_sent' => false,
                'currency_code' => 'Singapore Currency 2',
                'due_on' => '2026-12-12',
                'net_amount' => 2145.00,
                'tax_amount' => 2145.00
            ]
        );
        TrainingTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Training Tracker Education cash 3 · An Sato Riverroom · Riverroom'],
            [
                'reference_code' => 'Training Tracker Education cash 3 · An Sato Riverroom · Riverroom',
                'receipt_sent' => true,
                'currency_code' => 'Singapore Currency 3',
                'due_on' => '2026-12-13',
                'net_amount' => 2169.00,
                'tax_amount' => 2169.00
            ]
        );
        TrainingTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Training Tracker Education cash 4 · Riku Suzuki Riverroom · Riverroom'],
            [
                'reference_code' => 'Training Tracker Education cash 4 · Riku Suzuki Riverroom · Riverroom',
                'receipt_sent' => false,
                'currency_code' => 'Singapore Currency 4',
                'due_on' => '2026-12-14',
                'net_amount' => 2193.00,
                'tax_amount' => 2193.00
            ]
        );
        TrainingTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Training Tracker Education crew 1 · Hana Sato Riverroom · Riverroom'],
            [
                'phone_no' => 'Training Tracker Education crew 1 · Hana Sato Riverroom · Riverroom',
                'active_crew' => true,
                'station_name' => 'Hana Sato Riverroom',
                'badge_code' => 'Singapore Badge 1',
                'language_name' => 'Hana Sato Riverroom',
                'hourly_rate' => 2132.00
            ]
        );
        TrainingTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Training Tracker Education crew 2 · Kenji Suzuki Riverroom · Riverroom'],
            [
                'phone_no' => 'Training Tracker Education crew 2 · Kenji Suzuki Riverroom · Riverroom',
                'active_crew' => false,
                'station_name' => 'Kenji Suzuki Riverroom',
                'badge_code' => 'Singapore Badge 2',
                'language_name' => 'Kenji Suzuki Riverroom',
                'hourly_rate' => 2156.00
            ]
        );
        TrainingTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Training Tracker Education crew 3 · Mei Sato Riverroom · Riverroom'],
            [
                'phone_no' => 'Training Tracker Education crew 3 · Mei Sato Riverroom · Riverroom',
                'active_crew' => true,
                'station_name' => 'Mei Sato Riverroom',
                'badge_code' => 'Singapore Badge 3',
                'language_name' => 'Mei Sato Riverroom',
                'hourly_rate' => 2180.00
            ]
        );
        TrainingTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Training Tracker Education crew 4 · Sora Suzuki Riverroom · Riverroom'],
            [
                'phone_no' => 'Training Tracker Education crew 4 · Sora Suzuki Riverroom · Riverroom',
                'active_crew' => false,
                'station_name' => 'Sora Suzuki Riverroom',
                'badge_code' => 'Singapore Badge 4',
                'language_name' => 'Sora Suzuki Riverroom',
                'hourly_rate' => 2204.00
            ]
        );
        TrainingTrackerEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Training Tracker Education supply 1 · Minh Sato Riverroom · Riverroom'],
            [
                'warehouse_name' => 'Training Tracker Education supply 1 · Minh Sato Riverroom · Riverroom',
                'supply_note' => 'Training Tracker Education supply 1 · Minh Sato Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2143.00 SGD. It belongs on the Suppliers · Training Tracker Education book and is not reused by another application.',
                'pack_qty' => 3,
                'lead_days' => 3,
                'next_delivery' => '2026-12-11',
                'preferred' => true
            ]
        );
        TrainingTrackerEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Training Tracker Education supply 2 · Aya Suzuki Riverroom · Riverroom'],
            [
                'warehouse_name' => 'Training Tracker Education supply 2 · Aya Suzuki Riverroom · Riverroom',
                'supply_note' => 'Training Tracker Education supply 2 · Aya Suzuki Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2167.00 SGD. It belongs on the Suppliers · Training Tracker Education book and is not reused by another application.',
                'pack_qty' => 8,
                'lead_days' => 8,
                'next_delivery' => '2026-12-12',
                'preferred' => false
            ]
        );
        TrainingTrackerEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Training Tracker Education supply 3 · Wei Sato Riverroom · Riverroom'],
            [
                'warehouse_name' => 'Training Tracker Education supply 3 · Wei Sato Riverroom · Riverroom',
                'supply_note' => 'Training Tracker Education supply 3 · Wei Sato Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2191.00 SGD. It belongs on the Suppliers · Training Tracker Education book and is not reused by another application.',
                'pack_qty' => 13,
                'lead_days' => 13,
                'next_delivery' => '2026-12-13',
                'preferred' => true
            ]
        );
        TrainingTrackerEducationSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Training Tracker Education supply 4 · Haruto Suzuki Riverroom · Riverroom'],
            [
                'warehouse_name' => 'Training Tracker Education supply 4 · Haruto Suzuki Riverroom · Riverroom',
                'supply_note' => 'Training Tracker Education supply 4 · Haruto Suzuki Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2215.00 SGD. It belongs on the Suppliers · Training Tracker Education book and is not reused by another application.',
                'pack_qty' => 18,
                'lead_days' => 18,
                'next_delivery' => '2026-12-14',
                'preferred' => false
            ]
        );
        TrainingTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Training Tracker Education diary 1 · Linh Sato Riverroom · Riverroom'],
            [
                'owner_name' => 'Training Tracker Education diary 1 · Linh Sato Riverroom · Riverroom',
                'follow_up_on' => '2026-12-11',
                'severity' => 'info',
                'witness_name' => 'Linh Sato Riverroom',
                'public_flag' => true,
                'diary_note' => 'Training Tracker Education diary 1 · Linh Sato Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2154.00 SGD. It belongs on the Diary · Riverroom book and is not reused by another application.'
            ]
        );
        TrainingTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Training Tracker Education diary 2 · Jiwoo Suzuki Riverroom · Riverroom'],
            [
                'owner_name' => 'Training Tracker Education diary 2 · Jiwoo Suzuki Riverroom · Riverroom',
                'follow_up_on' => '2026-12-12',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Suzuki Riverroom',
                'public_flag' => false,
                'diary_note' => 'Training Tracker Education diary 2 · Jiwoo Suzuki Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2178.00 SGD. It belongs on the Diary · Riverroom book and is not reused by another application.'
            ]
        );
        TrainingTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Training Tracker Education diary 3 · An Sato Riverroom · Riverroom'],
            [
                'owner_name' => 'Training Tracker Education diary 3 · An Sato Riverroom · Riverroom',
                'follow_up_on' => '2026-12-13',
                'severity' => 'act',
                'witness_name' => 'An Sato Riverroom',
                'public_flag' => true,
                'diary_note' => 'Training Tracker Education diary 3 · An Sato Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2202.00 SGD. It belongs on the Diary · Riverroom book and is not reused by another application.'
            ]
        );
        TrainingTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Training Tracker Education diary 4 · Riku Suzuki Riverroom · Riverroom'],
            [
                'owner_name' => 'Training Tracker Education diary 4 · Riku Suzuki Riverroom · Riverroom',
                'follow_up_on' => '2026-12-14',
                'severity' => 'stop',
                'witness_name' => 'Riku Suzuki Riverroom',
                'public_flag' => false,
                'diary_note' => 'Training Tracker Education diary 4 · Riku Suzuki Riverroom · Riverroom is a education row for Riverroom in Singapore, Singapore. The amount on this row is 2226.00 SGD. It belongs on the Diary · Riverroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'training-tracker-education-open'],
            [
                'title' => 'How Riverroom opens Training Tracker Education',
                'excerpt' => 'Training Tracker Education is the operating desk Riverroom uses in Singapore for education work: customers, stock, money, and the people on the campus.',
                'body' => 'Riverroom in Singapore runs Training Tracker Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'training-tracker-education-monday'],
            [
                'title' => 'Training Tracker Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Training Tracker Education, then Money · Riverroom, then Diary · Riverroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
