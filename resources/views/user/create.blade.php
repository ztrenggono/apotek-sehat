@extends('layouts.template')

@section('content')
<div class="card rounded-4 shadow-sm">
    <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
        <h4 class="mb-0"><ion-icon name="person-add-outline" class="me-2"></ion-icon> Tambah Pengguna Baru</h4>
        <p class="card-text mb-0 mt-1">Isi formulir di bawah untuk menambahkan pengguna baru ke sistem</p>
    </div>
    <div class="card-body">
        @if(Session::get('success'))
            <div class="alert alert-success rounded-3"> {{ Session::get('success') }} </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.store') }}" method="POST">
            @csrf
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="person-outline"></ion-icon>
                        </span>
                        <input type="text" class="form-control rounded-end-3" id="name" name="name" placeholder="Masukkan nama lengkap" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="mail-outline"></ion-icon>
                        </span>
                        <input type="email" class="form-control rounded-end-3" id="email" name="email" placeholder="Masukkan alamat email" required>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="lock-closed-outline"></ion-icon>
                        </span>
                        <input type="password" class="form-control rounded-end-3" id="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="role" class="form-label">Jenis Pengguna <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="people-outline"></ion-icon>
                        </span>
                        <select name="role" id="role" class="form-select rounded-end-3" required>
                            <option value="" disabled selected>Pilih jenis pengguna</option>
                            <option value="admin">Admin</option>
                            <option value="cashier">Kasir</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('user.home') }}" class="btn btn-outline-secondary rounded-3 px-4">
                    <ion-icon name="arrow-back-outline" class="me-1"></ion-icon> Kembali
                </a>
                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <ion-icon name="checkmark-circle-outline" class="me-1"></ion-icon> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection