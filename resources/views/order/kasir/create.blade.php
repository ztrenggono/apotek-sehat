@extends('layouts.template')

@section('title', 'Transaksi Baru - Kasir')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Card -->
            <div class="card mb-4 fade-in-up" data-aos="fade-up">
                <div class="card-header">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h4 class="mb-0">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Transaksi Pembelian Baru
                            </h4>
                            <p class="mb-0 mt-2 opacity-75">
                                <i class="fas fa-user me-2"></i>
                                Penanggung Jawab: <strong>{{ Auth::user() ? Auth::user()->name : 'User' }}</strong>
                            </p>
                        </div>
                        <div class="text-end">
                            <div class="badge bg-white text-primary fs-6">
                                <i class="fas fa-calendar me-2"></i>
                                {{ now()->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="card mb-4 fade-in-up" data-aos="fade-up" data-aos-delay="100">
                <div class="card-body p-4">
                    <form action="{{ route('kasir.order.store')}}" method="POST" id="orderForm">
                        @csrf
                        
                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4 fade-in-up" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                                    <div>
                                        <strong>Perhatian!</strong> Mohon perbaiki kesalahan berikut:
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        @if (Session::get('failed'))
                            <div class="alert alert-danger mb-4 fade-in-up" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-times-circle me-3 fs-4"></i>
                                    <div>{{ Session::get('failed') }}</div>
                                </div>
                            </div>
                        @endif

                        <!-- Customer Information -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="name_customer" class="form-label">
                                    <i class="fas fa-user me-2"></i>Nama Pembeli <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control" id="name_customer" name="name_customer" 
                                           value="{{ old('name_customer') }}" placeholder="Masukkan nama pembeli" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="phone_customer" class="form-label">
                                    <i class="fas fa-phone me-2"></i>No. Telepon (Opsional)
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-phone"></i>
                                    </span>
                                    <input type="tel" class="form-control" id="phone_customer" name="phone_customer" 
                                           value="{{ old('phone_customer') }}" placeholder="Masukkan nomor telepon">
                                </div>
                            </div>
                        </div>

                        <!-- Medicine Selection -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <label class="form-label mb-0">
                                    <i class="fas fa-pills me-2"></i>Daftar Obat
                                </label>
                                <button type="button" class="btn btn-primary btn-sm" id="add-row">
                                    <i class="fas fa-plus-circle me-2"></i>Tambah Obat
                                </button>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-hover" id="medicine-table">
                                    <thead>
                                        <tr>
                                            <th width="30%">
                                                <i class="fas fa-capsules me-2"></i>Obat
                                            </th>
                                            <th width="15%">
                                                <i class="fas fa-cube me-2"></i>Stok
                                            </th>
                                            <th width="15%">
                                                <i class="fas fa-sort-numeric-up me-2"></i>Jumlah
                                            </th>
                                            <th width="20%">
                                                <i class="fas fa-tag me-2"></i>Harga
                                            </th>
                                            <th width="15%">
                                                <i class="fas fa-calculator me-2"></i>Sub Total
                                            </th>
                                            <th width="5%">
                                                <i class="fas fa-trash me-2"></i>Aksi
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="medicine-rows">
                                        <tr class="medicine-row fade-in-up">
                                            <td>
                                                <select name="medicines[]" class="form-select medicine-select" required>
                                                    <option value="" disabled selected>Pilih obat</option>
                                                    @foreach ($medicines as $item)
                                                        <option value="{{ $item['id'] }}" data-stock="{{ $item['stock'] }}" data-price="{{ $item['price'] }}">
                                                            {{ $item['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <div class="stock-info">
                                                    <input type="text" class="form-control stock-display" readonly value="-">
                                                    <small class="text-muted stock-status"></small>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" name="qtys[]" class="form-control qty-input" min="1" value="1" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control price-display" readonly>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control subtotal-display" readonly>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-row" title="Hapus">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Total Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="card bg-light border-primary">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="text-muted">Subtotal:</span>
                                            <span class="fw-bold">Rp <span id="subtotal-price">0</span></span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="text-muted">Pajak (11%):</span>
                                            <span class="fw-bold">Rp <span id="tax-price">0</span></span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <h5 class="mb-0">Total:</h5>
                                            <h4 class="mb-0 text-primary">Rp <span id="total-price">0</span></h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('kasir.order.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" id="preview-btn">
                                    <i class="fas fa-eye me-2"></i> Preview
                                </button>
                                <button type="button" class="btn btn-success pulse" data-bs-toggle="modal" data-bs-target="#confirmModal">
                                    <i class="fas fa-check-circle me-2"></i> Konfirmasi Pembelian
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="confirmModalLabel">
                    <i class="fas fa-check-circle me-2"></i>Konfirmasi Pembelian
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Mohon periksa kembali detail pembelian sebelum melakukan konfirmasi.
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong><i class="fas fa-user me-2"></i>Nama Pembeli:</strong>
                        <p class="mb-0" id="summary-customer">-</p>
                    </div>
                    <div class="col-md-6">
                        <strong><i class="fas fa-phone me-2"></i>No. Telepon:</strong>
                        <p class="mb-0" id="summary-phone">-</p>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong><i class="fas fa-calendar me-2"></i>Tanggal:</strong>
                        <p class="mb-0">{{ now()->format('d M Y H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong><i class="fas fa-user-md me-2"></i>Kasir:</strong>
                        <p class="mb-0">{{ Auth::user() ? Auth::user()->name : 'User' }}</p>
                    </div>
                </div>
                
                <hr>
                
                <div class="mb-3">
                    <strong><i class="fas fa-pills me-2"></i>Daftar Obat:</strong>
                    <div id="order-summary" class="mt-2">
                        <ul id="summary-medicines" class="list-group">
                            <!-- Medicine items will be added here -->
                        </ul>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 offset-md-6">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal:</span>
                                    <strong>Rp <span id="summary-subtotal">0</span></strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span>Pajak (11%):</span>
                                    <strong>Rp <span id="summary-tax">0</span></strong>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <h5>Total:</h5>
                                    <h5 class="text-primary">Rp <span id="summary-total">0</span></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-success" id="confirm-submit">
                    <i class="fas fa-check me-2"></i>Ya, Proses Pembelian
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalLabel">
                    <i class="fas fa-eye me-2"></i>Preview Transaksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Preview content will be generated here -->
                <div id="preview-content">
                    <!-- Content will be inserted here -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="window.print()">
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
    let rowCount = 1;

    // Function to add new row
    $('#add-row').click(function() {
        rowCount++;
        let newRow = `
            <tr class="medicine-row fade-in-up">
                <td>
                    <select name="medicines[]" class="form-select medicine-select" required>
                        <option value="" disabled selected>Pilih obat</option>
                        @foreach ($medicines as $item)
                            <option value="{{ $item['id'] }}" data-stock="{{ $item['stock'] }}" data-price="{{ $item['price'] }}">
                                {{ $item['name'] }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td>
                    <div class="stock-info">
                        <input type="text" class="form-control stock-display" readonly value="-">
                        <small class="text-muted stock-status"></small>
                    </div>
                </td>
                <td>
                    <input type="number" name="qtys[]" class="form-control qty-input" min="1" value="1" required>
                </td>
                <td>
                    <input type="text" class="form-control price-display" readonly>
                </td>
                <td>
                    <input type="text" class="form-control subtotal-display" readonly>
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-row" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#medicine-rows').append(newRow);
        
        // Reinitialize AOS for new elements
        AOS.refresh();
    });

    // Function to remove row
    $(document).on('click', '.remove-row', function() {
        if ($('.medicine-row').length > 1) {
            $(this).closest('tr').fadeOut(300, function() {
                $(this).remove();
                calculateTotal();
            });
        } else {
            showNotification('Minimal harus ada satu obat', 'warning');
        }
    });

    // Function to handle medicine selection
    $(document).on('change', '.medicine-select', function() {
        let select = $(this);
        let medicineId = select.val();
        let row = select.closest('tr');

        if (medicineId) {
            // Get stock and price from data attributes first (for immediate display)
            let stock = select.find('option:selected').data('stock');
            let price = select.find('option:selected').data('price');
            
            row.find('.stock-display').val(stock);
            row.find('.price-display').val('Rp ' + price.toLocaleString('id-ID'));
            
            // Update stock status
            updateStockStatus(row, stock);
            
            // Validate quantity against stock
            let qtyInput = row.find('.qty-input');
            let currentQty = parseInt(qtyInput.val()) || 0;
            
            if (currentQty > stock) {
                qtyInput.val(stock);
                showStockWarning(select.find('option:selected').text(), stock);
            }
            
            // Get detailed data via AJAX
            $.ajax({
                url: '{{ route("kasir.order.getMedicine", ":id") }}'.replace(':id', medicineId),
                type: 'GET',
                success: function(data) {
                    row.find('.price-display').val('Rp ' + data.price.toLocaleString('id-ID'));
                    row.find('.stock-display').val(data.stock);
                    updateStockStatus(row, data.stock);
                    calculateSubtotal(row);
                },
                error: function() {
                    showNotification('Gagal mengambil data obat', 'danger');
                }
            });
        } else {
            row.find('.price-display').val('');
            row.find('.stock-display').val('-');
            row.find('.stock-status').text('');
            row.find('.subtotal-display').val('');
            calculateTotal();
        }
    });

    // Function to handle quantity input
    $(document).on('input', '.qty-input', function() {
        let row = $(this).closest('tr');
        let qty = parseInt($(this).val()) || 0;
        let stock = parseInt(row.find('.stock-display').val()) || 0;
        
        if (qty > stock) {
            $(this).val(stock);
            let medicineName = row.find('.medicine-select option:selected').text();
            showStockWarning(medicineName, stock);
        }
        
        updateStockStatus(row, stock, qty);
        calculateSubtotal(row);
    });

    // Function to update stock status
    function updateStockStatus(row, stock, qty = 0) {
        let statusElement = row.find('.stock-status');
        if (stock <= 5) {
            statusElement.text('(Stok rendah)').addClass('text-danger').removeClass('text-warning text-success');
        } else if (stock <= 10) {
            statusElement.text('(Stok terbatas)').addClass('text-warning').removeClass('text-danger text-success');
        } else {
            statusElement.text('(Stok tersedia)').addClass('text-success').removeClass('text-danger text-warning');
        }
    }

    // Function to calculate subtotal
    function calculateSubtotal(row) {
        let priceText = row.find('.price-display').val();
        let qty = parseInt(row.find('.qty-input').val()) || 0;
        let price = 0;

        if (priceText) {
            price = parseInt(priceText.replace(/[^\d]/g, ''));
        }

        let subtotal = price * qty;
        row.find('.subtotal-display').val('Rp ' + subtotal.toLocaleString('id-ID'));
        calculateTotal();
    }

    // Function to calculate total
    function calculateTotal() {
        let subtotal = 0;
        $('.subtotal-display').each(function() {
            let subtotalText = $(this).val();
            if (subtotalText) {
                subtotal += parseInt(subtotalText.replace(/[^\d]/g, ''));
            }
        });
        
        let tax = Math.round(subtotal * 0.11);
        let total = subtotal + tax;
        
        $('#subtotal-price').text(subtotal.toLocaleString('id-ID'));
        $('#tax-price').text(tax.toLocaleString('id-ID'));
        $('#total-price').text(total.toLocaleString('id-ID'));
    }

    // Handle confirmation modal
    $('#confirmModal').on('show.bs.modal', function() {
        let customerName = $('#name_customer').val();
        let customerPhone = $('#phone_customer').val();
        let subtotal = $('#subtotal-price').text();
        let tax = $('#tax-price').text();
        let total = $('#total-price').text();
        let medicines = [];
        let hasStockIssue = false;

        $('.medicine-row').each(function() {
            let medicineSelect = $(this).find('.medicine-select');
            let medicineName = medicineSelect.find('option:selected').text();
            let qty = parseInt($(this).find('.qty-input').val()) || 0;
            let stock = parseInt($(this).find('.stock-display').val()) || 0;
            let price = $(this).find('.price-display').val();
            let subtotal = $(this).find('.subtotal-display').val();

            if (medicineName && medicineName !== 'Pilih obat') {
                if (qty > stock) {
                    hasStockIssue = true;
                    medicines.push(`
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${medicineName}</strong>
                                <br><small class="text-danger">Qty: ${qty} dari ${stock} stok</small>
                            </div>
                            <span class="badge bg-danger">${subtotal}</span>
                        </li>
                    `);
                } else {
                    medicines.push(`
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${medicineName}</strong>
                                <br><small class="text-muted">Qty: ${qty}</small>
                            </div>
                            <span class="badge bg-primary">${subtotal}</span>
                        </li>
                    `);
                }
            }
        });

        $('#summary-customer').text(customerName || 'Tidak ada');
        $('#summary-phone').text(customerPhone || 'Tidak ada');
        $('#summary-subtotal').text(subtotal);
        $('#summary-tax').text(tax);
        $('#summary-total').text(total);
        $('#summary-medicines').html(medicines.join(''));
        
        // Disable submit button if there are stock issues
        if (hasStockIssue) {
            $('#confirm-submit').prop('disabled', true);
            $('#confirm-submit').html('<i class="fas fa-exclamation-triangle me-2"></i> Perbaiki Stok Terlebih Dahulu');
            $('#confirm-submit').removeClass('btn-success').addClass('btn-warning');
        } else {
            $('#confirm-submit').prop('disabled', false);
            $('#confirm-submit').html('<i class="fas fa-check me-2"></i>Ya, Proses Pembelian');
            $('#confirm-submit').removeClass('btn-warning').addClass('btn-success');
        }
    });

    // Handle preview button
    $('#preview-btn').click(function() {
        let customerName = $('#name_customer').val();
        let customerPhone = $('#phone_customer').val();
        let subtotal = $('#subtotal-price').text();
        let tax = $('#tax-price').text();
        let total = $('#total-price').text();
        let medicines = [];

        $('.medicine-row').each(function() {
            let medicineSelect = $(this).find('.medicine-select');
            let medicineName = medicineSelect.find('option:selected').text();
            let qty = parseInt($(this).find('.qty-input').val()) || 0;
            let price = $(this).find('.price-display').val();
            let subtotal = $(this).find('.subtotal-display').val();

            if (medicineName && medicineName !== 'Pilih obat') {
                medicines.push(`
                    <tr>
                        <td>${medicineName}</td>
                        <td class="text-center">${qty}</td>
                        <td class="text-end">${price}</td>
                        <td class="text-end">${subtotal}</td>
                    </tr>
                `);
            }
        });

        let previewContent = `
            <div class="container">
                <div class="text-center mb-4">
                    <h4><i class="fas fa-plus-medical me-2"></i>Apotek Sehat</h4>
                    <p class="text-muted">Jl. Kesehatan No. 123, Kota Sehat, Indonesia</p>
                    <p class="text-muted">Tel: (021) 1234-5678</p>
                </div>
                
                <div class="row mb-3">
                    <div class="col-6">
                        <strong>Nama:</strong> ${customerName || '-'}<br>
                        <strong>Telepon:</strong> ${customerPhone || '-'}
                    </div>
                    <div class="col-6 text-end">
                        <strong>Tanggal:</strong> {{ now()->format('d M Y H:i') }}<br>
                        <strong>Kasir:</strong> {{ Auth::user() ? Auth::user()->name : 'User' }}
                    </div>
                </div>
                
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${medicines.join('')}
                    </tbody>
                </table>
                
                <div class="row">
                    <div class="col-6 offset-6">
                        <table class="table table-sm">
                            <tr>
                                <td>Subtotal:</td>
                                <td class="text-end">Rp ${subtotal}</td>
                            </tr>
                            <tr>
                                <td>Pajak (11%):</td>
                                <td class="text-end">Rp ${tax}</td>
                            </tr>
                            <tr>
                                <th>Total:</th>
                                <th class="text-end text-primary">Rp ${total}</th>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <p class="text-muted">Terima kasih atas kunjungan Anda!</p>
                </div>
            </div>
        `;

        $('#preview-content').html(previewContent);
        $('#previewModal').modal('show');
    });

    // Handle form submission
    $('#confirm-submit').click(function() {
        if (!$(this).prop('disabled')) {
            // Show loading state
            $(this).html('<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');
            $(this).prop('disabled', true);
            
            // Submit form
            $('#orderForm').submit();
        }
    });

    // Function to show stock warning
    function showStockWarning(medicineName, stock) {
        showNotification(`Stok ${medicineName} hanya tersedia ${stock} unit`, 'warning');
    }

    // Function to show notification
    function showNotification(message, type = 'info') {
        let alertClass = `alert-${type}`;
        let icon = type === 'danger' ? 'exclamation-triangle' : 
                   type === 'warning' ? 'exclamation-circle' : 
                   type === 'success' ? 'check-circle' : 'info-circle';
        
        let notification = `
            <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                 style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                <i class="fas fa-${icon} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        $('body').append(notification);
        
        // Auto hide after 3 seconds
        setTimeout(() => {
            $('.alert').alert('close');
        }, 3000);
    }

    // Initialize tooltips
    $('[title]').tooltip();
});
</script>
@endpush