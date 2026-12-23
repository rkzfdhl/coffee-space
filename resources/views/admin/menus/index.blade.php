@extends('layouts.app')

<title>Coffe Space | Admin Menu</title>
@section('content')
<div class="mx-auto max-w-7xl px-6 py-10">

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold">Kelola Menu</h1>
            <p class="mt-2 text-gray-500">
                Admin Coffee Space
            </p>
        </div>

        <a href="{{ route('admin.menus.create') }}"
            class="rounded-lg bg-[#D4621A] px-5 py-3 text-white">
            + Tambah Menu
        </a>
    </div>

    @if (session('success'))
    <div class="mb-5 rounded-lg bg-green-100 p-4 text-green-800">
        {{ session('success') }}
    </div>
    @endif

    <div class="overflow-x-auto rounded-xl border">
        <table class="w-full text-left">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Kategori</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($menus as $menu)
                <tr class="border-t">
                    <td class="p-4">{{ $menu->name }}</td>
                    <td class="p-4">{{ $menu->category }}</td>
                    <td class="p-4">
                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                    </td>
                    <td class="p-4">
                        {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                    </td>
                    <td class="p-4">
                        <div class="flex gap-3">
                            <a href="{{ route('admin.menus.edit', $menu) }}"
                                class="text-blue-600">
                                Edit
                            </a>

                            <form action="{{ route('admin.menus.destroy', $menu) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-red-600">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        Belum ada data menu.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection