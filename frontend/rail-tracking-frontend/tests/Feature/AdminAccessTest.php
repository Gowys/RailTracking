<?php

namespace Tests\Feature;

use App\Models\Train;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_open_admin_panel(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_user_cannot_open_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin')->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_manage_train_status(): void
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        Train::query()->create([
            'TrainNumber' => 'KA123',
            'TrainName' => 'Papandayan',
            'Route' => 'BDO,CMI',
            'Status' => 'Menunggu Konfirmasi',
            'Latitude' => -6.9,
            'Longitude' => 107.6,
        ]);

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Ringkasan operasional');

        $this->get('/admin/trains')->assertOk()->assertSee('Data kereta');
        $this->get('/admin/stations')->assertOk()->assertSee('Data stasiun');
        $this->get('/admin/shipments')->assertOk()->assertSee('Data kiriman');

        $this->patch('/admin/trains/KA123', [
            'Status' => 'Dalam Perjalanan',
            'Latitude' => '-6.91',
            'Longitude' => '107.61',
        ])->assertRedirect();

        $this->assertDatabaseHas('trains', [
            'TrainNumber' => 'KA123',
            'Status' => 'Dalam Perjalanan',
        ]);
    }
}
