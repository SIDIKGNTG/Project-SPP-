<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $years = range(date('Y') - 2, date('Y') + 2);
        
        return view('reports.index', compact('months', 'years'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|string',
            'year' => 'required|string|size:4',
        ]);

        $month = $validated['month'];
        $year = $validated['year'];

        $reports = DB::table('payments as p')
            ->join('students as s', 'p.nisn', '=', 's.nisn')
            ->join('classes as c', 's.class_id', '=', 'c.id')
            ->join('staff as st', 'p.staff_id', '=', 'st.id')
            ->select('p.id', 's.name as student_name', 'c.name as class_name', 'p.amount_paid', 'p.payment_date', 'st.name as staff_name')
            ->where('p.month_paid', $month)
            ->where('p.year_paid', $year)
            ->get();

        return view('reports.print', compact('reports', 'month', 'year'));
    }
}
