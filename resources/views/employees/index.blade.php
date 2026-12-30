@extends('layouts.app')

@section('title', 'Daftar Employee')

@php($showLogout = true)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <h1 class="page-title">Data employee</h1>
        <p class="page-subtitle mb-0">Kelola informasi employee dalam satu tempat.</p>
    </div>
    <a href="/employees/create" class="btn btn-primary px-3 py-2">+ Tambah data</a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama</th>
                    <th>Salary</th>
                    <th>Age</th>
                    <th style="width: 230px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                <tr>
                    <td class="numeric text-muted">{{ $emp['id'] }}</td>
                    <td class="fw-semibold">{{ $emp['employee_name'] }}</td>
                    <td class="numeric">{{ $emp['employee_salary'] }}</td>
                    <td class="numeric">{{ $emp['employee_age'] }}</td>
                    <td class="text-nowrap">
                        <div class="d-flex align-items-center gap-1">
                            <a href="/employees/{{ $emp['id'] }}" class="btn btn-soft btn-sm px-3">View</a>
                            <a href="/employees/{{ $emp['id'] }}/edit" class="btn btn-outline-secondary btn-sm px-3">Edit</a>
                            <form action="/employees/{{ $emp['id'] }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah yakin ingin menghapus data ini?');">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-outline-danger btn-sm px-3">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-5 text-center text-muted">Belum ada data employee.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
