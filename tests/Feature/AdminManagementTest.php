<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Mail\AdminPasswordReset;
use App\Mail\AdminRemoved;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_access_admin_management(): void
    {
        $this->actingAs(User::factory()->create())->get('/admins')->assertForbidden();
    }

    public function test_super_admin_adds_admin(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->post('/admins', [
            'name' => 'A. B. Silva',
            'email' => 'silva@example.com',
            'contact_no' => '0711111111',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect();

        $admin = User::firstWhere('email', 'silva@example.com');
        $this->assertSame(Role::Admin, $admin->role);
    }

    public function test_role_cannot_be_set_through_the_form(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->post('/admins', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'contact_no' => '0711111111',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'super_admin',
        ]);

        $this->assertSame(Role::Admin, User::firstWhere('email', 'sneaky@example.com')->role);
    }

    public function test_super_admin_updates_admin_without_changing_password(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $admin = User::factory()->create(['password' => 'keep-this']);

        $this->actingAs($superAdmin)->put(route('admins.update', $admin), [
            'name' => 'Updated',
            'email' => $admin->email,
            'contact_no' => '0722222222',
        ])->assertRedirect(route('admins.show', $admin));

        $this->assertSame('Updated', $admin->fresh()->name);
        $this->assertTrue(password_verify('keep-this', $admin->fresh()->password));
    }

    public function test_super_admin_removes_admin_and_emails_are_sent(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $admin = User::factory()->create();

        $this->actingAs($superAdmin)->delete(route('admins.destroy', $admin))->assertRedirect(route('admins.index'));

        $this->assertModelMissing($admin);
        Mail::assertQueued(AdminRemoved::class, fn ($mail) => $mail->hasTo($admin->email) && $mail->hasCc($superAdmin->email));
    }

    public function test_super_admin_resets_admin_password_and_sees_it_once(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->superAdmin()->create();
        $admin = User::factory()->create(['password' => 'old-password']);

        $response = $this->actingAs($superAdmin)->post(route('admins.reset-password', $admin))
            ->assertRedirect(route('admins.show', $admin))
            ->assertSessionHas('new_password');

        $newPassword = $response->getSession()->get('new_password');
        $this->assertTrue(password_verify($newPassword, $admin->fresh()->password));
        Mail::assertQueued(AdminPasswordReset::class, fn ($mail) => $mail->hasTo($admin->email)
            && $mail->password === $newPassword);
    }

    public function test_admin_cannot_reset_passwords(): void
    {
        $other = User::factory()->create();

        $this->actingAs(User::factory()->create())->post(route('admins.reset-password', $other))->assertForbidden();
    }

    public function test_super_admin_account_cannot_be_opened_as_an_admin(): void
    {
        $superAdmin = User::factory()->superAdmin()->create();
        $other = User::factory()->superAdmin()->create();

        $this->actingAs($superAdmin)->get(route('admins.show', $other))->assertNotFound();
        $this->actingAs($superAdmin)->delete(route('admins.destroy', $other))->assertNotFound();
    }
}
