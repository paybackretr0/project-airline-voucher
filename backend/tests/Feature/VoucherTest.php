<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VoucherTest extends TestCase
{
    use RefreshDatabase;

    public function test_check_returns_false_for_new_flight(): void
    {
        $response = $this->postJson('/api/check', [
            'flightNumber' => 'GA102',
            'date' => '2025-07-12',
        ]);

        $response->assertOk()
            ->assertJson(['exists' => false]);
    }

    public function test_generate_creates_voucher_and_returns_seats(): void
    {
        $response = $this->postJson('/api/generate', [
            'name' => 'Sarah',
            'id' => '98123',
            'flightNumber' => 'ID102',
            'date' => '2025-07-12',
            'aircraft' => 'Airbus 320',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'success',
                    'seats',
                ],
            ]);

        $seats = $response->json('data.seats');
        $this->assertCount(3, $seats);

        $this->assertDatabaseHas('vouchers', [
            'flight_number' => 'ID102',
            'flight_date' => '2025-07-12',
        ]);
    }

    public function test_generate_returns_409_for_duplicate_flight_date(): void
    {
        $this->postJson('/api/generate', [
            'name' => 'Sarah',
            'id' => '98123',
            'flightNumber' => 'ID102',
            'date' => '2025-07-12',
            'aircraft' => 'Airbus 320',
        ]);

        $response = $this->postJson('/api/generate', [
            'name' => 'John',
            'id' => '45678',
            'flightNumber' => 'ID102',
            'date' => '2025-07-12',
            'aircraft' => 'Boeing 737 Max',
        ]);

        $response->assertStatus(409)
            ->assertJson([
                'success' => false,
                'message' => 'Vouchers have already been generated for this flight and date.',
            ]);
    }

    public function test_check_returns_true_when_vouchers_exist(): void
    {
        $this->postJson('/api/generate', [
            'name' => 'Sarah',
            'id' => '98123',
            'flightNumber' => 'ID102',
            'date' => '2025-07-12',
            'aircraft' => 'Airbus 320',
        ]);

        $response = $this->postJson('/api/check', [
            'flightNumber' => 'ID102',
            'date' => '2025-07-12',
        ]);

        $response->assertOk()
            ->assertJson(['exists' => true]);
    }

    public function test_generated_seats_are_valid_for_atr(): void
    {
        $validCols = ['A', 'C', 'D', 'F'];

        $response = $this->postJson('/api/generate', [
            'name' => 'Test',
            'id' => '001',
            'flightNumber' => 'AT999',
            'date' => '2025-08-01',
            'aircraft' => 'ATR',
        ]);

        $response->assertStatus(201);
        $seats = $response->json('data.seats');

        foreach ($seats as $seat) {
            preg_match('/^(\d+)([A-Z])$/', $seat, $matches);
            $this->assertNotEmpty($matches, "Seat {$seat} format is invalid.");
            $row = (int) $matches[1];
            $col = $matches[2];
            $this->assertGreaterThanOrEqual(1, $row);
            $this->assertLessThanOrEqual(18, $row);
            $this->assertContains($col, $validCols, "Column {$col} is not valid for ATR.");
        }
    }

    public function test_generated_seats_have_unique_composite_constraint(): void
    {
        $this->postJson('/api/generate', [
            'name' => 'Sarah',
            'id' => '98123',
            'flightNumber' => 'GA102',
            'date' => '2025-07-12',
            'aircraft' => 'Airbus 320',
        ]);

        $this->assertDatabaseHas('vouchers', [
            'flight_number' => 'GA102',
            'flight_date' => '2025-07-12',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        \App\Models\Voucher::create([
            'crew_name' => 'John',
            'crew_id' => '45678',
            'flight_number' => 'GA102',
            'flight_date' => '2025-07-12',
            'aircraft_type' => 'Boeing 737 Max',
            'seat1' => '1A',
            'seat2' => '2B',
            'seat3' => '3C',
        ]);
    }

    public function test_validation_errors_on_missing_fields(): void
    {
        $response = $this->postJson('/api/generate', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'id', 'flightNumber', 'date', 'aircraft']);
    }

    public function test_validation_errors_on_invalid_aircraft(): void
    {
        $response = $this->postJson('/api/generate', [
            'name' => 'Test',
            'id' => '123',
            'flightNumber' => 'FL123',
            'date' => '2025-07-12',
            'aircraft' => 'Boeing 747',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['aircraft']);
    }
}
