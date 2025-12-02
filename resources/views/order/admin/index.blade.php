@extends('layouts.template')

@section('title', 'Laporan Pembelian - Admin')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card fade-in-up" data-aos="fade-up">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-0">
                                <i class="fas fa-file-invoice me-2"></i>
                                Laporan Pembelian
                            </h4>
                            <p class="mb-0 mt-2 opacity-75">
                                <i class="fas fa-chart-line me-2"></i>
                                Monitoring dan analisis transaksi pembelian
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-white text-primary fs-6">
                                <i class="fas fa-calendar me-2"></i>
                                {{ now()->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white fade-in-up" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title mb-0">Total Transaksi</h6>
                            <h3 class="mb-0">{{ $orders->total() ?? 0 }}</h3>
                        </div>
                        <div class="float-animation">
                            <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white fade-in-up" data-aos="fade-up" data-aos-delay="200">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title mb-0">Total Revenue</h6>
                            <h3 class="mb-0">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h3>
                        </div>
                        <div class="float-animation">
                            <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white fade-in-up" data-aos="fade-up" data-aos-delay="300">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title mb-0">Total Obat Terjual</h6>
                            <h3 class="mb-0">{{ $totalMedicines ?? 0 }}</h3>
                        </div>
                        <div class="float-animation">
                            <i class="fas fa-pills fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-white fade-in-up" data-aos="fade-up" data-aos-delay="400">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="card-title mb-0">Avg. Transaction</h6>
                            <h3 class="mb-0">Rp {{ number_format($avgTransaction ?? 0, 0, ',', '.') }}</h3>
                        </div>
                        <div class="float-animation">
                            <i class="fas fa-chart-bar fa-2x opacity-75"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card fade-in-up" data-aos="fade-up" data-aos-delay="500">
                <div class="card-body">
                    <form action="{{ route('order.search') }}" method="GET" id="filterForm">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-calendar me-2"></i>Tanggal
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar"></i>
                                    </span>
                                    <input type="date" name="search" id="search" class="form-control" value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-user-tie me-2"></i>Kasir
                                </label>
                                <select name="cashier_id" class="form-select">
                                    <option value="">Semua Kasir</option>
                                    @foreach($cashiers ?? [] as $cashier)
                                        <option value="{{ $cashier->id }}" {{ $selectedCashier == $cashier->id ? 'selected' : '' }}>
                                            {{ $cashier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">
                                    <i class="fas fa-sort me-2"></i>Urutkan
                                </label>
                                <select name="sort" class="form-select">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                                    <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                                    <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>Tertinggi</option>
                                    <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>Terendah</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">&nbsp;</label>
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary flex-fill">
                                        <i class="fas fa-search me-2"></i>Cari
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" id="resetFilter">
                                        <i class="fas fa-redo me-2"></i>Reset
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        @if(request('search') || request('cashier_id') || request('sort'))
                            <div class="mt-3">
                                <div class="alert alert-info d-flex align-items-center justify-content-between">
                                    <div>
                                        <i class="fas fa-filter me-2"></i>
                                        <strong>Filter Aktif:</strong>
                                        @if(request('search'))
                                            <span class="badge bg-primary ms-2">Tanggal: {{ request('search') }}</span>
                                        @endif
                                        @if(request('cashier_id'))
                                            <span class="badge bg-success ms-1">Kasir: {{ $cashiers->find(request('cashier_id'))->name ?? 'Unknown' }}</span>
                                        @endif
                                        @if(request('sort'))
                                            <span class="badge bg-warning ms-1">Urut: {{ request('sort') }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('order.data') }}" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-times me-1"></i>Hapus Filter
                                    </a>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center fade-in-up" data-aos="fade-up" data-aos-delay="600">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>
                        Data Pembelian
                        <span class="badge bg-primary ms-2">{{ $orders->total() ?? 0 }}</span>
                    </h5>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-primary" id="printBtn">
                        <i class="fas fa-print me-2"></i>Cetak
                    </button>
                    <a href="{{ route('order.export-excel') }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="row">
        <div class="col-12">
            <div class="card fade-in-up" data-aos="fade-up" data-aos-delay="700">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="ordersTable">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="20%">Pembeli</th>
                                    <th width="30%">Detail Obat</th>
                                    <th width="15%">Kasir</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="10%">Total</th>
                                    <th width="5%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($orders as $order)
                                    <tr class="order-row" data-order-id="{{ $order->id }}">
                                        <td>
                                            <span class="badge bg-primary">
                                                {{($orders->currentpage()-1) * $orders->perpage() + $loop->index + 1 }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $order->name_customer }}</strong>
                                                    @if($order->phone_customer)
                                                        <br><small class="text-muted">{{ $order->phone_customer }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="medicine-details">
                                                @foreach ($order['medicines'] as $index => $medicine)
                                                    <div class="medicine-item mb-2 @if($index > 0) border-top pt-2 @endif">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <strong>{{ $medicine['nama_medicine'] }}</strong>
                                                                <br><small class="text-muted">
                                                                    <i class="fas fa-tag me-1"></i>Rp {{ number_format($medicine['price'],0,',','.') }}
                                                                    <span class="ms-2"><i class="fas fa-cubes me-1"></i>{{ $medicine['qty'] }}x</span>
                                                                </small>
                                                            </div>
                                                            <span class="badge bg-success">
                                                                Rp {{ number_format($medicine['sub_price'],0,',','.') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                    <i class="fas fa-user-tie"></i>
                                                </div>
                                                <div>
                                                    <span class="badge bg-info">
                                                        {{ $order['user'] ? $order['user']['name'] : 'User tidak ditemukan' }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <i class="fas fa-calendar me-1 text-muted"></i>
                                                {{ Carbon\Carbon::parse($order->created_at)->format('d M Y') }}
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ Carbon\Carbon::parse($order->created_at)->format('H:i') }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-end">
                                                <strong class="text-primary">Rp {{ number_format($order->total_price ?? 0, 0, ',', '.') }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-outline-primary btn-sm view-detail" 
                                                        data-order-id="{{ $order->id }}" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="{{ route('order.download', $order['id'])}}" 
                                                   class="btn btn-outline-success btn-sm" title="Download PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                                <h5>Tidak ada data pembelian</h5>
                                                <p>Belum ada transaksi pembelian yang tercatat.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pagination -->
    @if ($orders->count())
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center fade-in-up" data-aos="fade-up">
                    <div class="text-muted">
                        <i class="fas fa-info-circle me-2"></i>
                        Menampilkan {{ $orders->firstItem() }} - {{ $orders->lastItem() }} dari {{ $orders->total() }} data
                    </div>
                    <div>
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Order Detail Modal -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="orderDetailModalLabel">
                    <i class="fas fa-file-invoice me-2"></i>Detail Pembelian
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="orderDetailContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="printDetail">
                    <i class="fas fa-print me-2"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
    // Reset filter
    $('#resetFilter').click(function() {
        window.location.href = '{{ route('order.data') }}';
    });

    // View order detail
    $('.view-detail').click(function() {
        let orderId = $(this).data('order-id');
        loadOrderDetail(orderId);
    });

    function loadOrderDetail(orderId) {
        // Show loading
        $('#orderDetailContent').html(`
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat detail pembelian...</p>
            </div>
        `);
        
        $('#orderDetailModal').modal('show');
        
        // Simulate loading detail (replace with actual AJAX call)
        setTimeout(() => {
            let orderRow = $(`.order-row[data-order-id="${orderId}"]`);
            let customerName = orderRow.find('td:nth-child(2) strong').text();
            let customerPhone = orderRow.find('td:nth-child(2) small').text();
            let cashierName = orderRow.find('td:nth-child(4) .badge').text();
            let date = orderRow.find('td:nth-child(5) div').html();
            let total = orderRow.find('td:nth-child(6) strong').text();
            let medicines = [];
            
            orderRow.find('.medicine-item').each(function() {
                let medicineName = $(this).find('strong').text();
                let medicineDetails = $(this).find('small').html();
                let medicinePrice = $(this).find('.badge').text();
                
                medicines.push(`
                    <tr>
                        <td>${medicineName}</td>
                        <td>${medicineDetails}</td>
                        <td class="text-end">${medicinePrice}</td>
                    </tr>
                `);
            });
            
            let detailContent = `
                <div class="container">
                    <div class="text-center mb-4">
                        <h4><i class="fas fa-plus-medical me-2"></i>Apotek Sehat</h4>
                        <p class="text-muted">Detail Transaksi Pembelian</p>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong><i class="fas fa-user me-2"></i>Nama Pembeli:</strong>
                            <p class="mb-1">${customerName}</p>
                            @if(customerPhone)
                                <strong><i class="fas fa-phone me-2"></i>No. Telepon:</strong>
                                <p class="mb-0">${customerPhone}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong><i class="fas fa-user-tie me-2"></i>Kasir:</strong>
                            <p class="mb-1">${cashierName}</p>
                            <strong><i class="fas fa-calendar me-2"></i>Tanggal:</strong>
                            <p class="mb-0">${date}</p>
                        </div>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Obat</th>
                                    <th>Detail</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${medicines.join('')}
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 offset-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <h5>Total Pembayaran:</h5>
                                        <h5 class="text-primary">${total}</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            $('#orderDetailContent').html(detailContent);
        }, 1000);
    }

    // Print detail
    $('#printDetail').click(function() {
        let printContent = $('#orderDetailContent').html();
        let printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Detail Pembelian - Apotek Sehat</title>
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
                    <style>
                        body { padding: 20px; }
                        .table { margin-bottom: 20px; }
                        @media print {
                            body { padding: 10px; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.print();
    });

    // Print table
    $('#printBtn').click(function() {
        window.print();
    });

    // Add hover effects to table rows
    $('.order-row').hover(
        function() {
            $(this).addClass('table-active');
        },
        function() {
            $(this).removeClass('table-active');
        }
    );

    // Initialize tooltips
    $('[title]').tooltip();
});
</script>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    .card {
        border: 1px solid #dee2e6 !important;
        box-shadow: none !important;
    }
    
    .btn-group {
        display: none !important;
    }
}

.avatar-sm {
    width: 35px;
    height: 35px;
    font-size: 14px;
}

.medicine-item {
    transition: all 0.3s ease;
}

.medicine-item:hover {
    background-color: #f8f9fa;
    border-radius: 8px;
    padding: 8px;
    margin: -8px;
}

.order-row {
    transition: all 0.3s ease;
}

.order-row:hover {
    background-color: #f0f9ff;
    transform: scale(1.01);
}

.badge {
    font-size: 0.85em;
}

.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}
</style>
@endpush