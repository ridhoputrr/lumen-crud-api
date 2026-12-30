@extends('layouts.app')

@section('title', 'Detail Employee')

@php($showLogout = true)

@section('content')
<div class="mb-4">
    <h1 class="page-title">Detail employee</h1>
    <p class="page-subtitle mb-0">Informasi lengkap employee yang dipilih.</p>
</div>

<div class="card mx-auto" style="max-width: 760px;">
    <div class="card-body p-4 p-md-5">
        <dl class="detail-list">
            <div class="detail-row">
                <dt>ID</dt>
                <dd class="numeric">{{ $employee['id'] }}</dd>
            </div>
            <div class="detail-row">
                <dt>Nama</dt>
                <dd>{{ $employee['employee_name'] }}</dd>
            </div>
            <div class="detail-row">
                <dt>Salary</dt>
                <dd class="numeric">{{ $employee['employee_salary'] }}</dd>
            </div>
            <div class="detail-row">
                <dt>Age</dt>
                <dd class="numeric">{{ $employee['employee_age'] }}</dd>
            </div>
        </dl>
        <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="/employees/{{ $employee['id'] }}/edit" class="btn btn-soft px-4">Edit</a>
            <a href="/employees" class="btn btn-outline-secondary px-4">Kembali ke List</a>
        </div>
    </div>
</div>
@endsection
