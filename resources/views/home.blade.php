@extends('layouts.template')

@section('content')
@if (Session::get('message'))
<div class="alert alert-danger rounded-3 mt-3">{{ Session::get('message') }}</div>
@endif

<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-5 text-primary">
            <ion-icon name="home"></ion-icon> Selamat datang, {{ Auth::user() ? Auth::user()->name : 'User' }}!
        </h1>
        <p class="lead">Dashboard manajemen apotek untuk mengelola obat, penjualan, dan pengguna.</p>
    </div>
</div>

@if (Auth::user()->role == "admin")
<div class="row g-4">
    <div class="col-md-4 mb-4">
        <div class="card border-primary h-100 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-3 rounded-0">
                <h5 class="mb-0">Total Obat</h5>
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <ion-icon name="medkit" class="text-primary" style="font-size: 2.5rem;"></ion-icon>
                </div>
                <h2 class="text-primary mb-3">{{ \App\Models\Medicine::count() }}</h2>
                <a href="{{ route('medicine.home') }}" class="btn btn-primary rounded-3 w-100">Kelola Obat</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-success h-100 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white text-center py-3 rounded-0">
                <h5 class="mb-0">Total Penjualan</h5>
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <ion-icon name="receipt" class="text-success" style="font-size: 2.5rem;"></ion-icon>
                </div>
                <h2 class="text-success mb-3">{{ \App\Models\Order::count() }}</h2>
                <a href="{{ route('order.data') }}" class="btn btn-success rounded-3 w-100">Lihat Laporan</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card border-info h-100 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-info text-white text-center py-3 rounded-0">
                <h5 class="mb-0">Total Kasir</h5>
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <ion-icon name="people" class="text-info" style="font-size: 2.5rem;"></ion-icon>
                </div>
                <h2 class="text-info mb-3">{{ \App\Models\User::where('role', 'cashier')->count() }}</h2>
                <a href="{{ route('user.home') }}" class="btn btn-info rounded-3 w-100">Kelola Kasir</a>
            </div>
        </div>
    </div>
</div>

<!-- Admin Quick Access Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card rounded-4 shadow-sm">
            <div class="card-header bg-light rounded-0 rounded-top-4">
                <h5 class="mb-0"><ion-icon name="settings-outline" class="me-2 text-warning"></ion-icon> Menu Admin</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('medicine.create') }}" class="btn btn-outline-primary rounded-3 w-100 p-3">
                            <ion-icon name="add-circle-outline" class="me-2"></ion-icon> Tambah Obat
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('medicine.stock') }}" class="btn btn-outline-warning rounded-3 w-100 p-3">
                            <ion-icon name="cube-outline" class="me-2"></ion-icon> Kelola Stok
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('user.create') }}" class="btn btn-outline-info rounded-3 w-100 p-3">
                            <ion-icon name="person-add-outline" class="me-2"></ion-icon> Tambah User
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('order.export-excel') }}" class="btn btn-outline-success rounded-3 w-100 p-3">
                            <ion-icon name="download-outline" class="me-2"></ion-icon> Export Laporan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cashier Performance Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card rounded-4 shadow-sm">
            <div class="card-header bg-light rounded-0 rounded-top-4">
                <h5 class="mb-0"><ion-icon name="bar-chart-outline" class="me-2 text-primary"></ion-icon> Performa Kasir Hari Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama Kasir</th>
                                <th>Jumlah Transaksi</th>
                                <th>Total Pendapatan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $cashiers = \App\Models\User::where('role', 'cashier')->get();
                            @endphp
                            @forelse($cashiers as $cashier)
                                @php
                                    $todayTransactions = \App\Models\Order::where('user_id', $cashier->id)->whereDate('created_at', today())->get();
                                    $transactionCount = $todayTransactions->count();
                                    $totalRevenue = $todayTransactions->sum('total_price');
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $cashier->name }}</strong>
                                        @if($transactionCount > 0)
                                            <br><small class="text-success">Aktif hari ini</small>
                                        @else
                                            <br><small class="text-muted">Tidak ada transaksi</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary rounded-3">{{ $transactionCount }} transaksi</span>
                                    </td>
                                    <td>
                                        <strong class="text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        @if($transactionCount > 0)
                                            <a href="{{ route('order.data') }}?cashier_id={{ $cashier->id }}" class="btn btn-outline-primary btn-sm rounded-3">
                                                <ion-icon name="eye-outline"></ion-icon> Lihat Detail
                                            </a>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm rounded-3" disabled>
                                                <ion-icon name="eye-off-outline"></ion-icon> Tidak Ada Data
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Tidak ada kasir yang terdaftar</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <th>Total</th>
                                <th>{{ \App\Models\Order::whereDate('created_at', today())->count() }} transaksi</th>
                                <th>Rp {{ number_format(\App\Models\Order::whereDate('created_at', today())->sum('total_price'), 0, ',', '.') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card rounded-4 shadow-sm">
            <div class="card-header bg-light rounded-0 rounded-top-4">
                <h5 class="mb-0"><ion-icon name="time-outline" class="me-2 text-primary"></ion-icon> Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pembeli</th>
                                <th>Kasir</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Order::with('user')->latest()->limit(5)->get() as $order)
                                <tr>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->name_customer }}</td>
                                    <td>{{ $order->user ? $order->user->name : 'User tidak ditemukan' }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-success rounded-3">Selesai</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada transaksi terbaru</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(\App\Models\Order::count() > 5)
                <div class="text-center mt-3">
                    <a href="{{ route('order.data') }}" class="btn btn-outline-primary rounded-3">Lihat Semua Transaksi</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

@if (Auth::user()->role == "cashier")
<div class="row g-4">
    <div class="col-md-6 mb-4">
        <div class="card border-primary h-100 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white text-center py-3 rounded-0">
                <h5 class="mb-0">Penjualan Hari Ini</h5>
                <small>Transaksi oleh {{ Auth::user()->name }}</small>
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <ion-icon name="receipt" class="text-primary" style="font-size: 2.5rem;"></ion-icon>
                </div>
                <h2 class="text-primary mb-3">{{ \App\Models\Order::where('user_id', Auth::user()->id)->whereDate('created_at', today())->count() }}</h2>
                <a href="{{ route('kasir.order.index') }}" class="btn btn-primary rounded-3 w-100">Lihat Transaksi</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card border-success h-100 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-success text-white text-center py-3 rounded-0">
                <h5 class="mb-0">Total Pendapatan Hari Ini</h5>
                <small>Dari transaksi {{ Auth::user()->name }}</small>
            </div>
            <div class="card-body text-center py-4">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px;">
                    <ion-icon name="cash" class="text-success" style="font-size: 2.5rem;"></ion-icon>
                </div>
                <h2 class="text-success mb-3">Rp {{ number_format(\App\Models\Order::where('user_id', Auth::user()->id)->whereDate('created_at', today())->sum('total_price'), 0, ',', '.') }}</h2>
                <a href="{{ route('kasir.order.index') }}" class="btn btn-success rounded-3 w-100">Lihat Detail</a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card rounded-4 shadow-sm">
            <div class="card-header bg-light rounded-0 rounded-top-4">
                <h5 class="mb-0"><ion-icon name="flash-outline" class="me-2 text-warning"></ion-icon> Akses Cepat Kasir</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <a href="{{ route('kasir.order.create') }}" class="btn btn-outline-primary rounded-3 w-100 p-3">
                            <ion-icon name="add-circle-outline" class="me-2"></ion-icon> Transaksi Baru
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('kasir.order.create') }}" class="btn btn-outline-success rounded-3 w-100 p-3">
                            <ion-icon name="search-outline" class="me-2"></ion-icon> Cari Obat
                        </a>
                    </div>
                    <div class="col-md-4">
                        <a href="{{ route('kasir.order.index') }}" class="btn btn-outline-info rounded-3 w-100 p-3">
                            <ion-icon name="analytics-outline" class="me-2"></ion-icon> Riwayat Transaksi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions Section -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card rounded-4 shadow-sm">
            <div class="card-header bg-light rounded-0 rounded-top-4">
                <h5 class="mb-0"><ion-icon name="time-outline" class="me-2 text-primary"></ion-icon> Transaksi Terbaru Anda</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Pembeli</th>
                                <th>Total Harga</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(\App\Models\Order::where('user_id', Auth::user()->id)->latest()->limit(5)->get() as $order)
                                <tr>
                                    <td>{{ $order->order_id }}</td>
                                    <td>{{ $order->name_customer }}</td>
                                    <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                                    <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <span class="badge bg-success rounded-3">Selesai</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada transaksi hari ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(\App\Models\Order::where('user_id', Auth::user()->id)->count() > 5)
                <div class="text-center mt-3">
                    <a href="{{ route('kasir.order.index') }}" class="btn btn-outline-primary rounded-3">Lihat Semua Transaksi</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif
@endsection