<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BatchTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_batches_exist(): void
    {
        $this->assertSame(['2027 Batch', '2028 Batch', '2029 Batch'], Batch::orderBy('name')->pluck('name')->all());
    }

    public function test_home_tiles_show_student_and_paid_counts(): void
    {
        $batch = Batch::firstWhere('name', '2027 Batch');
        $paid = Student::factory()->create(['batch_id' => $batch->id]);
        Student::factory()->create(['batch_id' => $batch->id]);
        Payment::create(['student_id' => $paid->id, 'month' => Payment::currentMonth(), 'paid_on' => today()]);

        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertSeeInOrder(['2027 Batch', '2 students', '1 Paid', '1 Unpaid'])
            ->assertSee(route('students.index', ['batch' => $batch->id]));
    }

    public function test_super_admin_adds_batch(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->post(route('batches.store'), ['name' => '2030 Batch'])
            ->assertRedirect(route('batches.index'));

        $this->assertDatabaseHas('batches', ['name' => '2030 Batch']);
    }

    public function test_duplicate_batch_name_is_rejected(): void
    {
        $this->actingAs(User::factory()->superAdmin()->create())
            ->post(route('batches.store'), ['name' => '2027 Batch'])
            ->assertSessionHasErrors('name');
    }

    public function test_super_admin_removes_empty_batch(): void
    {
        $batch = Batch::create(['name' => '2030 Batch']);

        $this->actingAs(User::factory()->superAdmin()->create())
            ->delete(route('batches.destroy', $batch))
            ->assertRedirect(route('batches.index'));

        $this->assertModelMissing($batch);
    }

    public function test_batch_with_students_cannot_be_removed(): void
    {
        $batch = Batch::first();
        Student::factory()->create(['batch_id' => $batch->id]);

        $this->actingAs(User::factory()->superAdmin()->create())
            ->delete(route('batches.destroy', $batch))
            ->assertSessionHas('error');

        $this->assertModelExists($batch);
    }

    public function test_admin_cannot_manage_batches(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->get(route('batches.index'))->assertForbidden();
        $this->actingAs($admin)->post(route('batches.store'), ['name' => '2030 Batch'])->assertForbidden();
        $this->actingAs($admin)->delete(route('batches.destroy', Batch::first()))->assertForbidden();
    }
}
