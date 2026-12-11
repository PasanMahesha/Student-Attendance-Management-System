<?php

namespace Tests\Feature;

use App\Mail\StudentRegistered;
use App\Mail\StudentRemoved;
use App\Models\Batch;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_registers_student_and_qr_email_goes_to_student_and_super_admin(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/students', [
            'batch_id' => Batch::firstWhere('name', '2028 Batch')->id,
            'name' => 'Pasan Herath',
            'email' => 'pasan@example.com',
            'contact_no' => '0771234567',
            'address' => 'Colombo',
        ])->assertRedirect();

        $student = Student::firstWhere('email', 'pasan@example.com');
        $this->assertNotNull($student->qr_token);
        $this->assertSame($admin->id, $student->created_by);
        $this->assertSame('2028 Batch', $student->batch->name);

        Mail::assertQueued(StudentRegistered::class, fn ($mail) => $mail->hasTo('pasan@example.com')
            && $mail->hasCc($superAdmin->email)
            && count($mail->attachments()) === 1);
    }

    public function test_batch_is_required(): void
    {
        $this->actingAs(User::factory()->create())->post('/students', [
            'name' => 'No Batch',
            'email' => 'nobatch@example.com',
            'contact_no' => '0771234567',
        ])->assertSessionHasErrors('batch_id');
    }

    public function test_same_name_and_email_cannot_be_registered_twice(): void
    {
        $batch = Batch::first();
        Student::factory()->create(['name' => 'Pasan Herath', 'email' => 'pasan@example.com']);

        $this->actingAs(User::factory()->create())->post('/students', [
            'batch_id' => $batch->id,
            'name' => ' pasan herath ',
            'email' => 'PASAN@example.com',
            'contact_no' => '0771234567',
        ])->assertSessionHasErrors('name');

        $this->assertSame(1, Student::count());
    }

    public function test_same_email_with_a_different_name_is_allowed(): void
    {
        $batch = Batch::first();
        Student::factory()->create(['name' => 'Pasan Herath', 'email' => 'family@example.com']);

        $this->actingAs(User::factory()->create())->post('/students', [
            'batch_id' => $batch->id,
            'name' => 'Nimal Herath',
            'email' => 'family@example.com',
            'contact_no' => '0771234567',
        ])->assertSessionHasNoErrors();

        $this->assertSame(2, Student::count());
    }

    public function test_editing_a_student_does_not_flag_itself_as_duplicate(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->put(route('students.update', $student), [
            'batch_id' => $student->batch_id,
            'name' => $student->name,
            'email' => $student->email,
            'contact_no' => '0700000000',
        ])->assertSessionHasNoErrors();
    }

    public function test_student_list_can_be_filtered_by_batch(): void
    {
        $b2027 = Batch::firstWhere('name', '2027 Batch');
        $b2028 = Batch::firstWhere('name', '2028 Batch');
        Student::factory()->create(['name' => 'In 2027', 'batch_id' => $b2027->id]);
        Student::factory()->create(['name' => 'In 2028', 'batch_id' => $b2028->id]);

        $this->actingAs(User::factory()->create())->get(route('students.index', ['batch' => $b2027->id]))
            ->assertOk()
            ->assertSee('In 2027')
            ->assertDontSee('In 2028');
    }

    public function test_each_student_gets_a_unique_qr_token(): void
    {
        $tokens = Student::factory(5)->create()->pluck('qr_token');

        $this->assertCount(5, $tokens->unique());
    }

    public function test_student_list_sorts_by_paid_status(): void
    {
        $admin = User::factory()->create();
        $paid = Student::factory()->create(['name' => 'Zara']);
        Student::factory()->create(['name' => 'Amal']);
        Payment::create(['student_id' => $paid->id, 'month' => Payment::currentMonth(), 'paid_on' => today()]);

        $this->actingAs($admin)->get('/students?sort=name')->assertSeeInOrder(['Amal', 'Unpaid', 'Zara', 'Paid']);
        $this->actingAs($admin)->get('/students?sort=paid')->assertSeeInOrder(['Zara', 'Amal']);
        $this->actingAs($admin)->get('/students?sort=unpaid')->assertSeeInOrder(['Amal', 'Zara']);
    }

    public function test_profile_shows_personal_info_and_qr(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('students.show', $student))
            ->assertOk()
            ->assertSee($student->name)
            ->assertSee($student->contact_no)
            ->assertSee('data:image/png;base64', false);
    }

    public function test_admin_can_edit_student(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->put(route('students.update', $student), [
            'batch_id' => $student->batch_id,
            'name' => 'New Name',
            'email' => 'new@example.com',
            'contact_no' => '0700000000',
        ])->assertRedirect(route('students.show', $student));

        $this->assertSame('New Name', $student->fresh()->name);
    }

    public function test_admin_cannot_remove_student(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->delete(route('students.destroy', $student))->assertForbidden();

        $this->assertModelExists($student);
    }

    public function test_super_admin_removes_student_and_emails_are_sent(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $student = Student::factory()->create();

        $this->actingAs($superAdmin)->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index', ['batch' => $student->batch_id]));

        $this->assertModelMissing($student);
        Mail::assertQueued(StudentRemoved::class, fn ($mail) => $mail->hasTo($student->email) && $mail->hasCc($superAdmin->email));
    }

    public function test_qr_code_can_be_downloaded(): void
    {
        $student = Student::factory()->create();

        $this->actingAs(User::factory()->create())->get(route('students.qr', $student))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }
}
