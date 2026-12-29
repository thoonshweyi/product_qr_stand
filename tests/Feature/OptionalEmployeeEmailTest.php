<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OptionalEmployeeEmailTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_be_created_without_email_and_updated_with_blank_email(): void
    {
        $admin = User::factory()->create();
        $role = DB::table('roles')->insertGetId([
            'name' => 'Viewer', 'slug' => 'viewer', 'status_id' => 3, 'user_id' => $admin->id,
        ]);
        $data = [
            'name' => 'Employee', 'employee_id' => 'TEST-001', 'role_id' => $role,
            'branch_id' => 1, 'department_id' => 1, 'status_id' => 1,
        ];

        $this->actingAs($admin)->postJson('/users', $data + ['password' => 'password'])->assertOk();
        $user = User::where('employee_id', 'TEST-001')->firstOrFail();
        $this->assertNull($user->email);

        foreach (['invalid', $admin->email] as $invalid) {
            $this->putJson("/users/{$user->id}", $data + ['email' => $invalid])
                ->assertJsonValidationErrors('email');
        }

        $this->putJson("/users/{$user->id}", $data + ['email' => 'staff@example.com'])->assertOk();
        $this->putJson("/users/{$user->id}", $data)->assertOk();
        $this->assertSame('staff@example.com', $user->refresh()->email);
        $this->putJson("/users/{$user->id}", $data + ['email' => ''])->assertOk();
        $this->assertNull($user->refresh()->email);
    }

    public function test_profile_can_remove_email_only_when_employee_login_is_available(): void
    {
        $user = User::factory()->create();
        $data = ['name' => 'Employee', 'email' => ''];
        $this->actingAs($user)->patch('/profile', $data)->assertSessionHasErrors('email');

        $user->update(['employee_id' => 'TEST-002']);
        $this->patch('/profile', $data)->assertSessionHasNoErrors();
        $this->assertNull($user->refresh()->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_login_and_password_confirmation_use_the_correct_employee_without_email(): void
    {
        User::factory()->create(['employee_id' => 'TEST-003', 'email' => null]);
        $user = User::factory()->create([
            'employee_id' => 'TEST-004', 'email' => null, 'password' => 'second-password',
        ]);

        $this->post('/login', ['username' => 'TEST-004', 'password' => 'second-password']);
        $this->assertAuthenticatedAs($user);
        $this->post('/confirm-password', ['password' => 'password'])->assertSessionHasErrors('password');
        $this->post('/confirm-password', ['password' => 'second-password'])
            ->assertSessionHasNoErrors()->assertSessionHas('auth.password_confirmed_at');
    }
}
