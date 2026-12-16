@extends('layouts.app')
@section('title', 'Pricing')
@section('head')
    <script>document.documentElement.classList.add('js')</script>
    @vite(['resources/css/landing.css'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">
@endsection
@section('content')
    <div class="landing antialiased">
        @include('landing.partials.navbar')
        <div class="pt-20"></div>
        @include('landing.partials.pricing')
        @include('landing.partials.retainer')
        @include('landing.partials.contact')
        @include('landing.partials.footer')
    </div>
@endsection
@section('scripts')
    @include('partials.contact-recaptcha-script')
    @vite(['resources/js/landing.js', 'resources/js/forms.js'])
@endsection
