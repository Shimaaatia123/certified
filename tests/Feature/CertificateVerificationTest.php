<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function makeCertificate(string $status = 'valid'): Certificate
    {
        $user = User::factory()->create(['name' => 'Demo Student']);

        $course = Course::create([
            'title_ar'       => 'لارافيل',
            'title_en'       => 'Laravel Basics',
            'description_ar' => 'وصف',
            'description_en' => 'Description',
        ]);

        return Certificate::create([
            'user_id'          => $user->id,
            'course_id'        => $course->id,
            'certificate_code' => 'CERT-TEST1234',
            'issue_date'       => '2026-01-15',
            'status'           => $status,
        ]);
    }

    public function test_verify_requires_a_certificate_id(): void
    {
        $this->getJson('/api/certificates/verify')
            ->assertStatus(400)
            ->assertJson([
                'success' => false,
                'message' => 'Certificate ID is required.',
            ]);
    }

    public function test_verify_returns_404_for_unknown_certificate(): void
    {
        $this->getJson('/api/certificates/verify?certificate_id=CERT-DOESNOTEXIST')
            ->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Certificate not found.',
            ]);
    }

    public function test_verify_returns_details_for_a_valid_certificate(): void
    {
        $certificate = $this->makeCertificate('valid');

        $expectedHash = hash(
            'sha256',
            $certificate->certificate_code
            . '|' . $certificate->user_id
            . '|' . $certificate->course_id
            . '|' . $certificate->issue_date
        );

        $this->getJson('/api/certificates/verify?certificate_id=CERT-TEST1234')
            ->assertStatus(200)
            ->assertJson([
                'success'     => true,
                'certificate' => [
                    'student' => 'Demo Student',
                    'course'  => $certificate->course->title,
                    'status'  => 'VALID',
                    'hash'    => $expectedHash,
                ],
            ]);
    }

    public function test_verify_reports_a_revoked_certificate_as_revoked(): void
    {
        $this->makeCertificate('revoked');

        $this->getJson('/api/certificates/verify?certificate_id=CERT-TEST1234')
            ->assertStatus(200)
            ->assertJsonPath('certificate.status', 'REVOKED');
    }
}