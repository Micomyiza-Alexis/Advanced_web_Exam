@extends('layouts.app')

@section('title', 'Registered Students')

@push('styles')
<style>
    .stats { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; margin-bottom:22px; max-width:520px; }
    .stat { padding:17px 19px; }
    .stat-label { color:var(--muted); font-size:12px; font-weight:650; }
    .stat-value { color:var(--navy); font-size:25px; font-weight:800; margin-top:2px; }
    .table-card { overflow:hidden; }
    .table-head { padding:18px 21px; display:flex; align-items:center; justify-content:space-between; gap:15px; border-bottom:1px solid var(--line); }
    .table-head strong { color:var(--navy); }
    .table-head span { color:var(--muted); font-size:12px; }
    .table-scroll { overflow-x:auto; }
    table { width:100%; border-collapse:collapse; min-width:700px; }
    thead { background:#f7f9fc; }
    th { color:#637187; text-align:left; text-transform:uppercase; letter-spacing:.07em; font-size:10px; font-weight:800; padding:14px 18px; }
    td { padding:15px 18px; border-top:1px solid #edf0f5; font-size:13px; color:#405168; }
    tbody tr:hover { background:#fbfcfe; }
    td:first-child { color:#8a97a8; font-weight:700; }
    .student-name { color:var(--navy); font-weight:700; }
    .gender { display:inline-block; padding:4px 9px; border-radius:20px; background:#edf3ff; color:#2856a5; font-size:11px; font-weight:700; }
    .empty { padding:54px 20px; text-align:center; }
    .empty-icon { width:48px; height:48px; border-radius:14px; display:grid; place-items:center; background:#edf3ff; color:var(--blue); margin:0 auto 13px; font-size:22px; }
    .empty h2 { margin:0 0 5px; color:var(--navy); font-size:18px; }
    .empty p { color:var(--muted); margin:0 0 18px; font-size:13px; }
    @media(max-width:640px) { .stats { grid-template-columns:1fr 1fr; gap:9px; } .stat { padding:14px; } .table-head { align-items:flex-start; flex-direction:column; } }
</style>
@endpush

@section('content')
<div class="page-head">
    <div>
        <div class="eyebrow">RP Tumba College · Records</div>
        <h1>Registered students</h1>
        <p class="subtitle">View and manage the students registered in the system.</p>
    </div>
    <a class="btn" href="{{ route('students.create') }}">+ Register student</a>
</div>

<div class="stats">
    <div class="card stat">
        <div class="stat-label">Total registered students</div>
        <div class="stat-value">{{ $students->count() }}</div>
    </div>
    <div class="card stat">
        <div class="stat-label">Latest record</div>
        <div class="stat-value">{{ $students->isNotEmpty() ? '#' . $students->first()->id : '—' }}</div>
    </div>
</div>

<section class="card table-card">
    <div class="table-head">
        <strong>Student directory</strong>
        <span>{{ $students->count() }} {{ \Illuminate\Support\Str::plural('record', $students->count()) }}</span>
    </div>

    @if ($students->isNotEmpty())
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student name</th>
                        <th>Registration number</th>
                        <th>Email</th>
                        <th>Gender</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr>
                            <td>{{ $student->id }}</td>
                            <td class="student-name">{{ $student->student_name }}</td>
                            <td>{{ $student->registration_number }}</td>
                            <td>{{ $student->email }}</td>
                            <td><span class="gender">{{ $student->gender }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty">
            <div class="empty-icon">＋</div>
            <h2>No students registered yet</h2>
            <p>Start by adding the first student to the directory.</p>
            <a class="btn" href="{{ route('students.create') }}">Register first student</a>
        </div>
    @endif
</section>
@endsection
