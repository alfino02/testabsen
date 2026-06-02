<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSetting;
use App\Models\Employee;
use App\Models\QrCode;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    /**
     * Halaman scan QR untuk karyawan
     */
    public function scanPage(string $token)
    {
        $qrCode = QrCode::where('token', $token)->first();

        if (!$qrCode) {
            return view('user.scan-error', [
                'message' => 'QR Code tidak valid atau tidak ditemukan.',
                'icon' => 'invalid',
            ]);
        }

        if (!$qrCode->isValid()) {
            $reason = !$qrCode->is_active
                ? 'QR Code ini sudah tidak aktif.'
                : ($qrCode->expires_at->isPast()
                    ? 'QR Code ini sudah kadaluarsa pada ' . $qrCode->expires_at->format('H:i d/m/Y') . '.'
                    : 'QR Code ini tidak berlaku untuk hari ini.');

            return view('user.scan-error', [
                'message' => $reason,
                'icon' => 'expired',
            ]);
        }

        $settings = AttendanceSetting::getActive();
        $typeLabel = $qrCode->type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang';

        return view('user.scan', compact('qrCode', 'settings', 'typeLabel', 'token'));
    }

    /**
     * Proses absensi dari karyawan
     */
    public function processAttendance(Request $request)
    {
        try {
            $request->validate([
                'token' => 'required|string',
                'employee_id_input' => 'required|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
            ]);

            $qrCode = QrCode::where('token', $request->token)->first();

            if (!$qrCode || !$qrCode->isValid()) {
                return response()->json([
                    'success' => false,
                    'message' => 'QR Code tidak valid atau sudah kadaluarsa.',
                ], 422);
            }

            $employee = Employee::where('employee_id', $request->employee_id_input)
                ->where('status', 'active')
                ->first();

            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID Karyawan tidak ditemukan atau tidak aktif. Periksa kembali ID Anda.',
                ], 404);
            }

            $existingAttendance = Attendance::where('employee_id', $employee->id)
                ->where('attendance_date', today()->toDateString())
                ->where('type', $qrCode->type)
                ->first();

            if ($existingAttendance) {
                $typeLabel = $qrCode->type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang';
                return response()->json([
                    'success' => false,
                    'message' => "Anda sudah melakukan {$typeLabel} hari ini pada pukul {$existingAttendance->time_recorded}.",
                ], 409);
            }

            $settings = AttendanceSetting::getActive();

            $distanceFromOffice = null;
            $isWithinRadius = true;

            if ($settings->location_lat && $settings->location_lng) {
                if (!$request->latitude || !$request->longitude) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Lokasi GPS diperlukan untuk absensi. Mohon aktifkan GPS Anda.',
                    ], 422);
                }

                $distanceFromOffice = (int) AttendanceSetting::calculateDistance(
                    $request->latitude,
                    $request->longitude,
                    $settings->location_lat,
                    $settings->location_lng
                );

                $isWithinRadius = $distanceFromOffice <= $settings->location_radius_meters;

                if (!$isWithinRadius) {
                    return response()->json([
                        'success' => false,
                        'message' => "Anda berada di luar radius absensi. Jarak Anda: {$distanceFromOffice}m, Radius yang diizinkan: {$settings->location_radius_meters}m.",
                        'distance' => $distanceFromOffice,
                        'max_radius' => $settings->location_radius_meters,
                    ], 403);
                }
            }

            $currentTime = now()->format('H:i:s');
            $statusData = ['status' => 'on_time', 'late_minutes' => 0];

            if ($qrCode->type === 'check_in') {
                $statusData = $settings->getCheckInStatus($currentTime);
            }

            $attendance = Attendance::create([
                'employee_id'          => $employee->id,
                'qr_code_id'           => $qrCode->id,
                'attendance_date'      => today()->toDateString(),
                'type'                 => $qrCode->type,
                'time_recorded'        => $currentTime,
                'status'               => $statusData['status'],
                'late_minutes'         => $statusData['late_minutes'],
                'latitude'             => $request->latitude,
                'longitude'            => $request->longitude,
                'distance_from_office' => $distanceFromOffice,
                'is_within_radius'     => $isWithinRadius,
                'device_info'          => $request->userAgent(),
                'ip_address'           => $request->ip(),
            ]);

            $typeLabel   = $qrCode->type === 'check_in' ? 'Absen Masuk' : 'Absen Pulang';
            $statusLabel = $attendance->status_label;
            $message     = "✅ {$typeLabel} berhasil! Pukul " . now()->format('H:i') . " - Status: {$statusLabel}";

            if ($statusData['status'] === 'late') {
                $message .= " (Terlambat {$statusData['late_minutes']} menit)";
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'data'    => [
                    'employee_name' => $employee->name,
                    'type'          => $typeLabel,
                    'time'          => now()->format('H:i'),
                    'status'        => $statusLabel,
                    'late_minutes'  => $statusData['late_minutes'],
                ],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid: ' . implode(' ', $e->validator->errors()->all()),
            ], 422);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Kesalahan database: ' . $e->getMessage(),
            ], 500);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Halaman landing untuk karyawan (scan manual)
     */
    public function userDashboard()
    {
        return view('user.dashboard');
    }
}
