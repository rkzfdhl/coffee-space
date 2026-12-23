
@extends('layouts.app')
<title>Coffee Space | Admin</title>
@section('content')
<div class="mx-auto max-w-2xl px-6 py-10">
    <h1 class="mb-8 text-3xl font-bold">Tambah Menu</h1>

    <form action="{{ route('admin.menus.store') }}" method="POST"
          class="space-y-5">
        @csrf
        @include('admin.menus.form')
    </form>
</div>
@endsection
