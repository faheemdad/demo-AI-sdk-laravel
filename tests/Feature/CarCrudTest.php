<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('cars page is displayed for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('cars.index'))
        ->assertOk();
});

test('user can create a car', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->post(route('cars.store'), [
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2024,
            'color' => 'Blue',
            'registration_number' => 'ABC1234',
            'vin' => '1HGCM82633A123456',
            'mileage' => 12345,
            'price' => 24500.99,
            'fuel_type' => 'petrol',
            'transmission' => 'automatic',
            'notes' => 'Newly added car',
        ]);

    $response->assertRedirect();
    
    $this->assertDatabaseHas('cars', [
        'user_id' => $user->id,
        'make' => 'Toyota',
        'model' => 'Camry',
        'year' => 2024,
        'registration_number' => 'ABC1234',
        'vin' => '1HGCM82633A123456',
        'fuel_type' => 'petrol',
        'transmission' => 'automatic',
    ]);
});

test('user cannot view another users car', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $car = $owner->cars()->create([
        'make' => 'Honda',
        'model' => 'Civic',
        'year' => 2023,
        'color' => 'White',
        'registration_number' => 'OWNER001',
        'vin' => 'JHMFA16586S123456',
        'mileage' => 25000,
        'price' => 18000,
        'fuel_type' => 'petrol',
        'transmission' => 'manual',
        'notes' => 'Owner car',
    ]);

    $this->actingAs($otherUser)
        ->get(route('cars.show', $car))
        ->assertNotFound();
});

test('user can update their own car', function () {
    $user = User::factory()->create();

    $car = $user->cars()->create([
        'make' => 'Nissan',
        'model' => 'Altima',
        'year' => 2022,
        'color' => 'Black',
        'registration_number' => 'UPD001',
        'vin' => '1N4AL3AP9GC123456',
        'mileage' => 40000,
        'price' => 15000,
        'fuel_type' => 'petrol',
        'transmission' => 'automatic',
        'notes' => 'Before update',
    ]);

    $response = $this->actingAs($user)
        ->put(route('cars.update', $car), [
            'make' => 'Nissan',
            'model' => 'Altima',
            'year' => 2022,
            'color' => 'Red',
            'registration_number' => 'UPD001',
            'vin' => '1N4AL3AP9GC123456',
            'mileage' => 40500,
            'price' => 15250.75,
            'fuel_type' => 'petrol',
            'transmission' => 'automatic',
            'notes' => 'Updated note',
        ]);

    $response->assertRedirect(route('cars.show', $car));

    $this->assertDatabaseHas('cars', [
        'id' => $car->id,
        'user_id' => $user->id,
        'color' => 'Red',
        'mileage' => 40500,
        'notes' => 'Updated note',
    ]);
});

test('user can delete their own car', function () {
    $user = User::factory()->create();

    $car = $user->cars()->create([
        'make' => 'Ford',
        'model' => 'Focus',
        'year' => 2021,
        'color' => 'Gray',
        'registration_number' => 'DEL001',
        'vin' => '1FAHP3F26CL123456',
        'mileage' => 50000,
        'price' => 12000,
        'fuel_type' => 'diesel',
        'transmission' => 'manual',
        'notes' => null,
    ]);

    $response = $this->actingAs($user)
        ->delete(route('cars.destroy', $car));

    $response->assertRedirect(route('cars.index'));

    $this->assertDatabaseMissing('cars', [
        'id' => $car->id,
    ]);
});
