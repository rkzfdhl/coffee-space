
@extends('layouts.app')
<title>Coffee Shop | Admin</title>
@section('content')
<div class="mx-auto max-w-2xl px-6 py-10">
    <h1 class="mb-8 text-3xl font-bold">Edit Menu</h1>

    <form action="{{ route('admin.menus.update', $menu) }}" method="POST"
          class="space-y-5">
        @csrf
        @method('PUT')

        @include('admin.menus.form', ['menu' => $menu])
    </form>
</div>
@endsection
