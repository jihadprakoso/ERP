@extends('layouts.app')

@section('title', 'Transaksi Penjualan - Mini ERP')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-white mb-1">Transaksi Penjualan</h1>
            <p class="text-muted mb-0">Catat dan pantau transaksi penjualan produk perusahaan dan status invoice.</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalAddSales">
            <i class="fa-solid fa-plus me-2"></i> Tambah Transaksi
        </button>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-custom alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-check text-success me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger-custom alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Container -->
    <div class="card-panel-custom">
        <div class="table-responsive">
            <table class="table table-custom text-white">
                <thead>
                    <tr>
                        <th>ID Invoice</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Order</th>
                        <th class="text-end">Total Nilai</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($sales->isEmpty())
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi penjualan tercatat.</td>
                        </tr>
                    @else
                        @foreach($sales as $sale)
                            <tr>
                                <td class="fw-semibold text-primary">INV-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $sale->customer_name }}</td>
                                <td>{{ date('d M Y', strtotime($sale->order_date)) }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-custom badge-{{ $sale->status }}">
                                        {{ ucfirst($sale->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-sm btn-secondary-custom edit-btn" 
                                                data-id="{{ $sale->id }}"
                                                data-status="{{ $sale->status }}"
                                                data-customer="{{ $sale->customer_name }}"
                                                data-bs-toggle="modal" data-bs-target="#modalEditSales">
                                            <i class="fa-solid fa-pen-to-square"></i> Status
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-btn" 
                                                data-id="{{ $sale->id }}"
                                                data-customer="{{ $sale->customer_name }}"
                                                data-invoice="INV-{{ str_pad($sale->id, 5, '0', STR_PAD_LEFT) }}"
                                                data-bs-toggle="modal" data-bs-target="#modalDeleteSales">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Tambah Transaksi -->
<div class="modal fade" id="modalAddSales" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-plus text-primary me-2"></i>Catat Penjualan Baru</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form action="{{ route('sales.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Nama Pelanggan / Perusahaan <span class="text-danger">*</span></label>
                        <input type="text" name="customer_name" class="form-control-custom" placeholder="Contoh: PT Angin Ribut" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Tanggal Order <span class="text-danger">*</span></label>
                                <input type="date" name="order_date" class="form-control-custom" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Total Nilai Order (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="total_amount" class="form-control-custom" placeholder="Contoh: 15000000" min="0" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Status Transaksi <span class="text-danger">*</span></label>
                        <select name="status" class="form-control-custom" required>
                            <option value="pending" selected>Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Status -->
<div class="modal fade" id="modalEditSales" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Update Status Invoice</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <p class="text-muted">Perbarui status transaksi penjualan untuk pelanggan:</p>
                    <h5 class="text-white mb-4" id="edit-customer">Customer</h5>
                    
                    <div class="form-group-custom">
                        <label class="form-label-custom">Status Transaksi <span class="text-danger">*</span></label>
                        <select name="status" id="edit-status" class="form-control-custom" required>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom" style="background-color: var(--accent-warning); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Hapus Transaksi -->
<div class="modal fade" id="modalDeleteSales" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom text-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-body p-4 text-center">
                    <p class="text-muted">Apakah Anda yakin ingin menghapus data transaksi penjualan ini?</p>
                    <h4 class="text-white mt-2" id="delete-customer">Pelanggan</h4>
                    <p class="text-primary fw-semibold" id="delete-invoice">INV-00000</p>
                    <p class="text-danger" style="font-size: 0.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger py-2 px-3 fw-bold">Hapus Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Populate Edit Modal
    const editButtons = document.querySelectorAll(".edit-btn");
    editButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("editForm").action = "{{ url('sales') }}/" + id;
            document.getElementById("edit-customer").innerText = this.dataset.customer;
            document.getElementById("edit-status").value = this.dataset.status;
        });
    });

    // Populate Delete Modal
    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("deleteForm").action = "{{ url('sales') }}/" + id;
            document.getElementById("delete-customer").innerText = this.dataset.customer;
            document.getElementById("delete-invoice").innerText = "No. Invoice: " + this.dataset.invoice;
        });
    });
});
</script>
@endsection
@endsection
