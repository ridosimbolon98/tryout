<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FreePackageAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_directly_activate_free_package_without_checkout(): void
    {
        $user = User::factory()->create();

        $package = Package::create([
            'name' => 'Paket Gratis',
            'description' => 'Paket gratis untuk test',
            'price' => 0,
            'duration_text' => '7 Hari',
            'duration_days' => 7,
            'total_questions' => 10,
            'time_limit_minutes' => 20,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('cart.add', $package));

        $response->assertRedirect(route('my-packages'));

        $this->assertDatabaseHas('payments', [
            'user_id' => $user->id,
            'package_id' => $package->id,
            'total_amount' => 0,
            'status' => 'completed',
        ]);

        $this->assertDatabaseHas('user_packages', [
            'user_id' => $user->id,
            'package_id' => $package->id,
            'is_active' => true,
        ]);
    }
}
