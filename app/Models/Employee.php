<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Department; // Pastikan ini di-import
use App\Models\Position;   // Pastikan ini di-import
use Carbon\Carbon;          // <-- 1. TAMBAHKAN CARBON

class Employee extends Model
{
    use HasFactory;

    /**
     * Kolom yang dapat diisi.
     */
    protected $fillable = [
        'nama_lengkap',
        'email',
        'nomor_telepon',
        'tanggal_lahir',
        'alamat',
        'tanggal_masuk',
        'status',
        'departemen_id',
        'jabatan_id',
    ];

    /**
     * Relasi ke Department (sudah ada)
     */
    public function departemen()
    {
        return $this->belongsTo(Department::class, 'departemen_id');
    }

    /**
     * Relasi ke Position (sudah ada)
     */
    public function jabatan()
    {
        return $this->belongsTo(Position::class, 'jabatan_id');
    }

    // --- 2. TAMBAHKAN DUA FUNGSI BARU DI BAWAH INI ---

    /**
     * Relasi ke Attendance (satu karyawan punya banyak absensi)
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'karyawan_id');
    }

    /**
     * Helper untuk mengambil data absensi HARI INI.
     *
     * @return \App\Models\Attendance|null
     */
    public function getTodaysAttendance()
    {
        // Cari absensi milik karyawan ini
        return $this->attendances()
                    // yang tanggalnya sama dengan hari ini
                    ->where('tanggal', Carbon::today()->toDateString())
                    // ambil data pertama (atau null jika tidak ada)
                    ->first();
    }
}

