<?php

namespace Tests\Feature;

use App\Mail\PaymentStatusChanged;
use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use App\Support\StudentCalendar;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    public function test_calendar_shows_three_months_with_paid_dates_red_over_attendance(): void
    {
        $student = Student::factory()->create();
        Attendance::create(['student_id' => $student->id, 'date' => today()->toDateString(), 'source' => 'scan']);
        Attendance::create(['student_id' => $student->id, 'date' => today()->startOfMonth()->toDateString(), 'source' => 'scan']);
        Payment::create(['student_id' => $student->id, 'month' => Payment::currentMonth(), 'paid_on' => today()]);

        $months = StudentCalendar::for($student);
        $days = collect($months[0]['days'])->keyBy('date');

        $this->assertCount(3, $months);
        $this->assertSame(StudentCalendar::PAID, $days[today()->toDateString()]['state']);
        $this->assertSame(today()->day === 1 ? StudentCalendar::PAID : StudentCalendar::ATTENDED, $days[today()->startOfMonth()->toDateString()]['state']);
        $this->assertTrue($months[0]['paid']);
    }

    public function test_super_admin_can_toggle_attendance(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();
        $date = today()->toDateString();

        $this->actingAs($superAdmin)->post(route('students.attendance.store', $student), ['date' => $date])->assertRedirect();
        $this->assertSame(1, $student->attendances()->count());

        $this->actingAs($superAdmin)->delete(route('students.attendance.destroy', $student), ['date' => $date])->assertRedirect();
        $this->assertSame(0, $student->attendances()->count());
    }

    public function test_super_admin_marks_unpaid_and_emails_are_sent(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();
        Payment::create(['student_id' => $student->id, 'month' => Payment::currentMonth(), 'paid_on' => today()]);

        $this->actingAs($superAdmin)->delete(route('students.payments.destroy', $student), ['date' => today()->toDateString()])
            ->assertRedirect();

        $this->assertFalse($student->isPaid());
        Mail::assertQueued(PaymentStatusChanged::class, fn ($mail) => ! $mail->paid && $mail->hasTo($student->email));
    }

    public function test_super_admin_marks_paid_on_a_past_date(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();
        $date = today()->subMonthNoOverflow()->startOfMonth();

        $this->actingAs($superAdmin)->post(route('students.payments.store', $student), ['date' => $date->toDateString()])
            ->assertRedirect();

        $this->assertTrue($student->hasPaidFor(Payment::monthOf($date)));
        Mail::assertQueued(PaymentStatusChanged::class);
    }

    public function test_future_and_out_of_range_dates_are_rejected(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();

        $this->actingAs($superAdmin)->post(route('students.attendance.store', $student), ['date' => today()->addDay()->toDateString()])
            ->assertSessionHasErrors('date');
        $this->actingAs($superAdmin)->post(route('students.attendance.store', $student), ['date' => today()->subMonths(6)->toDateString()])
            ->assertSessionHasErrors('date');
    }

    public function test_admin_cannot_change_attendance_or_payment_status(): void
    {
        $admin = User::factory()->create();
        $student = Student::factory()->create();
        $date = ['date' => today()->toDateString()];

        $this->actingAs($admin)->post(route('students.attendance.store', $student), $date)->assertForbidden();
        $this->actingAs($admin)->delete(route('students.attendance.destroy', $student), $date)->assertForbidden();
        $this->actingAs($admin)->post(route('students.payments.store', $student), $date)->assertForbidden();
        $this->actingAs($admin)->delete(route('students.payments.destroy', $student), $date)->assertForbidden();
    }

    public function test_prune_command_deletes_records_older_than_retention(): void
    {
        $student = Student::factory()->create();
        $old = today()->startOfMonth()->subMonthsNoOverflow(3);
        Attendance::create(['student_id' => $student->id, 'date' => $old->toDateString(), 'source' => 'scan']);
        Attendance::create(['student_id' => $student->id, 'date' => today()->toDateString(), 'source' => 'scan']);
        Payment::create(['student_id' => $student->id, 'month' => Payment::monthOf($old), 'paid_on' => $old]);

        $this->artisan('sms:prune-records')->assertSuccessful();

        $this->assertSame(1, $student->attendances()->count());
        $this->assertSame(0, $student->payments()->count());
    }
}
