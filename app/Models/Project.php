<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'description',
        'url',
        'repository'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor para verificar se o projeto tem URL de demonstração
    public function getHasDemoAttribute(): bool
    {
        return !empty($this->url);
    }

    // Accessor para verificar se o projeto tem repositório
    public function getHasRepositoryAttribute(): bool
    {
        return !empty($this->repository);
    }
}