@extends('layouts.template')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-4">
        <form action="{{ route('register.auth') }}" class="card p-5 rounded-4" method="POST">
            @csrf
            @if (Session::get('success'))
                <div class="alert alert-success rounded-2">{{ Session::get('success') }}</div>
            @endif
            @if (Session::get('failed'))
                <div class="alert alert-danger rounded-2">{{ Session::get('failed') }}</div>
            @endif
            <div class="text-center mb-4">
                <ion-icon name="person-add-outline" style="font-size: 5rem; color: #1976d2;"></ion-icon>
                <h3 class="fw-bold text-primary">Registrasi</h3>
                <p class="text-muted">Silakan isi data Anda</p>
            </div>
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <div class="input-group">
                    <span class="input-group-text bg-light rounded-start-3">
                        <ion-icon name="person-outline"></ion-icon>
                    </span>
                    <input type="text" name="name" id="name" class="form-control rounded-end-3" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                </div>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light rounded-start-3">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input type="email" name="email" id="email" class="form-control rounded-end-3" value="{{ old('email') }}" placeholder="Masukkan email" required>
                </div>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light rounded-start-3">
                        <ion-icon name="lock-closed-outline"></ion-icon>
                    </span>
                    <input type="password" name="password" id="password" class="form-control rounded-end-3" placeholder="Masukkan password" required>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light rounded-start-3">
                        <ion-icon name="lock-open-outline"></ion-icon>
                    </span>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control rounded-end-3" placeholder="Ulangi password" required>
                </div>
                @error('password_confirmation')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary w-100 rounded-3">DAFTAR</button>
            <div class="text-center mt-3">
                <small>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></small>
            </div>
        </form>
    </div>
</div>
@endsection