<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::all();
        return view('welcome', compact('employees'));

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create-employees');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|min:6',
            'umur' => 'required|integer|min:21',
            'alamat' => 'required|min:11',
            'nomor_telpon' => 'required|regex:/^08[0-9]+$/'
        ], [
            'nama.min' => 'Nama karyawan harus lebih dari 5 karakter.',
            'umur.min' => 'Umur karyawan harus lebih dari 20 tahun.',
            'alamat.min' => 'Alamat harus lebih dari 10 karakter.',
            'nomor_telpon.regex' => 'Nomor telepon harus diawali dengan 08.'
        ]);

        Employee::create($validated);

        return redirect()->route('create-employees.index')
                        ->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('edit', compact('employee'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|min:6',
            'umur' => 'required|integer|min:21',
            'alamat' => 'required|min:11',
            'nomor_telpon' => 'required|regex:/^08[0-9]+$/'
        ], [
            'nama.min' => 'Nama karyawan harus lebih dari 5 karakter.',
            'umur.min' => 'Umur karyawan harus lebih dari 20 tahun.',
            'alamat.min' => 'Alamat harus lebih dari 10 karakter.',
            'nomor_telpon.regex' => 'Nomor telepon harus diawali dengan 08.'
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($validated);

        return redirect()->route('create-employees.index')
                        ->with('success', 'Data berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('create-employees.index')
                        ->with('success', 'Data berhasil dihapus');
    }
}
