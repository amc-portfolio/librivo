
@extends('layouts.app')

@section('content')
    <main class="min-h-screen bg-[#111827] px-4 py-10 text-slate-100 sm:py-14">
        <div class="mx-auto max-w-6xl">

            <header class="mb-12 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-lg bg-[#d6b779] text-[#172033]">
                        <svg viewBox="0 0 24 24" width="21" height="21"
                            fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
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

                
                <div class="flex items-center gap-3">
                    {{-- Wishlist navigation --}}
                    <a href="{{ route('wishlist') }}"
                        class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-4 py-2 text-sm font-medium text-slate-300 transition hover:border-[#d6b779] hover:text-[#d6b779]">

                        <svg viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.7"
                            class="size-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                        </svg>

                        Wishlist
                    </a>

                    {{-- Logout --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit"
                            class="inline-flex items-center gap-2 rounded-md border border-slate-700 px-4 py-2 text-sm text-slate-300 transition hover:border-slate-500 hover:text-white">
                            Logout
                        </button>
                    </form>
                </div>

            </header>

            <section class="mb-10 max-w-2xl">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.22em] text-[#d6b779]">
                    A library worth exploring
                </p>

                <h2 class="text-4xl font-semibold leading-tight tracking-tight text-white sm:text-5xl">
                    Find your next
                    <span class="font-serif font-normal italic text-[#d6b779]">great read.</span>
                </h2>

                <p class="mt-4 max-w-lg text-base leading-7 text-slate-400">
                    Search millions of books, discover new authors, and keep the titles you love close at hand.
                </p>
            </section>

            <livewire:book-search />

            <x-footer page="Discover books" />
        </div>
    </main>
@endsection
