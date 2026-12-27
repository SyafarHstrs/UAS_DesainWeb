<?php

namespace App\Models;

use App\Models\Concerns\HasMediaImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory, HasMediaImage;

    protected $fillable = [
        'name', 'slug', 'category', 'description', 'image',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
