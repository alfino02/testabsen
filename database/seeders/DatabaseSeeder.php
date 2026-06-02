<?php

namespace Database\Seeders;

use App\Models\AttendanceSetting;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Attendance Settings ─────────────────────────────────
        AttendanceSetting::create([
            'check_in_start'          => '07:00:00',
            'check_in_end'            => '09:00:00',
            'check_out_start'         => '16:00:00',
            'check_out_end'           => '20:00:00',
            'late_tolerance_minutes'  => 15,
            'location_lat'            => -7.2574719,   // Surabaya default
            'location_lng'            => 112.7520883,
            'location_radius_meters'  => 200,
            'location_name'           => 'Kantor VegiePack Surabaya',
            'is_active'               => true,
        ]);

        // ── Sample Employees ────────────────────────────────────
        $employees = [
            ['name' => 'Budi Santoso',     'employee_id' => 'VP-001', 'department' => 'Operasional',  'position' => 'Kepala Gudang'],
            ['name' => 'Siti Rahayu',      'employee_id' => 'VP-002', 'department' => 'Keuangan',     'position' => 'Staff Keuangan'],
            ['name' => 'Ahmad Wijaya',     'employee_id' => 'VP-003', 'department' => 'Operasional',  'position' => 'Driver'],
            ['name' => 'Dewi Kusuma',      'employee_id' => 'VP-004', 'department' => 'Sales',        'position' => 'Sales Executive'],
            ['name' => 'Rizky Pratama',    'employee_id' => 'VP-005', 'department' => 'IT',           'position' => 'IT Support'],
            ['name' => 'Linda Setiawan',   'employee_id' => 'VP-006', 'department' => 'Operasional',  'position' => 'Packer'],
            ['name' => 'Hendra Gunawan',   'employee_id' => 'VP-007', 'department' => 'Logistik',     'position' => 'Kurir'],
            ['name' => 'Rina Marlina',     'employee_id' => 'VP-008', 'department' => 'HR',           'position' => 'HRD Staff'],
        ];

        foreach ($employees as $emp) {
            Employee::create(array_merge($emp, ['status' => 'active']));
        }
    }
}
