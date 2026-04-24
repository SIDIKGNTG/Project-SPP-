@extends('layouts.app')
@section('header_title', 'Manage SPP Data')

@section('content')
<div class="space-y-6 animate-[fadeIn_0.5s_ease-out]">
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-bold text-slate-800">SPP Records</h2>
        <a href="{{ route('admin.spps.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-sm font-medium text-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Add New SPP Record
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-400 uppercase bg-slate-50/80 border-b border-slate-100 font-semibold tracking-wider">
                    <tr>
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Year</th>
                        <th scope="col" class="px-6 py-4">Nominal (Monthly)</th>
                        <th scope="col" class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($spps as $spp)
                        <tr class="bg-white hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-500">#{{ $spp->id }}</td>
                            <td class="px-6 py-4 font-bold text-slate-800">{{ $spp->year }}</td>
                            <td class="px-6 py-4 text-emerald-600 font-semibold">Rp {{ number_format($spp->nominal, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('admin.spps.edit', $spp->id) }}" class="inline-flex items-center gap-1 font-medium text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg transition-colors text-xs">
                                    Edit
                                </a>
                                <form action="{{ route('admin.spps.destroy', $spp->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this SPP record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 font-medium text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors text-xs">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                No SPP records found. Create one to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">
            {{ $spps->links() }}
        </div>
    </div>
</div>
@endsection
