<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function index()
{
    $pageTitle = 'Employee List';
    // ELOQUENT
    $employees = Employee::all();

    return view('employee.index', [
        'pageTitle' => $pageTitle,
        'employees' => $employees
    ]);
}

public function create()
{
    $pageTitle = 'Create Employee';
    // ELOQUENT
    $positions = Position::all();

    return view('employee.create', compact('pageTitle', 'positions'));
}

public function store(Request $request)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Get File
    $file = $request->file('cv');

    if ($file != null) {
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();

        // Store File di disk local: storage/app/private/files
        $file->store('files');
    }

    // ELOQUENT
    $employee = New Employee;
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    if ($file != null) {
        $employee->original_filename = $originalFilename;
        $employee->encrypted_filename = $encryptedFilename;
    }

    $employee->save();

    return redirect()->route('employees.index');
}

public function show(string $id)
{
    $pageTitle = 'Employee Detail';
    // ELOQUENT
    $employee = Employee::findOrFail($id);

    return view('employee.show', compact('pageTitle', 'employee'));
}

public function edit(string $id)
{
    $pageTitle = 'Edit Employee';
    // ELOQUENT
    $positions = Position::all();
    $employee = Employee::find($id);

    return view('employee.edit', compact('pageTitle', 'positions', 'employee'));
}

public function update(Request $request, string $id)
{
    $messages = [
        'required' => ':Attribute harus diisi.',
        'email' => 'Isi :attribute dengan format yang benar',
        'numeric' => 'Isi :attribute dengan angka',
        'mimes' => 'File :attribute harus berformat PDF',
        'max' => 'Ukuran file :attribute maksimal 2 MB',
    ];

    $validator = Validator::make($request->all(), [
        'firstName' => 'required',
        'lastName' => 'required',
        'email' => 'required|email',
        'age' => 'required|numeric',
        'cv' => 'nullable|file|mimes:pdf|max:2048',
    ], $messages);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // ELOQUENT
    $employee = Employee::find($id);
    $employee->firstname = $request->firstName;
    $employee->lastname = $request->lastName;
    $employee->email = $request->email;
    $employee->age = $request->age;
    $employee->position_id = $request->position;

    // Cek jika ada file CV baru yang diunggah
    $file = $request->file('cv');
    if ($file != null) {
        // Hapus file CV lama jika ada di storage
        if ($employee->encrypted_filename && Storage::exists('files/'.$employee->encrypted_filename)) {
            Storage::delete('files/'.$employee->encrypted_filename);
        }

        // Simpan file CV baru
        $originalFilename = $file->getClientOriginalName();
        $encryptedFilename = $file->hashName();
        $file->store('files');

        $employee->original_filename = $originalFilename;
        $employee->encrypted_filename = $encryptedFilename;
    }

    $employee->save();

    return redirect()->route('employees.index');
}

public function destroy(string $id)
{
    $employee = Employee::find($id);

    // Hapus file CV dari storage jika ada
    if ($employee->encrypted_filename && Storage::exists('files/'.$employee->encrypted_filename)) {
        Storage::delete('files/'.$employee->encrypted_filename);
    }

    $employee->delete();

    return redirect()->route('employees.index');
}

public function downloadFile($employeeId)
{
    $employee = Employee::findOrFail($employeeId);

    if ($employee->encrypted_filename == null) {
        abort(404);
    }

    $encryptedFilename = 'files/'.$employee->encrypted_filename;
    $downloadFilename = Str::lower($employee->firstname.'_'.$employee->lastname.'_cv.pdf');

    if (Storage::exists($encryptedFilename)) {
        return Storage::download($encryptedFilename, $downloadFilename);
    }

    abort(404);
}
}
