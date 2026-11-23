<?php

use App\Models\Category;
use App\Models\Medicine;
use Database\Seeders\CategorySeeder;
use Database\Seeders\MedicineSeeder;
use Illuminate\Support\Str;

test('category can be created with uuid as primary key', function () {
    $category = Category::factory()->create([
        'name' => 'Antibiotik',
        'description' => 'Untuk infeksi bakteri',
    ]);

    expect($category->uuid)->not->toBeNull()
        ->and(Str::isUuid($category->uuid))->toBeTrue()
        ->and($category->getKeyName())->toBe('uuid')
        ->and($category->name)->toBe('Antibiotik');
});

test('medicine can be created with uuid and belongs to category via category_uuid', function () {
    $category = Category::factory()->create();

    $medicine = Medicine::factory()->create([
        'category_uuid' => $category->uuid,
        'name' => 'Amoxicillin 500mg',
        'description' => 'Antibiotik oral',
    ]);

    expect($medicine->uuid)->not->toBeNull()
        ->and(Str::isUuid($medicine->uuid))->toBeTrue()
        ->and($medicine->getKeyName())->toBe('uuid')
        ->and($medicine->category_uuid)->toBe($category->uuid)
        ->and($medicine->category->uuid)->toBe($category->uuid)
        ->and($category->medicines)->toHaveCount(1)
        ->and($category->medicines->first()->uuid)->toBe($medicine->uuid);
});

test('category and medicine seeders seed sample records', function () {
    $this->seed(CategorySeeder::class);
    $this->seed(MedicineSeeder::class);

    expect(Category::count())->toBeGreaterThan(0)
        ->and(Medicine::count())->toBeGreaterThan(0);

    $paracetamol = Medicine::where('name', 'Paracetamol 500mg')->first();
    expect($paracetamol)->not->toBeNull()
        ->and(Str::isUuid($paracetamol->uuid))->toBeTrue()
        ->and($paracetamol->category)->not->toBeNull()
        ->and($paracetamol->category->name)->toBe('Analgesik & Antipiretik');
});
