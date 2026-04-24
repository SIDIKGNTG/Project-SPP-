@extends('layouts.app')
@section('header_title', 'Edit SPP Record')

@section('content')
<div class="max-w-3xl mx-auto animate-[fadeIn_0.5s_ease-out]">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">Edit SPP Information</h3>
            <p class="text-sm text-slate-500 mt-1">Update the SPP record for year {{ $spp->year }}.</p>
        </div>
        
        <form action="{{ route('admin.spps.update', $spp->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="year" class="block text-sm font-medium text-slate-700">Year <span class="text-red-500">*</span></label>
                    <input type="number" name="year" id="year" value="{{ old('year', $spp->year) }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50" min="2000" max="2100">
                    @error('year') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nominal" class="block text-sm font-medium text-slate-700">Nominal Amount (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="nominal" id="nominal" value="{{ old('nominal', $spp->nominal) }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50" min="0">
                    @error('nominal') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100 mt-6">
                <a href="{{ route('admin.spps.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-colors shadow-sm">Update SPP Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
