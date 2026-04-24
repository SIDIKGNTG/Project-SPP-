@extends('layouts.app')
@section('header_title', 'Process SPP Payment')

@section('content')
<div class="max-w-4xl mx-auto animate-[fadeIn_0.5s_ease-out]">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-800">New Payment Transaction</h3>
                <p class="text-sm text-slate-500 mt-1">Record SPP payment for a student.</p>
            </div>
            <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            </div>
        </div>
        
        <form action="{{ auth()->user()->isAdmin() ? route('admin.payments.store') : route('staff.payments.store') }}" method="POST" class="p-8 space-y-8">
            @csrf
            
            <!-- Payment Details -->
            <div>
                <h4 class="text-sm font-bold text-emerald-600 uppercase tracking-wider mb-4">Transaction Details</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="nisn" class="block text-sm font-medium text-slate-700">Select Student <span class="text-red-500">*</span></label>
                        <select name="nisn" id="nisn" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 bg-slate-50/50">
                            <option value="">-- Choose a Student --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->nisn }}" {{ old('nisn') == $student->nisn ? 'selected' : '' }}>
                                    {{ $student->nisn }} - {{ $student->name }} (Class: {{ $student->schoolClass->name ?? 'N/A' }}) - SPP: Rp{{ number_format($student->spp->nominal ?? 0, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('nisn') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label for="payment_date" class="block text-sm font-medium text-slate-700">Payment Date <span class="text-red-500">*</span></label>
                        <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 bg-slate-50/50">
                        @error('payment_date') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="amount_paid" class="block text-sm font-medium text-slate-700">Amount Paid (Rp) <span class="text-red-500">*</span></label>
                        <input type="number" name="amount_paid" id="amount_paid" value="{{ old('amount_paid') }}" required min="1" class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 bg-slate-50/50" placeholder="e.g. 500000">
                        <p class="text-xs text-slate-400 mt-1">Cannot exceed the student's monthly SPP nominal.</p>
                        @error('amount_paid') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Coverage Period -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-sm font-bold text-emerald-600 uppercase tracking-wider mb-4">Payment Coverage Period</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="month_paid" class="block text-sm font-medium text-slate-700">For Month <span class="text-red-500">*</span></label>
                        <select name="month_paid" id="month_paid" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 bg-slate-50/50">
                            @foreach($months as $month)
                                <option value="{{ $month }}" {{ old('month_paid', date('F')) == $month ? 'selected' : '' }}>{{ $month }}</option>
                            @endforeach
                        </select>
                        @error('month_paid') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="year_paid" class="block text-sm font-medium text-slate-700">For Year <span class="text-red-500">*</span></label>
                        <select name="year_paid" id="year_paid" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-emerald-500 focus:ring-emerald-500 px-4 py-3 bg-slate-50/50">
                            @foreach($years as $year)
                                <option value="{{ $year }}" {{ old('year_paid', date('Y')) == $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                        @error('year_paid') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end gap-3 border-t border-slate-100 mt-8">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.payments.index') : route('staff.payments.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="px-6 py-2.5 text-sm font-bold text-white bg-emerald-600 rounded-xl hover:bg-emerald-700 transition-colors shadow-sm">Process Payment</button>
            </div>
        </form>
    </div>
</div>
@endsection
