@extends('layouts.public')

@section('content')
    @include('public.partials.navbar')
    @include('public.partials.hero')
    @include('public.partials.livestock')
    @include('public.partials.payment')
    @include('public.partials.calculator')
    @include('public.partials.image-slider')
    @include('public.partials.advantages')
    @include('public.partials.footer')
@endsection

@push('scripts')
    @php $waNumber = preg_replace('/\D+/', '', (string) setting('whatsapp_number', '')); @endphp
    <script>
        // Konfigurasi dari pengaturan situs (admin)
        window.KB_CONFIG = {
            waNumber: @json($waNumber),
        };
    </script>
    @include('public.partials.scripts')
@endpush
