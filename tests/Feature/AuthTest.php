<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/students')->assertRedirect('/login');
    }

    public function test_user_can_log_in_and_see_batch_tiles(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('home'));

        $this->get('/')->assertOk()->assertSeeInOrder(['2027 Batch', '2028 Batch', '2029 Batch', 'All Students']);
    }

    public function test_wrong_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_super_admin_can_change_own_password(): void
    {
        $user = User::factory()->superAdmin()->create(['password' => 'old-password']);

        $this->actingAs($user)->put('/account/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertRedirect(route('home'));

        $this->assertTrue(password_verify('new-password', $user->fresh()->password));
    }

    public function test_admin_cannot_change_own_password(): void
    {
        $admin = User::factory()->create(['password' => 'old-password']);

        $this->actingAs($admin)->get('/account/password')->assertForbidden();
        $this->actingAs($admin)->put('/account/password', [
            'current_password' => 'old-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertForbidden();

        $this->assertTrue(password_verify('old-password', $admin->fresh()->password));
    }
}
