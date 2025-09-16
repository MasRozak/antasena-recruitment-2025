<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-gray-900 antialiased">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="w-full max-w-md">
                <!-- Logo and Brand -->
                <div class="text-center mb-8">
                    <a href="{{ route('home') }}" class="inline-block" wire:navigate>
                        <div class="flex h-16 w-16 mx-auto mb-4 items-center justify-center rounded-full bg-indigo-600 shadow-lg">
                            <x-app-logo-icon class="size-8 fill-current text-white" />
                        </div>
                        <h1 class="text-2xl font-bold text-white">{{ config('app.name', 'Laravel') }}</h1>
                        <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                </div>
                
                <!-- Main Content Card -->
                <div class="bg-gray-800 rounded-2xl shadow-xl border border-gray-700 p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
        @livewireScripts
        @fluxScripts
    </body>
</html>
