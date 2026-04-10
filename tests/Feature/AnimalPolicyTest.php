<?php

use App\Models\Animal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('allows admin to manage animals', function () {
    $admin = User::factory()->admin()->create();
    $animal = Animal::factory()->create();

    expect($admin->can('viewAny', Animal::class))->toBeTrue();
    expect($admin->can('view', $animal))->toBeTrue();
    expect($admin->can('create', Animal::class))->toBeTrue();
    expect($admin->can('update', $animal))->toBeTrue();
    expect($admin->can('delete', $animal))->toBeTrue();
});

it('limits volunteer permissions for animals', function () {
    $volunteer = User::factory()->volunteer()->create();
    $animal = Animal::factory()->create();

    expect($volunteer->can('viewAny', Animal::class))->toBeTrue();
    expect($volunteer->can('view', $animal))->toBeTrue();
    expect($volunteer->can('update', $animal))->toBeTrue();
    expect($volunteer->can('create', Animal::class))->toBeFalse();
    expect($volunteer->can('delete', $animal))->toBeFalse();
});
