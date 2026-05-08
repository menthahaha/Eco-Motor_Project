<?php

use App\Models\StorageCell;
use App\Models\Tariff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('client can create booking and overlapping booking is rejected', function () {
    $this->seed();

    $client = User::where('email', 'client@ecomotor.ru')->firstOrFail();
    $wheelSet = $client->wheelSets()->firstOrFail();
    $storageCell = StorageCell::where('cell_number', 'A-001')->firstOrFail();
    $tariff = Tariff::where('wheel_type', $wheelSet->type)->firstOrFail();

    Sanctum::actingAs($client);

    $payload = [
        'wheel_set_id' => $wheelSet->id,
        'storage_cell_id' => $storageCell->id,
        'tariff_id' => $tariff->id,
        'start_date' => '2026-05-10',
        'end_date' => '2026-06-10',
        'comment' => 'Тестовое бронирование',
    ];

    $this->postJson('/api/bookings', $payload)
        ->assertCreated()
        ->assertJsonPath('message', 'Бронирование успешно создано')
        ->assertJsonPath('booking.status', 'created')
        ->assertJsonPath('booking.total_price', 568.33);

    $this->postJson('/api/bookings', [
        ...$payload,
        'start_date' => '2026-05-20',
        'end_date' => '2026-06-20',
    ])
        ->assertStatus(422)
        ->assertJsonPath('message', 'Выбранная ячейка недоступна на указанный период');
});

test('client cannot open admin users endpoint', function () {
    $this->seed();

    $client = User::where('email', 'client@ecomotor.ru')->firstOrFail();

    Sanctum::actingAs($client);

    $this->getJson('/api/admin/users')
        ->assertForbidden()
        ->assertJsonPath('message', 'Доступ запрещен');
});

test('admin confirmation and rejection change storage cell status', function () {
    $this->seed();

    $client = User::where('email', 'client@ecomotor.ru')->firstOrFail();
    $admin = User::where('email', 'admin@ecomotor.ru')->firstOrFail();
    $wheelSet = $client->wheelSets()->firstOrFail();
    $tariff = Tariff::where('wheel_type', $wheelSet->type)->firstOrFail();

    Sanctum::actingAs($client);

    $confirmedCell = StorageCell::where('cell_number', 'A-001')->firstOrFail();
    $booking = $this->postJson('/api/bookings', [
        'wheel_set_id' => $wheelSet->id,
        'storage_cell_id' => $confirmedCell->id,
        'tariff_id' => $tariff->id,
        'start_date' => '2026-05-10',
        'end_date' => '2026-06-10',
    ])
        ->assertCreated()
        ->assertJsonPath('booking.status', 'created')
        ->json('booking');

    expect($confirmedCell->fresh()->status)->toBe('reserved');

    Sanctum::actingAs($admin);

    $this->putJson("/api/admin/bookings/{$booking['id']}/status", ['status' => 'confirmed'])
        ->assertOk()
        ->assertJsonPath('booking.status', 'confirmed');

    expect($confirmedCell->fresh()->status)->toBe('occupied');

    Sanctum::actingAs($client);

    $rejectedCell = StorageCell::where('cell_number', 'A-002')->firstOrFail();
    $booking = $this->postJson('/api/bookings', [
        'wheel_set_id' => $wheelSet->id,
        'storage_cell_id' => $rejectedCell->id,
        'tariff_id' => $tariff->id,
        'start_date' => '2026-05-10',
        'end_date' => '2026-06-10',
    ])
        ->assertCreated()
        ->json('booking');

    expect($rejectedCell->fresh()->status)->toBe('reserved');

    Sanctum::actingAs($admin);

    $this->putJson("/api/admin/bookings/{$booking['id']}/status", ['status' => 'cancelled'])
        ->assertOk()
        ->assertJsonPath('booking.status', 'cancelled');

    expect($rejectedCell->fresh()->status)->toBe('free');
});
