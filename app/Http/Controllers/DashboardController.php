<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Payroll;
use App\Models\SalesOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        
        $currentMonth = date('n');
        $currentYear = date('Y');
        $monthlyPayroll = Payroll::where('month', $currentMonth)
            ->where('year', $currentYear)
            ->where('status', 'paid')
            ->sum('net_salary');
            
        $totalSales = SalesOrder::sum('total_amount');
        
        $latestEmployees = Employee::with('department')->latest()->take(5)->get();
        $latestSales = SalesOrder::latest()->take(5)->get();
        
        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'monthlyPayroll',
            'totalSales',
            'latestEmployees',
            'latestSales'
        ));
    }
}
