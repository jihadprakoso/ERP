@extends('layouts.app')

@section('title', 'Manajemen Penggajian - Mini ERP')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-white mb-1">Manajemen Penggajian (Payroll)</h1>
            <p class="text-muted mb-0">Hitung slip gaji bulanan staf, tunjangan, potongan, serta status pembayaran.</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalAddPayroll">
            <i class="fa-solid fa-file-invoice-dollar me-2"></i> Generate Gaji Baru
        </button>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-custom alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-circle-check text-success me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->has('payroll_error'))
        <div class="alert alert-danger-custom alert-dismissible fade show mb-4" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first('payroll_error') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Table Container -->
    <div class="card-panel-custom">
        <div class="table-responsive">
            <table class="table table-custom text-white">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Karyawan</th>
                        <th>Departemen</th>
                        <th class="text-end">Tunjangan</th>
                        <th class="text-end">Potongan</th>
                        <th class="text-end">Total Bersih (Net)</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($payrolls->isEmpty())
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada record penggajian yang di-generate.</td>
                        </tr>
                    @else
                        @foreach($payrolls as $pay)
                            <tr>
                                <td class="fw-semibold text-primary">
                                    {{ date("F", mktime(0, 0, 0, $pay->month, 10)) }} {{ $pay->year }}
                                </td>
                                <td>{{ $pay->employee->full_name }}</td>
                                <td><span class="badge bg-secondary">{{ $pay->employee->department->name }}</span></td>
                                <td class="text-end">Rp {{ number_format($pay->allowance, 0, ',', '.') }}</td>
                                <td class="text-end text-danger">-Rp {{ number_format($pay->deduction, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($pay->net_salary, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge badge-custom badge-{{ $pay->status }}">
                                        {{ $pay->status === 'paid' ? 'Paid (Lunas)' : 'Pending' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{ route('payrolls.payslip', $pay->id) }}" target="_blank" class="btn btn-sm btn-secondary-custom">
                                            <i class="fa-solid fa-print"></i> Slip
                                        </a>
                                        @if($pay->status === 'pending')
                                            <button class="btn btn-sm btn-success pay-btn" 
                                                    data-id="{{ $pay->id }}"
                                                    data-bs-toggle="modal" data-bs-target="#modalPayPayroll">
                                                <i class="fa-solid fa-check"></i> Lunas
                                            </button>
                                        @endif
                                        <button class="btn btn-sm btn-outline-danger delete-btn" 
                                                data-id="{{ $pay->id }}"
                                                data-name="{{ $pay->employee->full_name }}"
                                                data-periode="{{ date('F', mktime(0, 0, 0, $pay->month, 10)) }} {{ $pay->year }}"
                                                data-bs-toggle="modal" data-bs-target="#modalDeletePayroll">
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

<!-- Modal: Generate Gaji -->
<div class="modal fade" id="modalAddPayroll" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>Generate Slip Gaji</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form action="{{ route('payrolls.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group-custom">
                        <label class="form-label-custom">Pilih Karyawan <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-control-custom" required>
                            <option value="" disabled selected>-- Pilih Karyawan --</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} (Gaji Pokok: Rp {{ number_format($emp->salary, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Bulan <span class="text-danger">*</span></label>
                                <select name="month" class="form-control-custom" required>
                                    @for($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ date('n') == $m ? 'selected' : '' }}>
                                            {{ date('F', mktime(0, 0, 0, $m, 10)) }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Tahun <span class="text-danger">*</span></label>
                                <select name="year" class="form-control-custom" required>
                                    @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                                        <option value="{{ $y }}" {{ date('Y') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Tunjangan Tambahan (Rp)</label>
                                <input type="number" name="allowance" class="form-control-custom" value="0" min="0">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Potongan Gaji (Rp)</label>
                                <input type="number" name="deduction" class="form-control-custom" value="0" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status" class="form-control-custom" required>
                            <option value="pending" selected>Pending</option>
                            <option value="paid">Paid (Lunas)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Generate Gaji</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Bayar Lunas Gaji -->
<div class="modal fade" id="modalPayPayroll" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-circle-check text-success me-2"></i>Konfirmasi Pelunasan</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form id="payForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="paid">
                <div class="modal-body p-4 text-center">
                    <p class="text-muted">Apakah Anda yakin ingin memproses pelunasan pembayaran gaji ini?</p>
                    <p class="text-white fw-bold">Status akan diubah menjadi "Paid" dengan tanggal pembayaran hari ini.</p>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success py-2 px-3 fw-bold">Konfirmasi Lunas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Hapus Gaji -->
<div class="modal fade" id="modalDeletePayroll" tabindex="-1" aria-hidden="true">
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
                    <p class="text-muted">Apakah Anda yakin ingin menghapus record penggajian berikut?</p>
                    <h4 class="text-white mt-2" id="delete-name">Nama Karyawan</h4>
                    <p class="text-primary fw-semibold" id="delete-periode">Januari 2026</p>
                    <p class="text-danger" style="font-size: 0.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger py-2 px-3 fw-bold">Hapus Record</button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    // Populate Pay Form
    const payButtons = document.querySelectorAll(".pay-btn");
    payButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("payForm").action = "{{ url('payrolls') }}/" + id;
        });
    });

    // Populate Delete Modal
    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("deleteForm").action = "{{ url('payrolls') }}/" + id;
            document.getElementById("delete-name").innerText = this.dataset.name;
            document.getElementById("delete-periode").innerText = "Periode: " + this.dataset.periode;
        });
    });
});
</script>
@endsection
@endsection
