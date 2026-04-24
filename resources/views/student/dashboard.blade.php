@extends('layouts.app')
@section('header_title', 'Student Dashboard')

@section('content')
<div class="space-y-6 animate-[fadeIn_0.5s_ease-out]">

    @php
        $student = Auth::user()->student;
    @endphp

    @if($student)
        {{-- Profile Banner --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-6 relative overflow-hidden">
            <div class="absolute right-0 top-0 w-64 h-64 bg-indigo-50/50 rounded-full -mr-32 -mt-32 pointer-events-none"></div>
            <div class="flex items-center gap-5 relative z-10">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-violet-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                    {{ substr($student->name, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">{{ $student->name }}</h2>
                    <div class="text-slate-500 mt-1 flex gap-3 text-sm font-medium">
                        <span class="bg-slate-100 px-3 py-1 rounded-full text-slate-600">NISN: {{ $student->nisn }}</span>
                        <span class="bg-indigo-50 px-3 py-1 rounded-full text-indigo-700">Class: {{ $student->schoolClass->name ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <div class="relative z-10 bg-indigo-600 rounded-2xl p-5 text-center text-white shadow-lg w-full md:w-auto">
                <div class="text-indigo-200 text-xs font-semibold uppercase tracking-wider mb-1">Your Monthly SPP</div>
                <div class="text-2xl font-bold">Rp {{ number_format($student->spp->nominal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Pay SPP Form --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <h3 class="text-lg font-bold text-slate-800">Pay SPP</h3>
            </div>
            <div class="p-8">
                <form action="{{ route('student.payments.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-2">Month <span class="text-red-500">*</span></label>
                            <select name="month_paid" id="month_paid" required
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition">
                                @php
                                    $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
                                    $currentMonth = date('F');
                                @endphp
                                @foreach($months as $m)
                                    <option value="{{ $m }}" {{ $m === $currentMonth ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-600 mb-2">Year <span class="text-red-500">*</span></label>
                            <select name="year_paid" id="year_paid" required
                                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition">
                                @foreach(range(date('Y') - 1, date('Y') + 1) as $y)
                                    <option value="{{ $y }}" {{ $y == date('Y') ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <div class="bg-indigo-50 border border-indigo-100 rounded-xl px-4 py-3 text-indigo-700 font-semibold text-sm mb-3">
                                Amount: <span class="text-base font-bold">Rp {{ number_format($student->spp->nominal ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-bold py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Submit Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Payment History --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Payment History
                </h3>
            </div>

            <div class="p-0">
                @if($student->payments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="text-xs text-slate-400 uppercase bg-slate-50/80 border-b border-slate-100 font-semibold tracking-wider">
                                <tr>
                                    <th scope="col" class="px-8 py-4">Payment Date</th>
                                    <th scope="col" class="px-8 py-4">For Period</th>
                                    <th scope="col" class="px-8 py-4">Amount Paid</th>
                                    <th scope="col" class="px-8 py-4">Processed By</th>
                                    <th scope="col" class="px-8 py-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-50">
                                @foreach($student->payments()->orderBy('payment_date', 'desc')->get() as $payment)
                                    <tr class="bg-white hover:bg-slate-50/50 transition-colors">
                                        <td class="px-8 py-4 font-medium text-slate-700">
                                            {{ \Carbon\Carbon::parse($payment->payment_date)->format('d M Y') }}
                                        </td>
                                        <td class="px-8 py-4 font-semibold text-slate-800">
                                            {{ $payment->month_paid }} {{ $payment->year_paid }}
                                        </td>
                                        <td class="px-8 py-4 text-emerald-600 font-bold">
                                            Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}
                                        </td>
                                        <td class="px-8 py-4 text-slate-500">
                                            {{ $payment->staff->name ?? 'System' }}
                                        </td>
                                        <td class="px-8 py-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                Success
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-16 px-6">
                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="h-10 w-10 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-700">No payment records yet</h3>
                        <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">Use the form above to submit your SPP payment.</p>
                    </div>
                @endif
            </div>
        </div>

    @else
        {{-- Missing Profile State --}}
        <div class="bg-white rounded-3xl p-10 text-center shadow-sm border border-red-100">
            <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="h-10 w-10 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-800">Profile Not Linked</h2>
            <p class="text-slate-500 mt-2 max-w-md mx-auto">Your account hasn't been connected to a student profile yet. Please contact the school administration.</p>
        </div>
    @endif
</div>
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
