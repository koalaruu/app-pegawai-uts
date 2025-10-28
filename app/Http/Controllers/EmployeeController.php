<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department; // Diperlukan untuk create() dan edit()
use App\Models\Position;   // Diperlukan untuk create() dan edit()
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data employees, sertakan relasi untuk eager loading
        // REVISI: 'department' -> 'departemen' dan 'position' -> 'jabatan'
        $employees = Employee::with(['departemen', 'jabatan'])->latest()->paginate(10);
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data untuk dropdown
        $departments = Department::orderBy('nama_departemen', 'asc')->get();
        $positions = Position::orderBy('nama_jabatan', 'asc')->get();
        
        // Kirim data ke view
        return view('employees.create', compact('departments', 'positions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi, termasuk foreign key
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email',
            'nomor_telepon' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
            'departemen_id' => 'required|exists:departments,id', // Validasi Foreign Key
            'jabatan_id' => 'required|exists:positions,id',    // Validasi Foreign Key
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')
                         ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        // Eager load relasi untuk halaman detail
        // REVISI: 'department' -> 'departemen' dan 'position' -> 'jabatan'
        $employee->load(['departemen', 'jabatan']);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        // Ambil data untuk dropdown di halaman edit
        $departments = Department::orderBy('nama_departemen', 'asc')->get();
        $positions = Position::orderBy('nama_jabatan', 'asc')->get();

        return view('employees.edit', compact('employee', 'departments', 'positions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        // Validasi untuk update
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:employees,email,' . $employee->id, // Abaikan email saat ini
            'nomor_telepon' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:aktif,nonaktif',
            'departemen_id' => 'required|exists:departments,id',
            'jabatan_id' => 'required|exists:positions,id',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')
                         ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')
                         ->with('success', 'Data pegawai berhasil dihapus.');
    }
}

