<?php

namespace App\Models;

use App\Enums\Plataforma;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nom'];

    public function productes(): HasMany
    {
        return $this->hasMany(Producte::class);
    }

}
