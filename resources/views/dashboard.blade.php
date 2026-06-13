@extends('layouts.app')

@section('title', 'Dashboard - Mini ERP')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Page -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="text-white mb-1">Dashboard</h1>
            <p class="text-muted mb-0">Ringkasan data operasional perusahaan terkini.</p>
        </div>
        <div class="text-muted" style="font-size: 0.9rem;">
            <i class="fa-regular fa-calendar-days me-2"></i>{{ date('d M Y') }}
        </div>
    </div>

    <!-- Stats Section -->
    <div class="row g-4 mb-5">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-stat blue">
                <div class="text-muted fw-medium mb-1">Total Karyawan</div>
                <div class="fs-2 fw-bold text-white">{{ number_format($totalEmployees) }}</div>
                <div class="text-muted mt-2" style="font-size: 0.8rem;">Staf aktif terdaftar</div>
                <i class="fa-solid fa-user-group stat-icon text-primary"></i>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-stat green">
                <div class="text-muted fw-medium mb-1">Total Departemen</div>
                <div class="fs-2 fw-bold text-white">{{ number_format($totalDepartments) }}</div>
                <div class="text-muted mt-2" style="font-size: 0.8rem;">Divisi struktural</div>
                <i class="fa-solid fa-building stat-icon text-success"></i>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-stat warning">
                <div class="text-muted fw-medium mb-1">Beban Gaji Bulan Ini</div>
                <div class="fs-2 fw-bold text-warning">Rp {{ number_format($monthlyPayroll, 0, ',', '.') }}</div>
                <div class="text-muted mt-2" style="font-size: 0.8rem;">Gaji terbayar bulan berjalan</div>
                <i class="fa-solid fa-money-bill-wave stat-icon text-warning"></i>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card-stat danger">
                <div class="text-muted fw-medium mb-1">Total Penjualan</div>
                <div class="fs-2 fw-bold text-danger">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
                <div class="text-muted mt-2" style="font-size: 0.8rem;">Akumulasi nilai transaksi</div>
                <i class="fa-solid fa-cart-shopping stat-icon text-danger"></i>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="row g-4">
        <!-- Latest Employees -->
        <div class="col-12 col-lg-6">
            <div class="card-panel-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="text-white mb-0">Karyawan Terbaru</h4>
                    <a href="{{ route('employees.index') }}" class="btn btn-sm btn-secondary-custom">Lihat Semua</a>
                </div>
                
                @if($latestEmployees->isEmpty())
                    <p class="text-muted">Belum ada data karyawan.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-custom text-white">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Departemen</th>
                                    <th>Gaji Pokok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestEmployees as $emp)
                                    <tr>
                                        <td class="fw-semibold">{{ $emp->full_name }}</td>
                                        <td><span class="badge bg-secondary">{{ $emp->department->name }}</span></td>
                                        <td>Rp {{ number_format($emp->salary, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Latest Sales Orders -->
        <div class="col-12 col-lg-6">
            <div class="card-panel-custom">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="text-white mb-0">Transaksi Penjualan Terkini</h4>
                    <a href="{{ route('sales.index') }}" class="btn btn-sm btn-secondary-custom">Lihat Semua</a>
                </div>

                @if($latestSales->isEmpty())
                    <p class="text-muted">Belum ada data transaksi.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-custom text-white">
                            <thead>
                                <tr>
                                    <th>Pelanggan</th>
                                    <th class="text-end">Jumlah</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($latestSales as $sale)
                                    <tr>
                                        <td>{{ $sale->customer_name }}</td>
                                        <td class="text-end">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                        <td class="text-center">
                                            <span class="badge badge-custom badge-{{ $sale->status }}">
                                                {{ ucfirst($sale->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
