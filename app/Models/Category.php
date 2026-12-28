<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'description'])]
class Category extends Model
{
    /**
     * Relasi satu kategori memiliki banyak obat.
     */
    public function medicines(): HasMany
    {
        return $this->hasMany(Medicine::class);
    }
}
