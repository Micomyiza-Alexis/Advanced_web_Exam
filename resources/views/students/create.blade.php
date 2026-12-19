@extends('layouts.app')

@section('title', 'Register Student')

@push('styles')
<style>
    .form-wrap { max-width:760px; margin:0 auto; }
    .form-card { padding:clamp(22px,4vw,38px); }
    .form-intro { padding-bottom:22px; border-bottom:1px solid var(--line); margin-bottom:25px; }
    .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    .field { display:flex; flex-direction:column; gap:7px; }
    .field.full { grid-column:1/-1; }
    label { font-size:13px; font-weight:700; color:#34465c; }
    input,select { width:100%; border:1px solid #d8e0ea; border-radius:9px; padding:12px 13px; color:var(--ink); background:white; font:inherit; font-size:14px; outline:none; transition:border .15s,box-shadow .15s; }
    input:focus,select:focus { border-color:var(--blue); box-shadow:0 0 0 3px #2457c51a; }
    input::placeholder { color:#a0aaba; }
    .hint { color:var(--muted); font-size:12px; }
    .form-actions { display:flex; justify-content:flex-end; gap:10px; margin-top:27px; padding-top:22px; border-top:1px solid var(--line); }
    @media(max-width:600px) { .form-grid { grid-template-columns:1fr; } .field.full { grid-column:auto; } .form-actions { flex-direction:column-reverse; } .form-actions .btn { width:100%; } }
</style>
@endpush

@section('content')
<div class="form-wrap">
    <div class="page-head">
        <div>
            <div class="eyebrow">Student records</div>
            <h1>Register a student</h1>
            <p class="subtitle">Enter the student's details in the form below.</p>
        </div>
        <a class="btn secondary" href="{{ route('students.index') }}">View students</a>
    </div>

    <section class="card form-card">
        <div class="form-intro">
            <strong>Student information</strong>
            <div class="hint">Fields marked with * are required.</div>
        </div>

        <form method="POST" action="{{ route('students.store') }}">
            @csrf
            <div class="form-grid">
                <div class="field full">
                    <label for="student_name">Student name *</label>
                    <input id="student_name" name="student_name" type="text" maxlength="100"
                           value="{{ old('student_name') }}" placeholder="Enter full name" required autofocus>
                </div>

                <div class="field">
                    <label for="registration_number">Registration number *</label>
                    <input id="registration_number" name="registration_number" type="text" maxlength="50"
                           value="{{ old('registration_number') }}" placeholder="e.g. 24RP11694" required>
                </div>

                <div class="field">
                    <label for="email">Email address *</label>
                    <input id="email" name="email" type="email" maxlength="100"
                           value="{{ old('email') }}" placeholder="student@example.com" required>
                </div>

                <div class="field full">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                        <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <a class="btn secondary" href="{{ route('students.index') }}">Cancel</a>
                <button class="btn" type="submit">Save student</button>
            </div>
        </form>
    </section>
</div>
@endsection
