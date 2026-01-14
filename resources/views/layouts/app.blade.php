<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Medication Prescribing System') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                background-color: #f8f9fa;
                font-family: 'Figtree', sans-serif;
            }
            .navbar-brand {
                font-weight: 700;
                font-size: 1.5rem;
            }
            main {
                min-height: calc(100vh - 120px);
                padding: 2rem 0;
            }
            .page-header {
                background: white;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                padding: 2rem 0;
                margin-bottom: 2rem;
            }
            .page-header h1 {
                color: #333;
                margin: 0;
                font-weight: 700;
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <div class="page-header border-b">
                    <div class="container-lg">
                        {{ $header }}
                    </div>
                </div>
            @endisset

            <!-- Page Content -->
            <main class="container-lg">
                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-top mt-5 py-4 text-center text-muted">
                <div class="container-lg">
                    <p class="mb-0">&copy; 2026 Medication Prescribing System. All rights reserved.</p>
                </div>
            </footer>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
