<?php

use App\Models\Category;
use App\Models\Medicine;
use App\Models\User;

test('guest cannot access categories index', function () {
    $response = $this->get(route('categories.index'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can view categories index', function () {
    $user = User::factory()->create();
    Category::factory()->count(3)->create();

    $response = $this->actingAs($user)->get(route('categories.index'));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('categories/Index')
        ->has('categories', 3)
    );
});

test('authenticated user can create a category', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('categories.store'), [
        'name' => 'Antiseptik Baru',
        'description' => 'Untuk pencegahan infeksi luka luar',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('categories', [
        'name' => 'Antiseptik Baru',
        'description' => 'Untuk pencegahan infeksi luka luar',
    ]);
});

test('authenticated user can update a category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create([
        'name' => 'Kategori Lama',
    ]);

    $response = $this->actingAs($user)->put(route('categories.update', $category), [
        'name' => 'Kategori Baru',
        'description' => 'Deskripsi baru',
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('categories', [
        'uuid' => $category->uuid,
        'name' => 'Kategori Baru',
        'description' => 'Deskripsi baru',
    ]);
});

test('authenticated user can delete a category', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();

    $response = $this->actingAs($user)->delete(route('categories.destroy', $category));

    $response->assertRedirect();
    $this->assertDatabaseMissing('categories', [
        'uuid' => $category->uuid,
    ]);
});

test('authenticated user can view category detail', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create([
        'name' => 'Antibiotik Detail',
    ]);
    Medicine::factory()->count(2)->create([
        'category_uuid' => $category->uuid,
    ]);

    $response = $this->actingAs($user)->get(route('categories.show', $category));

    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('categories/Show')
        ->where('category.uuid', $category->uuid)
        ->where('category.name', 'Antibiotik Detail')
        ->has('category.medicines', 2)
    );
});
