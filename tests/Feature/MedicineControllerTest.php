<?php

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;

test('guest cannot access medicines index', function () {
    $response = $this->get(route('medicines.index'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can view medicines index', function () {
    $user = User::factory()->create();
    Medicine::factory()->count(3)->create();

    $response = $this->actingAs($user)->get(route('medicines.index'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('medicines/Index')
        ->has('medicines', 3)
        ->has('categories')
    );
});

test('authenticated user can create a medicine', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user)->post(route('medicines.store'), [
        'category_uuid' => $category->uuid,
        'name' => 'Paracetamol 500mg',
        'description' => 'Pereda demam dan nyeri',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('medicines', [
        'category_uuid' => $category->uuid,
        'name' => 'Paracetamol 500mg',
        'description' => 'Pereda demam dan nyeri',
    ]);
});

test('authenticated user can update a medicine', function () {
    $user = User::factory()->create();
    $medicine = Medicine::factory()->create([
        'name' => 'Nama Obat Lama',
    ]);
    $newCategory = Category::factory()->create();

    $response = $this->actingAs($user)->put(route('medicines.update', $medicine), [
        'category_uuid' => $newCategory->uuid,
        'name' => 'Nama Obat Baru',
        'description' => 'Deskripsi obat baru',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('medicines', [
        'uuid' => $medicine->uuid,
        'category_uuid' => $newCategory->uuid,
        'name' => 'Nama Obat Baru',
    ]);
});

test('authenticated user can delete a medicine', function () {
    $user = User::factory()->create();
    $medicine = Medicine::factory()->create();

    $response = $this->actingAs($user)->delete(route('medicines.destroy', $medicine));

    $response->assertRedirect();
    $this->assertDatabaseMissing('medicines', [
        'uuid' => $medicine->uuid,
    ]);
});

test('authenticated user can view medicine detail', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create([
        'name' => 'Analgesik',
    ]);
    $medicine = Medicine::factory()->create([
        'category_uuid' => $category->uuid,
        'name' => 'Paracetamol Detail',
    ]);

    $response = $this->actingAs($user)->get(route('medicines.show', $medicine));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('medicines/Show')
        ->where('medicine.uuid', $medicine->uuid)
        ->where('medicine.name', 'Paracetamol Detail')
        ->where('medicine.category.uuid', $category->uuid)
    );
});
