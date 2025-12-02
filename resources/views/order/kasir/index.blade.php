@extends('layouts.template')

@section('content')
<div class="container">
    <div class="card rounded-4 shadow-sm">
        <div class="card-header bg-primary text-white rounded-0 rounded-top-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="card-title mb-0"><ion-icon name="receipt-outline" class="me-2"></ion-icon> Daftar Pembelian</h4>
                    <p class="card-text mb-0 mt-1">Transaksi pembelian obat yang telah dilakukan</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('kasir.order.create') }}" class="btn btn-light rounded-3">
                        <ion-icon name="add-circle-outline" class="me-1"></ion-icon> Pembelian Baru
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <form action="{{ route('kasir.order.index') }}" method="GET" class="d-flex">
                        <div class="input-group me-2">
                            <span class="input-group-text bg-light rounded-start-3">
                                <ion-icon name="calendar-outline"></ion-icon>
                            </span>
                            <input type="date" name="search" id="search" class="form-control rounded-end-3" value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="btn btn-primary rounded-3 me-2">
                            <ion-icon name="search-outline" class="me-1"></ion-icon> Cari
                        </button>
                        @if(request('search'))
                            <a href="{{ route('kasir.order.index') }}" class="btn btn-outline-secondary rounded-3">
                                <ion-icon name="close-circle-outline" class="me-1"></ion-icon> Clear
                            </a>
                        @endif
                    </form>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover rounded-3">
                    <thead class="table-light">
                        <tr>
                            <th class="rounded-start-3 text-center">No</th>
                            <th>Pembeli</th>
                            <th>Obat</th>
                            <th>Total Bayar</th>
                            <th>Kasir</th>
                            <th>Tanggal Beli</th>
                            <th class="text-center rounded-end-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @foreach ($orders as $item)
                            <tr class="align-middle">
                                <td class="rounded-start-3 text-center">{{ $no++ }}</td>
                                <td>{{ $item['name_customer'] }}</td>
                                <td>
                                    <ul class="list-unstyled mb-0">
                                        @foreach ($item['medicines'] as $medicine)
                                            <li class="mb-2">
                                                <strong class="text-primary">{{ $medicine['nama_medicine'] }}</strong><br>
                                                <small class="text-muted">
                                                    Rp {{ number_format($medicine['price'],0,',','.') }} x {{ $medicine['qty'] }} = Rp {{ number_format($medicine['sub_price'],0,',','.') }}
                                                </small>
                                            </li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td><strong>Rp {{ number_format($item['total_price'],0,',','.') }}</strong></td>
                                <td>{{ $item['user'] ? $item['user']['name'] : 'User tidak ditemukan' }}</td>
                                <td>{{ Carbon\Carbon::parse($item->created_at)->format('d M Y H:i') }}</td>
                                <td class="text-center rounded-end-3">
                                    <a href="{{ route('kasir.order.print', $item['id']) }}" class="btn btn-outline-info btn-sm rounded-3 me-1" title="Lihat Struk">
                                        <ion-icon name="eye-outline"></ion-icon>
                                    </a>
                                    <a href="{{ route('kasir.order.download', $item['id']) }}" class="btn btn-outline-primary btn-sm rounded-3" title="Download PDF">
                                        <ion-icon name="download-outline"></ion-icon>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                @if ($orders->count())
                    {{ $orders->links() }}
                @endif
            </div>
        </div>
    </div>
</div>
@endsection