<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\ServiceRecord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ServiceRecordTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_create_service_record_screen()
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)
            ->get(route('service-records.create', $vehicle));

        $response->assertStatus(200);
        $response->assertSee('Catat Servis Baru');
    }

    public function test_user_can_store_service_record()
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->create(['user_id' => $user->id]);

        $serviceData = [
            'service_date' => '2023-10-01',
            'service_type' => 'routine',
            'cost' => '500000',
            'description' => 'Oil change',
            'next_service_date' => '2024-01-01',
        ];

        $response = $this->actingAs($user)
            ->post(route('service-records.store', $vehicle), $serviceData);

        $response->assertRedirect(route('vehicles.show', $vehicle));
        $this->assertDatabaseHas('service_records', [
            'vehicle_id' => $vehicle->id,
            'description' => 'Oil change',
            'cost' => 500000,
        ]);
    }

    public function test_user_cannot_add_service_to_others_vehicle()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $vehicle = Vehicle::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)
            ->get(route('service-records.create', $vehicle));

        $response->assertStatus(403);
    }
}
