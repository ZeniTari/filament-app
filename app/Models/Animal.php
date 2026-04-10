<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    /** @use HasFactory<\Database\Factories\AnimalFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'species',
        'breed',
        'sex',
        'birth_date',
        'intake_date',
        'adoption_status',
        'adopted_at',
        'is_neutered',
        'description',
        'photos',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'intake_date' => 'date',
            'adopted_at' => 'date',
            'is_neutered' => 'boolean',
            'photos' => 'array',
        ];
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }
}
