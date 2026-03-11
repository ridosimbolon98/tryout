<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_admin_user_cannot_access_admin_user_package_page(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get(route('admin.user-packages.index'));

        $response->assertForbidden();
    }

    public function test_admin_user_can_access_new_admin_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.user-packages.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.tryout-history.index'))
            ->assertOk();
    }
}
