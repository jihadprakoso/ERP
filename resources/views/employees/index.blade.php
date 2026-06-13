@extends('layouts.app')

@section('title', 'Manajemen Karyawan - Mini ERP')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-white mb-1">Manajemen Karyawan</h1>
            <p class="text-muted mb-0">Kelola staf divisi, informasi kontak, tanggal masuk, dan gaji pokok.</p>
        </div>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalAddEmployee">
            <i class="fa-solid fa-plus me-2"></i> Tambah Karyawan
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
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Departemen</th>
                        <th class="text-end">Gaji Pokok</th>
                        <th>Tanggal Masuk</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if($employees->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Data karyawan tidak ditemukan.</td>
                        </tr>
                    @else
                        @foreach($employees as $emp)
                            <tr>
                                <td class="fw-semibold">{{ $emp->full_name }}</td>
                                <td>{{ $emp->email }}</td>
                                <td>{{ $emp->phone ?? '-' }}</td>
                                <td><span class="badge bg-secondary">{{ $emp->department->name }}</span></td>
                                <td class="text-end">Rp {{ number_format($emp->salary, 0, ',', '.') }}</td>
                                <td>{{ date('d M Y', strtotime($emp->join_date)) }}</td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn btn-sm btn-secondary-custom edit-btn" 
                                                data-id="{{ $emp->id }}"
                                                data-first="{{ $emp->first_name }}"
                                                data-last="{{ $emp->last_name }}"
                                                data-email="{{ $emp->email }}"
                                                data-phone="{{ $emp->phone }}"
                                                data-dept="{{ $emp->department_id }}"
                                                data-salary="{{ intval($emp->salary) }}"
                                                data-date="{{ $emp->join_date }}"
                                                data-bs-toggle="modal" data-bs-target="#modalEditEmployee">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-btn" 
                                                data-id="{{ $emp->id }}"
                                                data-name="{{ $emp->full_name }}"
                                                data-bs-toggle="modal" data-bs-target="#modalDeleteEmployee">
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

<!-- Modal: Tambah Karyawan -->
<div class="modal fade" id="modalAddEmployee" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-plus text-primary me-2"></i>Tambah Karyawan</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form action="{{ route('employees.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nama Depan <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control-custom" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nama Belakang <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control-custom" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group-custom">
                        <label class="form-label-custom">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-custom" required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control-custom">
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Departemen / Divisi <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-control-custom" required>
                            <option value="" disabled selected>-- Pilih Departemen --</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Gaji Pokok (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="salary" class="form-control-custom" value="5000000" min="0" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" class="form-control-custom" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Karyawan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Karyawan -->
<div class="modal fade" id="modalEditEmployee" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-custom">
            <div class="modal-header modal-header-custom">
                <h5 class="modal-title modal-title-custom"><i class="fa-solid fa-pen-to-square text-warning me-2"></i>Edit Data Karyawan</h5>
                <button type="button" class="close-btn-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nama Depan <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" id="edit-first" class="form-control-custom" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Nama Belakang <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" id="edit-last" class="form-control-custom" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group-custom">
                        <label class="form-label-custom">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="edit-email" class="form-control-custom" required>
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Nomor Telepon</label>
                        <input type="text" name="phone" id="edit-phone" class="form-control-custom">
                    </div>

                    <div class="form-group-custom">
                        <label class="form-label-custom">Departemen / Divisi <span class="text-danger">*</span></label>
                        <select name="department_id" id="edit-dept" class="form-control-custom" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Gaji Pokok (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="salary" id="edit-salary" class="form-control-custom" min="0" required>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group-custom">
                                <label class="form-label-custom">Tanggal Masuk <span class="text-danger">*</span></label>
                                <input type="date" name="join_date" id="edit-date" class="form-control-custom" required>
                            </div>
                        </div>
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

<!-- Modal: Hapus Karyawan -->
<div class="modal fade" id="modalDeleteEmployee" tabindex="-1" aria-hidden="true">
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
                    <p class="text-muted">Apakah Anda yakin ingin menghapus data karyawan berikut?</p>
                    <h4 class="text-white mt-2 mb-4" id="delete-name">Nama Karyawan</h4>
                    <p class="text-danger" style="font-size: 0.85rem;"><i class="fa-solid fa-triangle-exclamation me-1"></i> Tindakan ini permanen dan akan menghapus riwayat gaji/payroll karyawan ini secara otomatis.</p>
                </div>
                <div class="modal-footer modal-footer-custom">
                    <button type="button" class="btn btn-secondary-custom" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger py-2 px-3 fw-bold">Hapus Karyawan</button>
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
            document.getElementById("editForm").action = "{{ url('employees') }}/" + id;
            document.getElementById("edit-first").value = this.dataset.first;
            document.getElementById("edit-last").value = this.dataset.last;
            document.getElementById("edit-email").value = this.dataset.email;
            document.getElementById("edit-phone").value = this.dataset.phone;
            document.getElementById("edit-dept").value = this.dataset.dept;
            document.getElementById("edit-salary").value = this.dataset.salary;
            document.getElementById("edit-date").value = this.dataset.date;
        });
    });

    // Populate Delete Modal
    const deleteButtons = document.querySelectorAll(".delete-btn");
    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function () {
            const id = this.dataset.id;
            document.getElementById("deleteForm").action = "{{ url('employees') }}/" + id;
            document.getElementById("delete-name").innerText = this.dataset.name;
        });
    });
});
</script>
@endsection
@endsection
