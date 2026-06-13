<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $payroll->employee->full_name }} - {{ date("F Y", mktime(0, 0, 0, $payroll->month, 10)) }}</title>
    
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            background-color: #fff;
            padding: 40px;
            font-size: 14px;
            line-height: 1.6;
        }

        .payslip-box {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 30px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .header-table td {
            vertical-align: top;
        }

        .logo-section h2 {
            margin: 0 0 5px 0;
            font-size: 24px;
            color: #2563eb;
            font-weight: 700;
        }

        .logo-section p {
            margin: 0;
            font-size: 12px;
            color: #666;
        }

        .title-section h3 {
            margin: 0 0 5px 0;
            font-size: 20px;
            text-align: right;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .title-section p {
            margin: 0;
            font-size: 12px;
            color: #666;
            text-align: right;
        }

        .divider {
            border-bottom: 2px solid #2563eb;
            margin-bottom: 20px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        .info-table td {
            padding: 5px 0;
            font-size: 13px;
        }

        .info-table td.label {
            font-weight: 600;
            color: #555;
            width: 15%;
        }

        .info-table td.value {
            width: 35%;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        .details-table th {
            background-color: #f8fafc;
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            font-weight: 600;
        }

        .details-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #eee;
        }

        .details-table tr.total-row td {
            border-top: 2px solid #ddd;
            border-bottom: 2px solid #ddd;
            font-weight: 700;
            font-size: 15px;
            color: #2563eb;
            background-color: #f8fafc;
        }

        .text-right {
            text-align: right !important;
        }

        .signatures {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
        }

        .signatures td {
            text-align: center;
            width: 50%;
            height: 120px;
            vertical-align: bottom;
        }

        .signatures p {
            margin: 0;
            font-size: 13px;
        }

        .signatures .name {
            font-weight: bold;
            text-decoration: underline;
        }

        .no-print-btn {
            display: block;
            max-width: 120px;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #2563eb;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
        }

        @media print {
            .no-print-btn {
                display: none;
            }
            body {
                padding: 0;
            }
            .payslip-box {
                border: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="no-print-btn">Cetak Slip</button>

    <div class="payslip-box">
        <table class="header-table">
            <tr>
                <td class="logo-section">
                    <h2>MINI ERP CORP</h2>
                    <p>Jl. Jenderal Sudirman No. 123, Jakarta Selatan</p>
                </td>
                <td class="title-section">
                    <h3>SLIP GAJI KARYAWAN</h3>
                    <p>Periode: {{ date("F Y", mktime(0, 0, 0, $payroll->month, 10)) }} {{ $payroll->year }}</p>
                </td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td class="label">ID Karyawan:</td>
                <td class="value">EMP-{{ str_pad($payroll->employee->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="label">Tanggal Cetak:</td>
                <td class="value">{{ date('d M Y') }}</td>
            </tr>
            <tr>
                <td class="label">Nama:</td>
                <td class="value">{{ $payroll->employee->full_name }}</td>
                <td class="label">Departemen:</td>
                <td class="value">{{ $payroll->employee->department->name }}</td>
            </tr>
            <tr>
                <td class="label">Telepon:</td>
                <td class="value">{{ $payroll->employee->phone ?? '-' }}</td>
                <td class="label">Status Gaji:</td>
                <td class="value"><strong>{{ strtoupper($payroll->status) }}</strong></td>
            </tr>
            @if($payroll->payment_date)
                <tr>
                    <td class="label"></td>
                    <td class="value"></td>
                    <td class="label">Tgl Bayar:</td>
                    <td class="value">{{ date('d M Y', strtotime($payroll->payment_date)) }}</td>
                </tr>
            @endif
        </table>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Deskripsi Rincian Gaji</th>
                    <th class="text-right" style="width: 30%;">Pendapatan</th>
                    <th class="text-right" style="width: 30%;">Potongan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="text-right">Rp {{ number_format($payroll->employee->salary, 0, ',', '.') }}</td>
                    <td class="text-right">-</td>
                </tr>
                <tr>
                    <td>Tunjangan Tambahan</td>
                    <td class="text-right">Rp {{ number_format($payroll->allowance, 0, ',', '.') }}</td>
                    <td class="text-right">-</td>
                </tr>
                <tr>
                    <td>Potongan Gaji / Denda</td>
                    <td class="text-right">-</td>
                    <td class="text-right" style="color: #ef4444;">Rp {{ number_format($payroll->deduction, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL DITERIMA (NET)</td>
                    <td colspan="2" class="text-right">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="signatures">
            <tr>
                <td>
                    <p>Penerima,</p>
                    <br><br><br><br>
                    <p class="name">{{ $payroll->employee->full_name }}</p>
                </td>
                <td>
                    <p>HRD Manager,</p>
                    <br><br><br><br>
                    <p class="name">Administrator</p>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
