<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPP Report - {{ $month }} {{ $year }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { -webkit-print-color-adjust: exact; }
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-900 font-sans p-8">
    <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg print:shadow-none print:p-0">
        <!-- Header -->
        <div class="text-center border-b-2 border-slate-800 pb-6 mb-8">
            <h1 class="text-3xl font-bold uppercase tracking-widest">Monthly SPP Report</h1>
            <p class="text-lg text-slate-600 mt-2">School Tuition Payment System</p>
            <p class="font-medium text-slate-800 mt-4">Period: {{ $month }} {{ $year }}</p>
        </div>

        <!-- Print Actions -->
        <div class="mb-6 flex justify-end no-print">
            <button onclick="window.print()" class="px-4 py-2 bg-slate-800 text-white rounded shadow hover:bg-slate-700 font-medium">
                Print Report
            </button>
        </div>

        <!-- Data Table -->
        <table class="w-full text-left border-collapse border border-slate-300">
            <thead>
                <tr class="bg-slate-100">
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase">TRX ID</th>
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase">Date</th>
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase">Student</th>
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase">Class</th>
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase">Processed By</th>
                    <th class="border border-slate-300 px-4 py-2 text-sm uppercase text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @forelse($reports as $report)
                    @php $total += $report->amount_paid; @endphp
                    <tr>
                        <td class="border border-slate-300 px-4 py-2 font-mono text-sm">#{{ str_pad($report->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="border border-slate-300 px-4 py-2">{{ \Carbon\Carbon::parse($report->payment_date)->format('d M Y') }}</td>
                        <td class="border border-slate-300 px-4 py-2 font-medium">{{ $report->student_name }}</td>
                        <td class="border border-slate-300 px-4 py-2">{{ $report->class_name }}</td>
                        <td class="border border-slate-300 px-4 py-2">{{ $report->staff_name }}</td>
                        <td class="border border-slate-300 px-4 py-2 text-right font-medium">Rp {{ number_format($report->amount_paid, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-slate-300 px-4 py-8 text-center text-slate-500 italic">
                            No payments recorded for this period.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-bold text-lg">
                    <td colspan="5" class="border border-slate-300 px-4 py-3 text-right">TOTAL COLLECTIONS</td>
                    <td class="border border-slate-300 px-4 py-3 text-right text-indigo-700">Rp {{ number_format($total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <!-- Signature Area -->
        <div class="mt-16 flex justify-end">
            <div class="text-center w-64">
                <p class="mb-16">Generated on {{ date('d F Y') }}</p>
                <p class="border-t border-slate-400 pt-2 font-bold">{{ Auth::user()->name }}</p>
                <p class="text-sm text-slate-500">{{ ucfirst(Auth::user()->role) }}</p>
            </div>
        </div>
    </div>
</body>
</html>
