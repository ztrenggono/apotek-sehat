@extends('layouts.template')

@section('content')

    @if(Session::get('success'))
        <div class="alert alert-success rounded-3 mt-3"> {{ Session::get('success') }} </div>
    @endif

    @if(Session::get('deleted'))
        <div class="alert alert-warning rounded-3 mt-3"> {{ Session::get('deleted') }} </div>
    @endif

    <div class="card rounded-4 shadow-sm mb-4">
        <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="card-title mb-0"><ion-icon name="medkit-outline" class="me-2"></ion-icon> Data Obat</h4>
                    <p class="card-text mb-0 mt-1">Daftar obat yang tersedia di apotek</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('medicine.create') }}" class="btn btn-light rounded-3">
                        <ion-icon name="add-circle-outline" class="me-1"></ion-icon> Tambah Obat
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover rounded-3">
                    <thead class="table-light">
                        <tr class="rounded-3">
                            <th class="rounded-start-3">No</th>
                            <th>Nama</th>
                            <th>Tipe</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-center rounded-end-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($medicines as $item)
                            <tr class="align-middle">
                                <td class="rounded-start-3">{{ $no++ }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td>
                                    <span class="badge bg-primary rounded-3">{{ $item['type'] }}</span>
                                </td>
                                <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($item['stock'] > 10) bg-success 
                                        @elseif($item['stock'] > 5) bg-warning 
                                        @else bg-danger 
                                        @endif 
                                    rounded-3">
                                        {{ $item['stock'] }}
                                    </span>
                                </td>
                                <td class="text-center rounded-end-3">
                                    <a href="{{ route('medicine.edit', $item['id'])}}" class="btn btn-outline-primary btn-sm rounded-3 me-1" title="Edit">
                                        <ion-icon name="create-outline"></ion-icon>
                                    </a>
                                    <form action="{{ route('medicine.delete', $item['id'])}}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                            <ion-icon name="trash-outline"></ion-icon>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($medicines->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $medicines->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection