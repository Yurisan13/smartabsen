<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body x-data :class="{ 'dark': $store.ui.darkMode }" class="font-sans text-gray-900 antialiased dark:bg-navy-950">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-navy-950">
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg dark:bg-navy-900">
                {{ $slot }}
            </div>
        </div>

        <div x-data class="fixed bottom-6 right-6 z-[200] flex w-full max-w-sm flex-col-reverse gap-3 px-4 pointer-events-none">
            <template x-for="toast in $store.ui.toasts" :key="toast.id">
                <div
                    x-show="true"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-x-full scale-95"
                    x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                    x-transition:leave-end="opacity-0 translate-x-full scale-95"
                    class="pointer-events-auto flex items-start gap-3 rounded-2xl border p-4 text-sm font-medium shadow-card-hover"
                    :class="{
                        'bg-emerald-50 border-emerald-200 text-emerald-800': toast.type === 'success',
                        'bg-red-50 border-red-200 text-red-800': toast.type === 'error',
                        'bg-amber-50 border-amber-200 text-amber-800': toast.type === 'warning',
                        'bg-blue-50 border-blue-200 text-blue-800': toast.type === 'info',
                    }"
                >
                    <span class="mt-0.5 shrink-0" x-text="toast.type === 'success' ? '✓' : toast.type === 'error' ? '✕' : toast.type === 'warning' ? '!' : 'i'"></span>
                    <span class="flex-1" x-text="toast.message"></span>
                    <button type="button" @click="$store.ui.dismiss(toast.id)" class="shrink-0 opacity-50 transition-opacity hover:opacity-100" aria-label="Tutup notifikasi">
                        ✕
                    </button>
                </div>
            </template>
        </div>

        <div wire:offline class="fixed inset-x-0 top-0 z-[190] flex items-center justify-center gap-2 bg-amber-500 py-2 text-sm font-medium text-white">
            Koneksi terputus. Beberapa fitur mungkin tidak tersedia.
        </div>

        @livewireScripts
    </body>
</html>
