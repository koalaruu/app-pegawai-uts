<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'karyawan_id',
        'bulan',
        'gaji_pokok',
        'tunjangan',
        'potongan',
        'total_gaji', // Kita akan hitung ini di controller
    ];

    /**
     * Mendapatkan data karyawan yang terkait dengan gaji ini.
     */
    public function employee()
    {
        // Relasi 'belongsTo' ke model Employee
        // 'karyawan_id' adalah foreign key di tabel 'salaries'
        return $this->belongsTo(Employee::class, 'karyawan_id');
    }
}
