<?php

namespace Database\Seeders;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoCertificateSeeder extends Seeder
{
    public const VALID_CODE = 'CERT-DEMO-VALID';
    public const REVOKED_CODE = 'CERT-DEMO-REVOKED';

    public function run(): void
    {
        $student = User::firstOrCreate(
            ['email' => 'demo.student@certified.test'],
            ['name' => 'Demo Student', 'password' => Str::random(40)]
        );

        // Reuse an existing course so the public catalogue gets no extra card
        $course = Course::oldest('id')->first() ?? Course::create([
            'title_en' => 'Web Development Basics',
            'title_ar' => 'أساسيات تطوير الويب',
            'description_en' => 'Sample course for the demo certificates.',
            'description_ar' => 'دورة تجريبية للشهادات التوضيحية.',
        ]);

        foreach ([self::VALID_CODE => 'valid', self::REVOKED_CODE => 'revoked'] as $code => $status) {
            Certificate::updateOrCreate(
                ['certificate_code' => $code],
                [
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'issue_date' => '2026-12-01',
                    'status' => $status,
                ]
            );
        }
    }
}