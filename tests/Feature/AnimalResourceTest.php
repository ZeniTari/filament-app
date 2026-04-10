<?php

use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admin to access animal resource pages', function () {
    $admin = User::factory()->admin()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($admin)
        ->get(route('filament.admin.resources.animals.index'))
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get(route('filament.admin.resources.animals.create'))
        ->assertSuccessful();

    $this->actingAs($admin)
        ->get(route('filament.admin.resources.animals.edit', ['record' => $animal]))
        ->assertSuccessful();
});

it('blocks volunteer from create page but allows list and edit', function () {
    $volunteer = User::factory()->volunteer()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($volunteer)
        ->get(route('filament.admin.resources.animals.index'))
        ->assertSuccessful();

    $this->actingAs($volunteer)
        ->get(route('filament.admin.resources.animals.edit', ['record' => $animal]))
        ->assertSuccessful();

    $this->actingAs($volunteer)
        ->get(route('filament.admin.resources.animals.create'))
        ->assertForbidden();
});
