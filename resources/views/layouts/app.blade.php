<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <title>IRONHIVE — в разработке</title>

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ $title ?? config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    
    <body
    class="min-h-screen bg-cover bg-center bg-fixed"
    style="background-image: url('{{ asset('images/background.webp') }}')">
        <x-header />
        
        {{ $slot }}

        <x-footer />

        @livewireScripts

    </body>
</html>
