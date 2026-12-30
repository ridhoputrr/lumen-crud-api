@extends('layouts.app')

@section('title', 'Login - Lumen CRUD API')

@section('content')
<div class="row justify-content-center">
    <div class="col-12">
        <div class="card mx-auto" style="max-width: 420px;">
            <div class="card-body p-4 p-sm-5">
                <div class="mb-4">
                    <span class="source-badge">Employee workspace</span>
                    <h1 class="page-title mt-3 mb-2">Selamat datang</h1>
                    <p class="page-subtitle mb-0">Masuk untuk mengelola data employee.</p>
                </div>

                @if(!empty($error))
                <div class="alert alert-danger rounded-3">{{ $error }}</div>
                @endif

                <form action="/login" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ $username ?? '' }}" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
