<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // kolom yang boleh diisi lewat mass assignment (seeder, factory, controller)
    protected $fillable = ['name', 'slug'];

    // relasi: satu kategori punya banyak post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
