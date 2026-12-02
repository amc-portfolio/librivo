
@extends('layouts.app')

@section('content')
    <main class="min-h-screen bg-[#111827] px-4 py-10 text-slate-100 sm:py-14">
        <div class="mx-auto max-w-6xl">

            {{-- Header --}}
            <header class="mb-12 flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-lg bg-[#d6b779] text-[#172033]">
                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            class="size-5">
                            <path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                            <path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                            <path d="M8 7h7M8 10h7"/>
                        </svg>
                    </div>

                    <div>
                        <h1 class="text-xl font-semibold tracking-tight text-white">
                            {{ config('branding.name') }}
                        </h1>
                        <p class="text-xs tracking-wide text-slate-400">
                            {{ config('branding.tagline') }}
                        </p>
                    </div>
                </a>

                <a href="{{ url('/home') }}"
                    class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-4 py-2 text-sm text-slate-300 transition hover:border-slate-500 hover:text-white">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7"
                        class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19 12H5m7 7-7-7 7-7"/>
                    </svg>
                    Back to search
                </a>
            </header>

            {{-- Wishlist content --}}
            <livewire:wishlist-page />

            {{-- Footer --}}
            <x-footer page="Your saved collection" />

        </div>
    </main>
@endsection
