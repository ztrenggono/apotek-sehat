@extends('layouts.template')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-4">
        <form action="{{ route('login.auth') }}" class="card p-5 rounded-4" method="POST">
            @csrf
            @if (Session::get('failed'))
                <div class="alert alert-danger rounded-2">{{ Session::get('failed') }}</div>
            @endif
            @if (Session::get('logout'))
                <div class="alert alert-primary rounded-2">{{ Session::get('logout') }}</div>
            @endif
            @if (Session::get('canAccess'))
                <div class="alert alert-danger rounded-2">{{ Session::get('canAccess') }}</div>
            @endif
            <div class="text-center mb-4">
                <ion-icon name="person-circle" style="font-size: 5rem; color: #1976d2;"></ion-icon>
                <h3 class="fw-bold text-primary">Login</h3>
                <p class="text-muted">Silakan masukkan data Anda</p>
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light rounded-start-3">
                        <ion-icon name="mail-outline"></ion-icon>
                    </span>
                    <input type="email" name="email" id="email" class="form-control rounded-end-3" value="{{ old('email') }}" placeholder="Masukkan email">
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
                    <input type="password" name="password" id="password" class="form-control rounded-end-3" placeholder="Masukkan password">
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-3">LOGIN</button>
            <div class="text-center mt-3">
                <small>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></small>
            </div>
        </form>
    </div>
</div>
@endsection