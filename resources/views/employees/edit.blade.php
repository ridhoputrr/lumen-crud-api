@extends('layouts.app')

@section('title', 'Edit Data Employee')

@php($showLogout = true)

@section('content')
<div class="mb-4">
    <h1 class="page-title">Edit employee <span class="numeric text-muted">#{{ $employee['id'] }}</span></h1>
    <p class="page-subtitle mb-0">Perbarui informasi employee yang dipilih.</p>
</div>

<div class="card mx-auto" style="max-width: 680px;">
    <div class="card-body p-4 p-md-5">
        <form action="/employees/{{ $employee['id'] }}" method="POST">
            <input type="hidden" name="_method" value="PUT">

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="employee_name" class="form-control"
                    value="{{ $employee['employee_name'] }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Salary</label>
                <input type="number" name="employee_salary" class="form-control numeric"
                    value="{{ $employee['employee_salary'] }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Age</label>
                <input type="number" name="employee_age" class="form-control numeric"
                    value="{{ $employee['employee_age'] }}" required>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary px-4">Save Edit</button>
                <a href="/employees" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
