<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSetting;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    /**
     * Dashboard utama admin
     */
    public function dashboard()
    {
        $settings = AttendanceSetting::getActive();
        $today = today()->toDateString();

        $stats = [
            'total_employees' => Employee::where('status', 'active')->count(),
            'checked_in_today' => Attendance::where('attendance_date', $today)
                ->where('type', 'check_in')
                ->count(),
            'late_today' => Attendance::where('attendance_date', $today)
                ->where('type', 'check_in')
                ->where('status', 'late')
                ->count(),
            'checked_out_today' => Attendance::where('attendance_date', $today)
                ->where('type', 'check_out')
                ->count(),
        ];

        $recentAttendances = Attendance::with('employee')
            ->where('attendance_date', $today)
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $activeQrCheckIn = QrCode::getActiveToday('check_in');
        $activeQrCheckOut = QrCode::getActiveToday('check_out');

        return view('admin.dashboard', compact(
            'settings',
            'stats',
            'recentAttendances',
            'activeQrCheckIn',
            'activeQrCheckOut'
        ));
    }

    /**
     * Halaman pengaturan absensi
     */
    public function settings()
    {
        $settings = AttendanceSetting::getActive();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Simpan pengaturan absensi
     */
    public function saveSettings(Request $request)
    {
        $validated = $request->validate([
            'check_in_start' => 'required|date_format:H:i',
            'check_in_end' => 'required|date_format:H:i|after:check_in_start',
            'check_out_start' => 'required|date_format:H:i',
            'check_out_end' => 'required|date_format:H:i|after:check_out_start',
            'late_tolerance_minutes' => 'required|integer|min:0|max:120',
            'location_lat' => 'nullable|numeric|between:-90,90',
            'location_lng' => 'nullable|numeric|between:-180,180',
            'location_radius_meters' => 'required|integer|min:10|max:5000',
            'location_name' => 'nullable|string|max:255',
        ], [
            'check_in_start.required' => 'Jam mulai absen masuk wajib diisi.',
            'check_in_end.after' => 'Jam akhir absen masuk harus setelah jam mulai.',
            'check_out_end.after' => 'Jam akhir absen pulang harus setelah jam mulai.',
        ]);

        $settings = AttendanceSetting::getActive();
        $settings->update($validated);

        return redirect()->route('admin.settings')
            ->with('success', 'Pengaturan absensi berhasil disimpan!');
    }

    /**
     * Generate QR Code baru
     */
    public function generateQr(Request $request)
    {
        $request->validate([
            'type' => 'required|in:check_in,check_out',
        ]);

        $type = $request->type;
        $settings = AttendanceSetting::getActive();

        // Tentukan expiry berdasarkan tipe
        if ($type === 'check_in') {
            $expiresAt = now()->setTimeFromTimeString($settings->check_in_end);
        } else {
            $expiresAt = now()->setTimeFromTimeString($settings->check_out_end);
        }

        // Jika sudah lewat waktu hari ini, set ke besok
        if ($expiresAt->isPast()) {
            $expiresAt->addDay();
        }

        // Nonaktifkan QR lama untuk tipe yang sama hari ini
        QrCode::deactivateTodayByType($type);

        // Generate token baru
        $token = QrCode::generateToken();

        // Build scan URL
        $scanUrl = route('user.scan', ['token' => $token]);

        // Generate QR Code image menggunakan Google Charts API (alternatif: library qrcode)
        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($scanUrl);

        // Simpan ke database (base64 image akan di-fetch client-side untuk display)
        $qrCode = QrCode::create([
            'token' => $token,
            'type' => $type,
            'valid_date' => today()->toDateString(),
            'expires_at' => $expiresAt,
            'is_active' => true,
            'qr_image_base64' => $qrImageUrl, // store URL, bisa diganti base64 dengan fetch
        ]);

        $typeLabel = $type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang';

        return redirect()->route('admin.qr.show', $qrCode->id)
            ->with('success', "QR Code {$typeLabel} berhasil digenerate!");
    }

    /**
     * Tampilkan QR Code
     */
    public function showQr(QrCode $qrCode)
    {
        $settings = AttendanceSetting::getActive();
        $scanUrl = route('user.scan', ['token' => $qrCode->token]);
        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($scanUrl);

        return view('admin.qr-show', compact('qrCode', 'settings', 'qrImageUrl', 'scanUrl'));
    }

    /**
     * Halaman daftar karyawan
     */
    public function employees()
    {
        $employees = Employee::withCount([
            'attendances as today_checkin' => function ($q) {
                $q->where('attendance_date', today()->toDateString())->where('type', 'check_in');
            }
        ])->orderBy('name')->paginate(15);

        return view('admin.employees', compact('employees'));
    }

    /**
     * Simpan karyawan baru
     */
    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'employee_id' => 'required|string|max:50|unique:employees,employee_id',
            'department' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:20',
        ]);

        Employee::create($validated);

        return redirect()->route('admin.employees')
            ->with('success', 'Karyawan berhasil ditambahkan!');
    }

    /**
     * Hapus karyawan
     */
    public function destroyEmployee(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('admin.employees')
            ->with('success', 'Karyawan berhasil dihapus.');
    }

    /**
     * Laporan absensi
     */
    public function reports(Request $request)
    {
        $date = $request->get('date', today()->toDateString());
        $employeeId = $request->get('employee_id');

        $query = Attendance::with('employee')
            ->where('attendance_date', $date)
            ->orderBy('time_recorded');

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $attendances = $query->paginate(20);
        $employees = Employee::orderBy('name')->get();

        return view('admin.reports', compact('attendances', 'employees', 'date', 'employeeId'));
    }
}
