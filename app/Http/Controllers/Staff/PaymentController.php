<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Student;
use App\Models\Spp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['student', 'staff', 'spp'])->orderBy('payment_date', 'desc')->paginate(10);
        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $students = Student::all();
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $years = range(date('Y') - 2, date('Y') + 2);
        
        return view('payments.create', compact('students', 'months', 'years'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|exists:students,nisn',
            'payment_date' => 'required|date',
            'month_paid' => 'required|string',
            'year_paid' => 'required|string|size:4',
            'amount_paid' => 'required|integer|min:1',
        ]);

        $student = Student::findOrFail($validated['nisn']);
        $staff_id = auth()->user()->staff->id ?? null;

        // If admin is creating it and doesn't have a staff profile, we might need a fallback or block.
        // Assuming Admin creates staff profile for themselves if they want to process payments.
        if (!$staff_id) {
            return back()->with('error', 'You must have a staff profile to process payments.');
        }

        try {
            DB::beginTransaction();

            Payment::create([
                'staff_id' => $staff_id,
                'nisn' => $student->nisn,
                'payment_date' => $validated['payment_date'],
                'month_paid' => $validated['month_paid'],
                'year_paid' => $validated['year_paid'],
                'spp_id' => $student->spp_id,
                'amount_paid' => $validated['amount_paid'],
            ]);

            DB::commit();
            return redirect()->route(auth()->user()->isAdmin() ? 'admin.payments.index' : 'staff.payments.index')
                             ->with('success', 'Payment processed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            // Checking if the error came from our SQL Trigger
            if (strpos($e->getMessage(), 'Payment amount cannot exceed SPP nominal') !== false) {
                return back()->with('error', 'Payment amount cannot exceed SPP nominal.')->withInput();
            }
            return back()->with('error', 'An error occurred while processing payment: ' . $e->getMessage())->withInput();
        }
    }
}
