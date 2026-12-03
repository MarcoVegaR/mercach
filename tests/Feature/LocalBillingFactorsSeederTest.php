<?php

declare(strict_types=1);

use App\Models\Local;
use Database\Seeders\LocalBillingFactorsSeeder;
use Database\Seeders\LocalsSeeder;

beforeEach(function (): void {
    $this->seed(LocalsSeeder::class);
});

it('loads the 504 reviewed factors without changing other local data', function (): void {
    $this->travel(1)->day();

    $before = Local::withTrashed()->orderBy('id')->get()->toArray();

    $this->seed(LocalBillingFactorsSeeder::class);

    $locals = Local::withTrashed()->orderBy('id')->get();
    $after = $locals->toArray();

    expect($locals->whereNotNull('billing_factor')->count())->toBe(504)
        ->and($locals->whereNotNull('billing_factor')->countBy('billing_factor')->sortKeys()->all())->toBe([
            '1.50' => 75,
            '2.50' => 257,
            '15.00' => 2,
            '18.00' => 81,
            '20.00' => 24,
            '30.00' => 45,
            '35.00' => 2,
            '50.00' => 13,
            '150.00' => 1,
            '200.00' => 3,
            '300.00' => 1,
        ]);

    $factors = $locals->pluck('billing_factor', 'code');
    expect($factors['A-01'])->toBe('20.00')
        ->and($factors['A-04'])->toBe('2.50')
        ->and($factors['CM-18'])->toBe('1.50')
        ->and($factors['DM-22'])->toBe('30.00')
        ->and($factors['LOCAL 6'])->toBe('200.00')
        ->and($factors['LOCAL 7'])->toBe('200.00')
        ->and($factors['LOCAL 8'])->toBe('200.00')
        ->and($factors['LOCAL TERRAZA'])->toBe('300.00')
        ->and($factors['OFICINA TERRAZA'])->toBe('150.00');

    foreach (['A-34', 'C-26', 'E-10', 'CM-03', 'D-01', 'DM-07', 'G-02', 'HM-26'] as $excludedCode) {
        expect($factors[$excludedCode])->toBeNull();
    }

    expect(array_map(fn (array $local): array => array_replace($local, ['billing_factor' => null]), $after))
        ->toBe($before);

    $this->seed(LocalBillingFactorsSeeder::class);

    expect(Local::withTrashed()->orderBy('id')->get()->toArray())->toBe($after);
});

it('aborts without updating factors if a reviewed local was deleted', function (): void {
    Local::query()->where('code', 'A-01')->delete();

    expect(fn () => $this->seed(LocalBillingFactorsSeeder::class))
        ->toThrow(RuntimeException::class, 'Locales no encontrados: A-01');

    expect(Local::withTrashed()->whereNotNull('billing_factor')->count())->toBe(0);
});

it('aborts without updating factors if an existing factor differs', function (): void {
    Local::query()->where('code', 'OFICINA TERRAZA')->toBase()->update(['billing_factor' => '99.50']);

    expect(fn () => $this->seed(LocalBillingFactorsSeeder::class))
        ->toThrow(RuntimeException::class, 'Locales con un factor diferente al esperado (150.00): OFICINA TERRAZA');

    expect(Local::query()->whereNotNull('billing_factor')->pluck('billing_factor', 'code')->all())
        ->toBe(['OFICINA TERRAZA' => '99.50']);
});
