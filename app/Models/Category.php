<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = 'table_category';
    protected $primaryKey = 'id';       // ✅ benar, tidak typo
    protected $keyType = 'string';      // ✅ kalau id kamu tipe string (misalnya UUID)
    public $incrementing = false;       // ✅ harus boolean
    public $timestamps = false;         // ✅ harus boolean
}

