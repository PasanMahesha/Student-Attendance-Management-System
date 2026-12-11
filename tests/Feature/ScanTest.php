<?php

namespace Tests\Feature;

use App\Mail\PaymentStatusChanged;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_scan_marks_attendance_and_reports_unpaid(): void
    {
        $admin = User::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin)->postJson('/scan', ['token' => $student->qr_token])
            ->assertOk()
            ->assertJson(['paid' => false, 'already_marked' => false, 'student' => ['id' => $student->id]]);

        $this->assertDatabaseHas('attendances', ['student_id' => $student->id, 'source' => 'scan', 'marked_by' => $admin->id]);
    }

    public function test_scanning_twice_on_same_day_marks_attendance_once(): void
    {
        $admin = User::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin)->postJson('/scan', ['token' => $student->qr_token]);
        $this->actingAs($admin)->postJson('/scan', ['token' => $student->qr_token])->assertJson(['already_marked' => true]);

        $this->assertSame(1, $student->attendances()->count());
    }

    public function test_scan_reports_paid_when_current_month_is_paid(): void
    {
        $student = Student::factory()->create();
        Payment::create(['student_id' => $student->id, 'month' => Payment::currentMonth(), 'paid_on' => today()]);

        $this->actingAs(User::factory()->create())->postJson('/scan', ['token' => $student->qr_token])
            ->assertJson(['paid' => true]);
    }

    public function test_unknown_qr_returns_not_found(): void
    {
        $this->actingAs(User::factory()->create())->postJson('/scan', ['token' => 'not-a-student'])
            ->assertNotFound();
    }

    public function test_pay_now_marks_month_paid_and_emails_student_and_super_admin(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $admin = User::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin)->postJson(route('students.pay-now', $student))->assertOk()->assertJson(['paid' => true]);

        $this->assertDatabaseHas('payments', ['student_id' => $student->id, 'month' => Payment::currentMonth(), 'marked_by' => $admin->id]);
        $this->assertTrue($student->isPaid());
        Mail::assertQueued(PaymentStatusChanged::class, fn ($mail) => $mail->paid
            && $mail->hasTo($student->email)
            && $mail->hasCc($superAdmin->email));
    }

    public function test_pay_now_twice_creates_one_payment_and_one_email(): void
    {
        Mail::fake();
        $admin = User::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($admin)->postJson(route('students.pay-now', $student));
        $this->actingAs($admin)->postJson(route('students.pay-now', $student));

        $this->assertSame(1, $student->payments()->count());
        Mail::assertQueuedCount(1);
    }
}
