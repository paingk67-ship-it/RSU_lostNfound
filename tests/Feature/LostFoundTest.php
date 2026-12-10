<?php

namespace Tests\Feature;

use App\Models\Item;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LostFoundTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_public_and_successful(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('RIC Lost and Found');
    }

    public function test_guest_cannot_open_report_form(): void
    {
        $response = $this->get(route('items.create'));

        $response->assertRedirectToRoute('login');
    }

    public function test_student_can_submit_a_report(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->post(route('items.store'), [
            'type' => 'lost',
            'name' => 'Blue Backpack',
            'category' => 'Bags',
            'description' => 'A blue backpack with a laptop sleeve.',
            'location' => 'Library',
            'date' => '2026-12-10',
            'contact' => 'student@example.com',
        ]);

        $response->assertRedirectToRoute('my-reports');

        $item = Item::where('name', 'Blue Backpack')->firstOrFail();
        $this->assertSame($student->id, $item->user_id);
        $this->assertSame('open', $item->status);
        $this->assertModelExists($item);
    }

    public function test_student_cannot_open_admin_dashboard(): void
    {
        $student = User::factory()->create(['role' => 'student']);

        $response = $this->actingAs($student)->get(route('admin.dashboard'));

        $response->assertForbidden();
    }

    public function test_admin_can_open_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
    }

    public function test_demo_seeder_does_not_create_accounts_in_production(): void
    {
        $this->app['env'] = 'production';
        config(['demo.seeding_enabled' => true, 'demo.password' => 'local-only-password']);

        $this->app->make(DatabaseSeeder::class)->run();

        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('items', 0);
    }
}
