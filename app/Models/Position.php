<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // Sesuaikan dengan kolom di migrasi 'create_positions_table'
    protected $fillable = [
        'nama_jabatan',
        'gaji_pokok',
    ];
}
