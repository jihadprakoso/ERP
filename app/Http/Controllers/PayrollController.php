<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index()
    {
        $payrolls = Payroll::with('employee.department')->latest()->get();
        $employees = Employee::orderBy('first_name')->get();
        return view('payrolls.index', compact('payrolls', 'employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2030',
            'allowance' => 'required|numeric|min:0',
            'deduction' => 'required|numeric|min:0',
            'status' => 'required|in:paid,pending'
        ]);

        // Check if payroll already exists for the employee/month/year
        $exists = Payroll::where('employee_id', $request->employee_id)
            ->where('month', $request->month)
            ->where('year', $request->year)
            ->exists();

        if ($exists) {
            return back()->withErrors(['payroll_error' => 'Data gaji karyawan tersebut untuk bulan dan tahun ini sudah pernah digenerate.']);
        }

        $employee = Employee::findOrFail($request->employee_id);
        $basic_salary = $employee->salary;
        $allowance = floatval($request->allowance);
        $deduction = floatval($request->deduction);
        $net_salary = $basic_salary + $allowance - $deduction;

        Payroll::create([
            'employee_id' => $request->employee_id,
            'month' => $request->month,
            'year' => $request->year,
            'allowance' => $allowance,
            'deduction' => $deduction,
            'net_salary' => $net_salary,
            'status' => $request->status,
            'payment_date' => $request->status === 'paid' ? date('Y-m-d') : null
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Slip gaji berhasil digenerate.');
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'status' => 'required|in:paid,pending'
        ]);

        $payroll->update([
            'status' => $request->status,
            'payment_date' => $request->status === 'paid' ? date('Y-m-d') : null
        ]);

        return redirect()->route('payrolls.index')->with('success', 'Status pembayaran gaji berhasil diperbarui.');
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return redirect()->route('payrolls.index')->with('success', 'Data record gaji berhasil dihapus.');
    }

    public function payslip(Payroll $payroll)
    {
        $payroll->load('employee.department');
        return view('payrolls.payslip', compact('payroll'));
    }
}
