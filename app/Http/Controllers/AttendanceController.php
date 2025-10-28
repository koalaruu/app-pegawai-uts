<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon; // 1. Import Carbon untuk manajemen Waktu & Tanggal

class AttendanceController extends Controller
{
    // --- FUNGSI CRUD STANDAR (TETAP ADA) ---

    /**
     * Menampilkan daftar absensi (halaman log absensi).
     */
    public function index()
    {
        $attendances = Attendance::with('employee')
                            ->latest('tanggal')
                            ->paginate(10);
                            
        return view('attendances.index', compact('attendances'));
    }

    /**
     * Menampilkan form untuk membuat absensi baru (manual).
     */
    public function create()
    {
        $employees = Employee::orderBy('nama_lengkap', 'asc')->get();
        return view('attendances.create', compact('employees'));
    }

    /**
     * Menyimpan absensi baru ke database (manual).
     */
    public function store(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:employees,id',
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i|after_or_equal:waktu_masuk',
            'status_absensi' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        Attendance::create($request->all());

        return redirect()->route('attendances.index')
                         ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail absensi.
     */
    public function show(Attendance $attendance)
    {
        $attendance->load('employee');
        return view('attendances.show', compact('attendance'));
    }

    /**
     * Menampilkan form untuk mengedit absensi (manual).
     */
    public function edit(Attendance $attendance)
    {
        $employees = Employee::orderBy('nama_lengkap', 'asc')->get();
        return view('attendances.edit', compact('attendance', 'employees'));
    }

    /**
     * Memperbarui absensi di database (manual).
     */
    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:employees,id',
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_keluar' => 'nullable|date_format:H:i|after_or_equal:waktu_masuk',
            'status_absensi' => 'required|in:hadir,izin,sakit,alpha',
        ]);

        $attendance->update($request->all());

        return redirect()->route('attendances.index')
                         ->with('success', 'Data absensi berhasil diperbarui.');
    }

    /**
     * Menghapus absensi dari database.
     */
    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return redirect()->route('attendances.index')
                         ->with('success', 'Data absensi berhasil dihapus.');
    }


    // --- 2. FUNGSI BARU UNTUK AKSI CEPAT (CLOCK IN / CLOCK OUT) ---

    /**
     * Mencatat Waktu Masuk (Clock In)
     */
    public function clockIn(Request $request)
    {
        $request->validate([
            'karyawan_id' => 'required|exists:employees,id',
        ]);

        $today = Carbon::today()->toDateString();
        $karyawan_id = $request->karyawan_id;

        // Cek apakah karyawan sudah clock-in hari ini
        $existingAttendance = Attendance::where('karyawan_id', $karyawan_id)
                                        ->where('tanggal', $today)
                                        ->first();

        if ($existingAttendance) {
            return redirect()->route('employees.index')
                             ->with('error', 'Karyawan sudah clock-in hari ini.');
        }

        // Buat data absensi baru
        Attendance::create([
            'karyawan_id' => $karyawan_id,
            'tanggal' => $today,
            'waktu_masuk' => Carbon::now()->toTimeString(),
            'status_absensi' => 'hadir',
        ]);

        return redirect()->route('employees.index')
                         ->with('success', 'Berhasil clock-in.');
    }

    /**
     * Mencatat Waktu Keluar (Clock Out)
     */
    public function clockOut(Attendance $attendance)
    {
        // Pastikan absensi ini milik hari ini
        if ($attendance->tanggal != Carbon::today()->toDateString()) {
             return redirect()->route('employees.index')
                             ->with('error', 'Tidak bisa clock-out untuk absensi hari lain.');
        }
        
        // Pastikan belum di-clock-out
        if ($attendance->waktu_keluar) {
            return redirect()->route('employees.index')
                             ->with('error', 'Karyawan sudah clock-out hari ini.');
        }

        // Update waktu keluar
        $attendance->update([
            'waktu_keluar' => Carbon::now()->toTimeString(),
        ]);

        return redirect()->route('employees.index')
                         ->with('success', 'Berhasil clock-out.');
    }
}

