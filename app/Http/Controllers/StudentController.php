<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function create(): View
    {
        return view('students.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'registration_number' => [
                'required',
                'string',
                'max:50',
                'unique:students,registration_number',
            ],
            'email' => [
                'required',
                'email',
                'max:100',
                'unique:students,email',
            ],
            'gender' => ['required', 'in:Male,Female'],
        ], [
            'registration_number.unique' => 'This registration number already exists. Please enter a different registration number.',
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student registered successfully!');
    }

    public function index(): View
    {
        $students = Student::orderBy('id', 'asc')->get();

        return view('students', compact('students'));
    }
}
