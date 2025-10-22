<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotch extends Model
{
    
    protected $fillable = [
        'id', 'nom', 'specialite', 'description','telephone', 'photo'
    ];
    use HasFactory;
}