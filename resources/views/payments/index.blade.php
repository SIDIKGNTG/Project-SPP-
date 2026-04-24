@extends('layouts.app')
@section('header_title', 'Payment History')

@section('content')
<div class="space-y-6 animate-[fadeIn_0.5s_ease-out]">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-slate-800">All Transactions</h2>
        @if(auth()->user()->isAdmin() || auth()->user()->isStaff())
            <a href="{{ auth()->user()->isAdmin() ? route('admin.payments.create') : route('staff.payments.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition shadow-sm font-medium text-sm flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                Record Payment
            </a>
        @endif
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-400 uppercase bg-slate-50/80 border-b border-slate-100 font-semibold tracking-wider">
                    <tr>
                        <th scope="col" class="px-6 py-4">Receipt / ID</th>
                        <th scope="col" class="px-6 py-4">Date</th>
                        <th scope="col" class="px-6 py-4">Student</th>
                        <th scope="col" class="px-6 py-4">Period</th>
                        <th scope="col" class="px-6 py-4">Amount</th>
                        <th scope="col" class="px-6 py-4">Processed By</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($payments as $payment)
                        <tr class="bg-white hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-mono text-slate-500">#TRX-{{ str_pad($payment->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-6 py-4 font-medium text-slate-700">{{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $payment->student->name ?? 'N/A' }}</div>
                                <div class="text-xs text-slate-400">NISN: {{ $payment->nisn }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium">{{ $payment->month_paid }} {{ $payment->year_paid }}</td>
                            <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $payment->staff->name ?? 'Admin System' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                No payment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $payments->links() }}
        </div>
    </div>
</div>
@endsection
