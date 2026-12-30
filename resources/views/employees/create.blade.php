@extends('layouts.app')

@section('title', 'Tambah Data Employee')

@php($showLogout = true)

@section('content')
<div class="mb-4">
    <h1 class="page-title">Tambah employee</h1>
    <p class="page-subtitle mb-0">Lengkapi detail employee baru di bawah ini.</p>
</div>

<div class="card mx-auto" style="max-width: 680px;">
    <div class="card-body p-4 p-md-5">
        <form action="/employees" method="POST">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="employee_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Salary</label>
                <input type="number" name="employee_salary" class="form-control numeric" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Age</label>
                <input type="number" name="employee_age" class="form-control numeric" required>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary px-4">Submit</button>
                <a href="/employees" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
