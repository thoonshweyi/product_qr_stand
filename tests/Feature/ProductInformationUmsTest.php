<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ProductInformationUmsTest extends TestCase
{
    use RefreshDatabase;

    private const EMPLOYEE = ['emp_code' => 'TEST-001'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['ums.api_secret_key' => 'test-only-key']);
        $this->withHeader('X-UMS-API-KEY', 'test-only-key');

        foreach (['roles' => ['Viewer', 'Editor'], 'departments' => ['System Development'],
            'categories' => ['01-Cement and Block', '02-Steel']] as $table => $names) {
            foreach ($names as $name) {
                DB::table($table)->insert(['name' => $name, 'slug' => str($name)->slug()->toString(),
                    'status_id' => 3, 'user_id' => 1]);
            }
        }
        foreach (['MM-101', 'MM-102'] as $code) {
            DB::table('branches')->insert(['branch_code' => $code, 'branch_name' => $code,
                'branch_short_name' => $code, 'status_id' => 3]);
        }
    }

    private function payload(): array
    {
        return self::EMPLOYEE + [
            'role_name' => 'Viewer',
            'branch_shortcodes' => ['MM-102', 'MM-101'],
            'categories' => ['02-Steel'],
            'employee' => ['name' => 'Test Employee', 'department' => 'System Development', 'position' => 'Officer'],
        ];
    }

    private function callUms(string $action, array $data = self::EMPLOYEE): TestResponse
    {
        return $this->postJson('/api/ums/users/'.$action, $data);
    }

    public function test_central_activation_replaces_access_and_preserves_credentials(): void
    {
        $this->callUms('access-check')->assertOk()->assertJsonPath('data.account_status', 'not_found')
            ->assertJsonPath('data.has_access', false);
        $this->callUms('active', $this->payload())->assertOk()->assertJsonPath('data.status', 1)
            ->assertJsonPath('message', 'User created successfully.');
        $user = User::sole();
        $this->assertNull($user->email);
        $this->assertTrue(Hash::check('TEST-001', $user->password));
        $this->assertSame('MM-102', $user->branch->branch_code);
        $this->assertSame('System Development', $user->department->name);
        $this->assertEqualsCanonicalizing(['MM-101', 'MM-102'], $user->branches->pluck('branch_code')->all());
        $this->assertSame(['Viewer'], $user->roles->pluck('name')->all());
        $this->assertSame(['02-Steel'], $user->categories->pluck('name')->all());
        $this->callUms('access-check')->assertOk()->assertJsonPath('data.account_status', 'active')
            ->assertJsonPath('data.has_access', true);

        $user->update(['password' => 'changed-password', 'email' => 'test@example.com']);
        $hash = $user->password;
        $update = self::EMPLOYEE + ['role_name' => 'Editor', 'branch_shortcodes' => ['MM-101']];
        $this->callUms('active', $update)->assertOk()->assertJsonPath('message', 'User access updated successfully.');
        $user->refresh();
        $this->assertSame($hash, $user->password);
        $this->assertSame('test@example.com', $user->email);
        $this->assertSame(['Editor'], $user->roles->pluck('name')->all());
        $this->assertSame(['MM-101'], $user->branches->pluck('branch_code')->all());
        $this->assertSame(['02-Steel'], $user->categories->pluck('name')->all());
        $this->callUms('active', $update + ['categories' => []])->assertOk();
        $this->assertDatabaseCount('user_categories', 0);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_deactivation_blocks_sessions_and_both_logins_until_reactivation(): void
    {
        $this->callUms('inactive')->assertNotFound();
        $user = User::factory()->create(['employee_id' => 'TEST-001']);
        $this->actingAs($user);
        $this->callUms('inactive')->assertOk()->assertJsonPath('data.status', 0);
        $this->assertSame(2, $user->refresh()->status_id);
        $this->assertNull($user->remember_token);
        $this->getJson('/profile')->assertForbidden();
        $this->assertGuest();
        $this->callUms('inactive')->assertOk()->assertJsonPath('message', 'User is already inactive.');
        $this->callUms('access-check')->assertOk()->assertJsonPath('data.account_status', 'inactive')
            ->assertJsonPath('data.has_access', false);
        foreach ([$user->employee_id, $user->email] as $username) {
            $this->post('/login', ['username' => $username, 'password' => 'password'])->assertSessionHasErrors('username');
            $this->assertGuest();
        }
        $this->callUms('active', $this->payload())->assertOk();
        $this->post('/login', ['username' => 'TEST-001', 'password' => 'password']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_mappings_and_missing_employee_do_not_create_accounts(): void
    {
        $payload = $this->payload();
        foreach ([
            ['role_name' => 'Unknown'],
            ['branch_shortcodes' => ['MM-101', 'MM-999']],
            ['categories' => ['02-Steel', 'Unknown']],
            ['employee' => ['department' => 'Unknown'] + $payload['employee']],
            ['emp_code' => '1234567890123'],
        ] as $invalid) {
            $this->callUms('active', $invalid + $payload)->assertUnprocessable();
        }
        unset($payload['employee']);
        $this->callUms('active', $payload)->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_disabled_and_ambiguous_mappings_preserve_the_previous_access(): void
    {
        $this->callUms('active', $this->payload())->assertOk();
        $user = User::sole();
        DB::table('roles')->where('name', 'Editor')->update(['status_id' => 4]);
        $this->callUms('active', ['role_name' => 'Editor'] + $this->payload())->assertUnprocessable();

        DB::table('branches')->insert([
            'branch_name' => 'Duplicate', 'branch_code' => 'MM-101', 'branch_short_name' => 'DUP', 'status_id' => 3,
        ]);
        $this->callUms('active', ['categories' => []] + $this->payload())->assertStatus(409);
        $this->assertSame(['Viewer'], $user->roles->pluck('name')->all());
        $this->assertSame(['02-Steel'], $user->categories->pluck('name')->all());
        $this->assertCount(2, $user->branches);
    }

    public function test_existing_inactive_browser_session_is_signed_out(): void
    {
        $user = User::factory()->create(['status_id' => User::STATUS_INACTIVE]);
        $this->actingAs($user)->get('/dashboards')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_ambiguous_employee_is_rejected_for_every_ums_action(): void
    {
        User::factory()->count(2)->create(['employee_id' => 'TEST-001']);
        foreach (['active', 'inactive', 'access-check'] as $action) {
            $this->callUms($action, $this->payload())->assertStatus(409);
        }
        $this->assertSame(2, User::where('status_id', 1)->count());
    }

    public function test_ums_rejects_bad_keys_and_unknown_status(): void
    {
        $this->withHeader('X-UMS-API-KEY', 'wrong')->callUms('active', $this->payload())->assertUnauthorized();
        $this->assertDatabaseCount('users', 0);
        User::factory()->create(['employee_id' => 'TEST-001', 'status_id' => null]);
        $this->withHeader('X-UMS-API-KEY', 'test-only-key')->callUms('access-check')
            ->assertStatus(409)->assertJsonPath('data.account_status', 'unknown')->assertJsonPath('data.has_access', null);
    }
}
