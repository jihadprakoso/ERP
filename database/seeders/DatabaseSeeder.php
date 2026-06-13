<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\SalesOrder;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed admin user (Default login: admin@erp.com / admin)
        User::updateOrCreate(
            ['email' => 'admin@erp.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin'),
            ]
        );

        // 2. Seed departments
        $hr = Department::firstOrCreate(['code' => 'HR'], ['name' => 'Human Resource']);
        $it = Department::firstOrCreate(['code' => 'IT'], ['name' => 'Information Technology']);
        $mkt = Department::firstOrCreate(['code' => 'MKT'], ['name' => 'Marketing & Sales']);

        // 3. Seed employees
        $emp1 = Employee::firstOrCreate(
            ['email' => 'johndoe@erp.com'],
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'phone' => '08123456789',
                'department_id' => $it->id,
                'salary' => 8500000.00,
                'join_date' => '2025-01-15'
            ]
        );

        $emp2 = Employee::firstOrCreate(
            ['email' => 'janesmith@erp.com'],
            [
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'phone' => '08987654321',
                'department_id' => $hr->id,
                'salary' => 7000000.00,
                'join_date' => '2025-03-01'
            ]
        );

        // 4. Seed payrolls
        Payroll::firstOrCreate(
            [
                'employee_id' => $emp1->id,
                'month' => 5,
                'year' => 2026
            ],
            [
                'allowance' => 500000.00,
                'deduction' => 100000.00,
                'net_salary' => 8900000.00,
                'status' => 'paid',
                'payment_date' => '2026-05-25'
            ]
        );

        Payroll::firstOrCreate(
            [
                'employee_id' => $emp2->id,
                'month' => 5,
                'year' => 2026
            ],
            [
                'allowance' => 300000.00,
                'deduction' => 500000.00,
                'net_salary' => 6800000.00,
                'status' => 'pending',
                'payment_date' => null
            ]
        );

        // 5. Seed sales orders
        SalesOrder::firstOrCreate(
            ['customer_name' => 'PT Makmur Sentosa'],
            [
                'order_date' => '2026-06-05',
                'total_amount' => 45000000.00,
                'status' => 'completed'
            ]
        );

        SalesOrder::firstOrCreate(
            ['customer_name' => 'CV Sumber Rejeki'],
            [
                'order_date' => '2026-06-10',
                'total_amount' => 12500000.00,
                'status' => 'processing'
            ]
        );
    }
}
