<?php

declare(strict_types=1);

use App\Models\Local;
use App\Models\LocalLocation;
use App\Models\LocalStatus;
use App\Models\LocalType;
use App\Models\Market;
use App\Models\User;
use Database\Seeders\PermissionsSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(PermissionsSeeder::class);
    $user = User::factory()->create();
    $user->assignRole('admin');
    $this->actingAs($user);

    $this->localData = [
        'code' => 'A-01',
        'name' => 'Local de prueba',
        'market_id' => Market::create(['code' => 'M1', 'name' => 'Mercado', 'address' => 'Dirección', 'is_active' => true])->id,
        'local_type_id' => LocalType::create(['code' => 'LT1', 'name' => 'Tipo', 'is_active' => true])->id,
        'local_location_id' => LocalLocation::create(['code' => 'LOC1', 'name' => 'Ubicación', 'is_active' => true])->id,
        'area_m2' => 12.5,
        'is_active' => true,
    ];
    $this->status = LocalStatus::create(['code' => 'DISP', 'name' => 'Disponible', 'is_active' => true]);
});

it('stores a billing factor when creating a local', function () {
    $this->post(route('catalogs.local.store'), [...$this->localData, 'billing_factor' => '18.50'])
        ->assertRedirect(route('catalogs.local.index'));

    expect(Local::query()->where('code', 'A-01')->firstOrFail()->billing_factor)->toBe('18.50');
});

it('updates a local with a legacy code and distinguishes zero from an undefined factor', function () {
    $payload = [...$this->localData, 'code' => 'GM-04A'];
    $local = Local::create([...$payload, 'local_status_id' => $this->status->id, 'billing_factor' => '18.00']);
    $updateRoute = route('catalogs.local.update', $local);

    $this->get(route('catalogs.local.edit', $local))
        ->assertInertia(fn (Assert $page) => $page->where('model.billing_factor', '18.00'));

    $this->put($updateRoute, $payload)->assertRedirect(route('catalogs.local.index'));
    expect($local->refresh()->billing_factor)->toBe('18.00');

    $this->put($updateRoute, [...$payload, 'billing_factor' => '0'])
        ->assertRedirect(route('catalogs.local.index'));
    expect($local->refresh()->code)->toBe('GM-04A')
        ->and($local->billing_factor)->toBe('0.00');

    $this->get(route('catalogs.local.show', $local))
        ->assertInertia(fn (Assert $page) => $page->where('item.billing_factor', '0.00'));

    $this->put($updateRoute, [...$payload, 'billing_factor' => null])
        ->assertRedirect(route('catalogs.local.index'));
    expect($local->refresh()->billing_factor)->toBeNull();
});

it('rejects invalid billing factors and changes to invalid codes', function (string $factor) {
    $local = Local::create([...$this->localData, 'local_status_id' => $this->status->id, 'billing_factor' => '18.00']);
    $payload = [...$this->localData, 'code' => 'GM-04A', 'billing_factor' => $factor];

    $this->put(route('catalogs.local.update', $local), $payload)
        ->assertInvalid(['code', 'billing_factor']);

    expect($local->refresh()->code)->toBe('A-01')
        ->and($local->billing_factor)->toBe('18.00');
})->with(['negative' => '-0.01', 'excess precision' => '1.234', 'out of range' => '1000000']);
