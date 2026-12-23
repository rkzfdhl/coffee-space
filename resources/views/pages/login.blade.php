@extends('layouts.app')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-[#EBEDE3] px-4 py-10">

    <div class="w-full max-w-md rounded-2xl border border-[#E2C7AE] bg-white p-8 shadow-lg sm:p-10">

        {{-- Header --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold tracking-tight text-[#3D3028]">
                Coffee <span class="text-[#D4621A]">Space</span>
            </h1>

            <p class="mt-3 text-sm text-gray-500">
                Selamat datang kembali. Silakan login ke akunmu.
            </p>
        </div>

        {{-- Form Login --}}
        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            @if ($errors->any())
            <p class="mb-4 text-sm text-red-600">
                {{ $errors->first() }}
            </p>
            @endif

            {{-- Email --}}
            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-[#3D3028]">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="nama@email.com"
                    autocomplete="email"
                    required
                    class="w-full rounded-xl border border-[#E2C7AE] bg-[#FAF9F6] px-4 py-3 text-sm text-[#3D3028] outline-none transition placeholder:text-gray-400 focus:border-[#D4621A] focus:ring-2 focus:ring-[#D4621A]/20">
            </div>

            {{-- Password --}}
            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label for="password" class="text-sm font-semibold text-[#3D3028]">
                        Password
                    </label>

                    <a href="#" class="text-xs font-medium text-[#D4621A] transition hover:text-[#A94710]">
                        Lupa password?
                    </a>
                </div>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                    class="w-full rounded-xl border border-[#E2C7AE] bg-[#FAF9F6] px-4 py-3 text-sm text-[#3D3028] outline-none transition placeholder:text-gray-400 focus:border-[#D4621A] focus:ring-2 focus:ring-[#D4621A]/20">
            </div>

            {{-- Submit --}}
            <button
                type="submit"
                class="w-full rounded-xl bg-[#D4621A] px-4 py-3 text-sm font-semibold text-white shadow-sm transition duration-200 hover:bg-[#B95014] hover:shadow-md focus:outline-none focus:ring-4 focus:ring-[#D4621A]/30">
                Login
            </button>
        </form>

        {{-- Register --}}
        <p class="mt-7 text-center text-sm text-gray-500">
            Belum punya akun?
            <a href="#" class="font-semibold text-[#D4621A] transition hover:text-[#A94710]">
                Daftar sekarang
            </a>
        </p>

        {{-- Footer --}}
        <div class="mt-8 border-t border-[#F0E5DA] pt-5 text-center">
            <p class="text-xs text-gray-400">
                &copy; {{ date('Y') }} Coffee Space. All rights reserved.
            </p>
        </div>

    </div>
</div>
@endsection