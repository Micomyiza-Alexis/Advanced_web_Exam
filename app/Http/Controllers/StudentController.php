<?php

namespace App\\Http\\Controllers;

use App\\Models\\Student;
use Illuminate\\Http\\RedirectResponse;
use Illuminate\\Http\\Request;
use Illuminate\\View\\View;

class StudentController extends Controller
{
    /**
     * Display the student registration form.
     */
    public function create(): View
    {
        return view('students.create');
    }

    /**
     * Validate and store a newly registered student.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:100'],
            'registration_number' => ['required', 'string', 'max:50', 'unique:students,registration_number'],
            'email' => ['required', 'email', 'max:100', 'unique:students,email'],
            'gender' => ['required', 'in:Male,Female'],
        ]);

        Student::create($validated);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student registered successfully.');
    }

    /**
     * Display all registered students.
     */
    public function index(): View
    {
        $students = Student::latest()->get();

        return view('students', compact('students'));
    }
}
