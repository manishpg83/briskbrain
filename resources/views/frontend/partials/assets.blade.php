{{-- Styles and scripts for the redesigned (.bb-home) pages --}}
<script>document.documentElement.classList.add('bb-js', 'bb-page');</script>
<link rel="stylesheet" href="{{ asset('assets/frontend/css/home.css') }}?v={{ @filemtime(public_path('assets/frontend/css/home.css')) }}">
<script src="{{ asset('assets/frontend/js/home.js') }}?v={{ @filemtime(public_path('assets/frontend/js/home.js')) }}" defer></script>
