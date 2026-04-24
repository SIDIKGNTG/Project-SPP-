@extends('layouts.app')
@section('header_title', 'Staff Dashboard')

@section('content')
<div class="space-y-8 animate-[fadeIn_0.5s_ease-out]">
    
    <!-- Welcome Banner -->
    <div class="relative bg-gradient-to-r from-indigo-600 to-violet-600 rounded-2xl p-8 shadow-lg overflow-hidden">
        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white opacity-10 rounded-full blur-2xl"></div>
        <div class="relative z-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Hello, {{ explode(' ', Auth::user()->name)[0] }}!</h2>
                <p class="text-indigo-200 mt-2 max-w-xl">Ready to process today's tuition payments?</p>
            </div>
            <a href="{{ route('staff.payments.create') }}" class="px-6 py-3 bg-white text-indigo-700 hover:bg-indigo-50 rounded-xl transition shadow-sm font-semibold whitespace-nowrap">
                + Process New Payment
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <h3 class="text-lg font-bold text-slate-800 mt-8 mb-4">Your Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="{{ route('staff.payments.create') }}" class="group relative overflow-hidden bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-indigo-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            <div class="relative z-10 flex items-start gap-4">
                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">Process SPP Payment</h3>
                    <p class="text-slate-500 mt-1">Record a new student payment into the system safely and securely.</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('staff.payments.index') }}" class="group relative overflow-hidden bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md hover:border-violet-200 transition-all">
            <div class="absolute -right-6 -top-6 w-32 h-32 bg-violet-50 rounded-full group-hover:scale-150 transition-transform duration-500 ease-out z-0"></div>
            <div class="relative z-10 flex items-start gap-4">
                <div class="w-14 h-14 bg-violet-100 text-violet-600 rounded-2xl flex items-center justify-center shrink-0">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-slate-800">View Payment History</h3>
                    <p class="text-slate-500 mt-1">Check past transactions and verify recent payment records.</p>
                </div>
            </div>
        </a>
    </div>
</div>
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
@endsection
