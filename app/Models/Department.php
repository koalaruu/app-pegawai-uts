<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     * (Kolom yang boleh diisi secara massal)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_departemen',
    ];
}

