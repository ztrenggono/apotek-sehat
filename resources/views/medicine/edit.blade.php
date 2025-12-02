@extends('layouts.template')

@section('content')
<div class="card rounded-4 shadow-sm">
    <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
        <h4 class="mb-0"><ion-icon name="create-outline" class="me-2"></ion-icon> Edit Obat</h4>
        <p class="card-text mb-0 mt-1">Ubah informasi obat di bawah ini</p>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('medicine.update', $medicine['id']) }}" method="POST">
            @csrf
            @method('PATCH')
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nama Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="medkit-outline"></ion-icon>
                        </span>
                        <input type="text" class="form-control rounded-end-3" id="name" name="name" value="{{ $medicine['name'] }}" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="type" class="form-label">Jenis Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="pricetag-outline"></ion-icon>
                        </span>
                        <select name="type" id="type" class="form-select rounded-end-3" required>
                            <option value="" disabled>Pilih jenis obat</option>
                            <option value="tablet" {{ $medicine['type'] == 'tablet' ? 'selected' : ''}}>Tablet</option>
                            <option value="sirup" {{ $medicine['type'] == 'sirup' ? 'selected' : ''}}>Sirup</option>
                            <option value="kapsul" {{ $medicine['type'] == 'kapsul' ? 'selected' : ''}}>Kapsul</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <label for="price" class="form-label">Harga Obat <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">Rp</span>
                        <input type="number" class="form-control rounded-end-3" id="price" name="price" value="{{ $medicine['price'] }}" min="0" required>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <label for="stock" class="form-label">Stok Tersedia <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light rounded-start-3">
                            <ion-icon name="cube-outline"></ion-icon>
                        </span>
                        <input type="number" class="form-control rounded-end-3" id="stock" name="stock" value="{{ $medicine['stock'] }}" min="0" required>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('medicine.home') }}" class="btn btn-outline-secondary rounded-3 px-4">
                    <ion-icon name="arrow-back-outline" class="me-1"></ion-icon> Kembali
                </a>
                <button type="submit" class="btn btn-primary rounded-3 px-4">
                    <ion-icon name="checkmark-circle-outline" class="me-1"></ion-icon> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection