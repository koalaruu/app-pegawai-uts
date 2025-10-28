<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee; // Kita perlu ini untuk dropdown
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data gaji, sertakan data 'employee' terkait (Eager Loading)
        $salaries = Salary::with('employee')->latest()->paginate(10);
        return view('salaries.index', compact('salaries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua karyawan untuk ditampilkan di dropdown
        $employees = Employee::orderBy('nama_lengkap', 'asc')->get();
        return view('salaries.create', compact('employees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $request->validate([
            'karyawan_id' => 'required|exists:employees,id',
            'bulan' => 'required|string|max:10', // contoh: 2025-10
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
        ]);

        // Siapkan data, termasuk hitung total_gaji
        $data = $request->all();
        $gaji_pokok = (float)$request->gaji_pokok;
        $tunjangan = (float)$request->tunjangan ?? 0;
        $potongan = (float)$request->potongan ?? 0;
        
        $data['total_gaji'] = ($gaji_pokok + $tunjangan) - $potongan;

        Salary::create($data);

        return redirect()->route('salaries.index')
                         ->with('success', 'Data gaji berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Salary $salary)
    {
        // Muat relasi employee untuk ditampilkan di view
        $salary->load('employee');
        return view('salaries.show', compact('salary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salary $salary)
    {
        // Ambil semua karyawan untuk dropdown
        $employees = Employee::orderBy('nama_lengkap', 'asc')->get();
        return view('salaries.edit', compact('salary', 'employees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salary $salary)
    {
        // Validasi
        $request->validate([
            'karyawan_id' => 'required|exists:employees,id',
            'bulan' => 'required|string|max:10',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan' => 'nullable|numeric|min:0',
            'potongan' => 'nullable|numeric|min:0',
        ]);

        // Siapkan data, termasuk hitung ulang total_gaji
        $data = $request->all();
        $gaji_pokok = (float)$request->gaji_pokok;
        $tunjangan = (float)$request->tunjangan ?? 0;
        $potongan = (float)$request->potongan ?? 0;
        
        $data['total_gaji'] = ($gaji_pokok + $tunjangan) - $potongan;

        $salary->update($data);

        return redirect()->route('salaries.index')
                         ->with('success', 'Data gaji berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salary $salary)
    {
        $salary->delete();
        return redirect()->route('salaries.index')
                         ->with('success', 'Data gaji berhasil dihapus.');
    }
}
