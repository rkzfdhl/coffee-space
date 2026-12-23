@extends('layouts.app')

@section('content')

    @include('components.navbar')

    <main>
        @include('components.hero')

        @include('components.menu-section')

        @include('components.about')

        @include('components.contact')
    </main>
    
    @include('components.footer')

@endsection