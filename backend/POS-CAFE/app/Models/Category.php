<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Definisikan relasi one-to-many ke model Menu.
     * SATU kategori BISA MEMILIKI BANYAK menu.
     */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}