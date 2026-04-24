<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Staff;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'month_paid' => 'required|string',
            'year_paid'  => 'required|string|size:4',
        ]);

        $student = auth()->user()->student;

        if (!$student) {
            return back()->with('error', 'Student profile not found.');
        }

        // Cek apakah bulan+tahun ini sudah pernah dibayar
        $alreadyPaid = Payment::where('nisn', $student->nisn)
            ->where('month_paid', $validated['month_paid'])
            ->where('year_paid', $validated['year_paid'])
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', 'Payment for ' . $validated['month_paid'] . ' ' . $validated['year_paid'] . ' has already been submitted.');
        }

        // Gunakan staff pertama yang ada sebagai processor (pembayaran online)
        $staff = Staff::first();

        if (!$staff) {
            return back()->with('error', 'No staff available to process payment. Please contact the school administration.');
        }

        try {
            Payment::create([
                'staff_id'     => $staff->id,
                'nisn'         => $student->nisn,
                'payment_date' => now()->toDateString(),
                'month_paid'   => $validated['month_paid'],
                'year_paid'    => $validated['year_paid'],
                'spp_id'       => $student->spp_id,
                'amount_paid'  => $student->spp->nominal,
            ]);

            return back()->with('success', 'Payment for ' . $validated['month_paid'] . ' ' . $validated['year_paid'] . ' submitted successfully!');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Payment amount cannot exceed SPP nominal')) {
                return back()->with('error', 'Payment amount cannot exceed SPP nominal.');
            }
            return back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
}
