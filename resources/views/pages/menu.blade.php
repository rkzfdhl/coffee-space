@extends('layouts.app')

@section('content')
@include('components.navbar')

<main class="mx-auto max-w-7xl px-6 py-12">
    <div>
        <h1 class="text-3xl text-center font-bold">
            Menu Coffee Space
        </h1>
        <p class="text-center mt-2 text-gray-600">
            Temukan kopi favoritmu di sini.
        </p>
        <div>
            <a href="{{ url('/') }}">< Back</a>
        </div>
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 pt-2 lg:grid-cols-3">
            @forelse ($menus as $menu)
            <article class="overflow-hidden rounded-2xl border-2 border-[#E2C7AE] bg-[#F5F5F5]">
                @if ($menu->image)
                <img
                    src="{{ asset($menu->image) }}"
                    alt="{{ $menu->name }}"
                    class="h-56 w-full object-cover">
                @endif

                <div class="p-5">
                    <p class="text-sm text-gray-500">
                        {{ $menu->category }}
                    </p>

                    <h2 class="mt-2 text-xl font-bold">
                        {{ $menu->name }}
                    </h2>

                    <p class="mt-2 text-gray-600">
                        {{ $menu->description }}
                    </p>

                    <p class="mt-4 font-bold text-[#D4621A]">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </p>
                </div>
            </article>
            @empty
            <p class="col-span-full text-gray-500">
                Belum ada menu yang tersedia.
            </p>
            @endforelse
        </div>
    </div>
</main>

@include('components.footer')


@endsection