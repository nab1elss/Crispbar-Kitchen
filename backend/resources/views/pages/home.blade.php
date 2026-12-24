@extends('layouts.app')

@section('title', 'CRISPBAR — Artisan Crispy Chicken & Spice House')

@section('content')
    @include('sections.hero')
    @include('sections.kitchen')
    @include('sections.menu')
    @include('sections.combos')
    @include('sections.contact')
@endsection

@push('scripts')
    <script>
        window.__CRISPBAR_DATA__ = {
            assetBase: @json(rtrim(asset(''), '/')),
            orderUrl: @json(route('orders.store')),
            adminUrl: @json(route('admin.dashboard')),
            menuItems: @json($menuItems),
        };
    </script>
@endpush
