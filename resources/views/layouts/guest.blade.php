<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <style>
            body { font-family: 'Figtree', sans-serif; background-color: #f4f7f6; }
            .auth-card {
                width: 100%;
                max-width: 450px;
                border-radius: 20px;
                border: none;
                box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important;
            }
        </style>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center p-3">
            
            {{-- Bagian Logo: Sekarang cuma nampilin slot logo yang lo isi di login.blade.php --}}
            <div class="mb-4">
                @isset($logo)
                    {{ $logo }}
                @else
                    {{-- Fallback kalo lo lupa ngisi slot logo --}}
                    <h1 class="fw-black text-dark mb-0">LOGIN</h1>
                @endisset
            </div>

            {{-- Kotak Putih Form --}}
            <div class="card auth-card p-4 p-md-5 bg-white">
                {{ $slot }}
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>