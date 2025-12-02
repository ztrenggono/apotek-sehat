@extends('layouts.template')

@section('content')
<div class="card rounded-4 shadow-sm">
    <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
        <h4 class="mb-0"><ion-icon name="add-circle-outline" class="me-2"></ion-icon> Tambah Obat Baru</h4>
        <p class="card-text mb-0 mt-1">Isi formulir di bawah untuk menambahkan obat baru ke dalam sistem</p>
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

        <form action="{{ route('medicine.store') }}" method="POST">
            @csrf
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="medkit-outline"></ion-icon>
                        </span>
                        <input type="text" class="form-control rounded-end-3 @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama obat" required>
                    </div>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="type" class="form-label">Jenis Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="pricetag-outline"></ion-icon>
                        </span>
                        <select name="type" id="type" class="form-select rounded-end-3 @error('type') is-invalid @enderror" required>
                            <option value="" disabled {{ old('type') ? '' : 'selected' }}>Pilih jenis obat</option>
                            <option value="tablet" {{ old('type') == 'tablet' ? 'selected' : '' }}>Tablet</option>
                            <option value="sirup" {{ old('type') == 'sirup' ? 'selected' : '' }}>Sirup</option>
                            <option value="kapsul" {{ old('type') == 'kapsul' ? 'selected' : '' }}>Kapsul</option>
                        </select>
                    </div>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="price" class="form-label">Harga Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">Rp</span>
                        <input type="number" class="form-control rounded-end-3 @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" placeholder="0" min="0" required>
                    </div>
                    @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="col-md-6">
                    <label for="stock" class="form-label">Stok Tersedia <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="cube-outline"></ion-icon>
                        </span>
                        <input type="number" class="form-control rounded-end-3 @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock') }}" placeholder="0" min="0" required>
                    </div>
                    @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('medicine.home') }}" class="btn btn-outline-secondary rounded-3 px-4">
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