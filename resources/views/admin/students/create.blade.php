@extends('layouts.app')
@section('header_title', 'Register New Student')

@section('content')
<div class="max-w-4xl mx-auto animate-[fadeIn_0.5s_ease-out]">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">Student Profile & Account</h3>
            <p class="text-sm text-slate-500 mt-1">Complete the information below to register a new student.</p>
        </div>
        
        <form action="{{ route('admin.students.store') }}" method="POST" class="p-8 space-y-8">
            @csrf
            
            <!-- School Details -->
            <div>
                <h4 class="text-sm font-bold text-indigo-600 uppercase tracking-wider mb-4">School Identification</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="nisn" class="block text-sm font-medium text-slate-700">NISN (10 digits) <span class="text-red-500">*</span></label>
                        <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}" required maxlength="10" class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('nisn') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="nis" class="block text-sm font-medium text-slate-700">NIS (8 digits) <span class="text-red-500">*</span></label>
                        <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required maxlength="8" class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('nis') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="class_id" class="block text-sm font-medium text-slate-700">Class <span class="text-red-500">*</span></label>
                        <select name="class_id" id="class_id" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50 appearance-none">
                            <option value="">Select a class...</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="spp_id" class="block text-sm font-medium text-slate-700">SPP Profile <span class="text-red-500">*</span></label>
                        <select name="spp_id" id="spp_id" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50 appearance-none">
                            <option value="">Select SPP profile...</option>
                            @foreach($spps as $spp)
                                <option value="{{ $spp->id }}" {{ old('spp_id') == $spp->id ? 'selected' : '' }}>{{ $spp->year }} - Rp {{ number_format($spp->nominal, 0, ',', '.') }}</option>
                            @endforeach
                        </select>
                        @error('spp_id') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Personal Details -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-sm font-bold text-indigo-600 uppercase tracking-wider mb-4">Personal Information</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label for="name" class="block text-sm font-medium text-slate-700">Full Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('name') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="md:col-span-2">
                        <label for="address" class="block text-sm font-medium text-slate-700">Address <span class="text-red-500">*</span></label>
                        <textarea name="address" id="address" rows="3" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">{{ old('address') }}</textarea>
                        @error('address') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-700">Phone Number <span class="text-red-500">*</span></label>
                        <input type="text" name="phone_number" id="phone_number" value="{{ old('phone_number') }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('phone_number') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Account Details -->
            <div class="pt-6 border-t border-slate-100">
                <h4 class="text-sm font-bold text-indigo-600 uppercase tracking-wider mb-4">Login Credentials</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('email') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-red-500">*</span></label>
                        <input type="password" name="password" id="password" required class="mt-2 block w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50/50">
                        @error('password') <p class="mt-1 text-sm text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="pt-6 flex items-center justify-end gap-3 border-t border-slate-100 mt-8">
                <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 text-sm font-medium text-slate-600 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 transition-colors">Cancel</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition-colors shadow-sm">Register Student</button>
            </div>
        </form>
    </div>
</div>
@endsection
