@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
    <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white shadow-xl border border-slate-100 overflow-hidden sm:rounded-2xl relative">
        <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-indigo-500 to-violet-600"></div>
        
        <div class="mb-8 text-center">
            <h2 class="text-3xl font-bold text-slate-800 tracking-tight">Student Portal</h2>
            <p class="text-slate-500 mt-2 text-sm">Please sign in with your NIS to access your SPP profile</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <!-- NIS -->
            <div>
                <label for="nis" class="block font-medium text-sm text-slate-700">Nomor Induk Siswa (NIS)</label>
                <input id="nis" class="block mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50 transition-all duration-200" type="text" name="nis" value="{{ old('nis') }}" required autofocus placeholder="e.g. 12345678">
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="block font-medium text-sm text-slate-700">Password</label>
                <input id="password" class="block mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 px-4 py-3 bg-slate-50 transition-all duration-200" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
            </div>

            <!-- Remember Me -->
            <div class="block mt-4 flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                    <span class="ml-2 text-sm text-slate-600">Remember me</span>
                </label>
            </div>

            <div class="flex items-center justify-end mt-6">
                <button type="submit" class="w-full inline-flex justify-center items-center px-4 py-3 bg-gradient-to-r from-indigo-600 to-violet-600 border border-transparent rounded-xl font-bold text-sm text-white hover:from-indigo-700 hover:to-violet-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-md hover:shadow-lg">
                    Log in as Student
                </button>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-slate-100 text-center">
            <p class="text-sm text-slate-500">
                Are you an Administrator or Petugas?
            </p>
            <a href="{{ route('login.admin') }}" class="mt-2 inline-block font-semibold text-indigo-600 hover:text-indigo-500 transition-colors">
                Login as Admin / Petugas &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
