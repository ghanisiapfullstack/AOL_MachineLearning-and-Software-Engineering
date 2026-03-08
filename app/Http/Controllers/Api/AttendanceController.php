<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|exists:students,nim',
        ]);

        $student = Student::where('nim', $request->nim)->first();

        $attendance = Attendance::create([
            'student_id' => $student->id,
            'check_in_time' => now(),
        ]);

        return response()->json([
            'message' => 'Presensi berhasil!',
            'data' => $attendance,
        ]);
    }
}