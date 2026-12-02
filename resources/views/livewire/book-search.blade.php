
<div class="w-full">

    {{-- Search panel --}}
    <div class="rounded-xl border border-slate-200/80 bg-[#f8f7f3] p-5 shadow-2xl shadow-black/10 sm:p-8">

        <form wire:submit="search" class="w-full">
            <label for="searchQuery"
                class="mb-3 block text-sm font-medium text-slate-700">
                Search the collection
            </label>

            <div class="flex flex-col gap-2 rounded-lg border border-slate-300 bg-white p-2 shadow-sm transition focus-within:border-slate-500 focus-within:ring-2 focus-within:ring-slate-200 sm:flex-row">
                <div class="flex min-w-0 flex-1 items-center gap-3 px-3">
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7"
                        class="size-5 shrink-0 text-slate-400"
                        aria-hidden="true">
                        <circle cx="10.8" cy="10.8" r="6.8"/>
                        <path stroke-linecap="round" d="m16 16 4.5 4.5"/>
                    </svg>

                    <input
                        id="searchQuery"
                        type="text"
                        wire:model="searchQuery"
                        placeholder="Title, author, or ISBN..."
                        required
                        class="w-full border-0 bg-transparent py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-0"
                    >
                </div>

                <button type="submit"
                    wire:loading.attr="disabled"
                    wire:target="search"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-md bg-[#172033] px-7 py-3 text-sm font-medium text-white transition hover:bg-[#26344d] disabled:cursor-not-allowed disabled:opacity-50">
                    <span>Search books</span>
                    <svg viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        class="size-4" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M5 12h14m-6-6 6 6-6 6"/>
                    </svg>
                </button>
            </div>
            @error('searchQuery')
                <p class="mt-2 text-sm text-red-400">
                    {{ $message }}
                </p>
            @enderror
            <p class="mt-3 text-xs text-slate-500">
                Explore by book title, author's name, or ISBN.
            </p>
        </form>

        @if (session()->has('error'))
            <div class="mt-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"
                role="alert">
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Loading indicator --}}
    <div wire:loading wire:target="search,nextPage,previousPage"
        class="flex w-full justify-center py-12">
        @include('livewire.partial.loading')
    </div>

    {{-- Search results --}}
    <div wire:loading.remove wire:target="search,nextPage,previousPage" class="w-full">

        @if (count($results))
            <div class="mb-6 mt-10 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="mb-1 text-xs font-semibold uppercase tracking-[0.2em] text-[#d6b779]">
                        Your discoveries
                    </p>
                    <h2 class="text-2xl font-semibold tracking-tight text-white">
                        Search results
                    </h2>
                </div>

                <p class="text-sm text-slate-400">
                    {{ number_format($totalItem) }} books found
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($results as $book)
                    @php
                        $isWishlisted = in_array($book['key'], $wishlistKeys, true);
                    @endphp

                    <article wire:key="book-{{ $book['key'] }}"
                        class="group relative flex gap-5 rounded-lg border border-slate-700/80 bg-[#1b2638] p-4 transition duration-200 hover:border-slate-500 hover:bg-[#202d41]">

                        {{-- Book cover --}}
                        <div class="shrink-0">
                            @if (!empty($book['cover_i']))
                                <img
                                    src="https://covers.openlibrary.org/b/id/{{ $book['cover_i'] }}-M.jpg"
                                    alt="{{ $book['title'] }} cover"
                                    width="112"
                                    height="168"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='{{ asset('img/no_cover_available.png') }}';"
                                    class="h-[168px] w-[112px] rounded-sm bg-slate-800 object-cover shadow-md"
                                >
                            @else
                                <img
                                    src="{{ asset('img/no_cover_available.png') }}"
                                    alt="No book cover available"
                                    width="112"
                                    height="168"
                                    class="h-[168px] w-[112px] rounded-sm bg-slate-800 object-cover shadow-md"
                                >
                            @endif
                        </div>

                        {{-- Book details --}}
                        <div class="min-w-0 flex-1 py-1 pr-7">
                            <h3 class="line-clamp-3 text-base font-semibold leading-snug text-slate-100 transition-colors group-hover:text-[#e5c98f]">
                                {{ $book['title'] }}
                            </h3>

                            <div class="mt-4 space-y-3 text-sm">
                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Author
                                    </p>
                                    <p class="leading-relaxed text-slate-300">
                                        {{ implode(', ', (array) ($book['author_name'] ?? [])) ?: 'Unknown author' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Language
                                    </p>
                                    <p class="text-slate-300">
                                        {{ implode(', ', (array) ($book['language'] ?? [])) ?: 'Unknown' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        First published
                                    </p>
                                    <p class="text-slate-300">
                                        {{ $book['first_publish_year'] ?? 'Unknown' }}
                                    </p>
                                </div>

                                {{-- Rating --}}
                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Rating
                                    </p>

                                    @if (isset($book['ratings_average']) && is_numeric($book['ratings_average']))
                                        <div class="flex items-center gap-1.5 text-sm">
                                            <svg viewBox="0 0 24 24"
                                                fill="currentColor"
                                                class="size-4 text-[#d6b779]"
                                                aria-hidden="true">
                                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3-6.2 3.3 1.2-6.9-5-4.9 6.9-1L12 2Z"/>
                                            </svg>

                                            <span class="font-medium text-slate-200">
                                                {{ number_format((float) $book['ratings_average'], 2) }}
                                            </span>
                                            <span class="text-slate-500">/ 5</span>
                                        </div>
                                    @else
                                        <p class="text-slate-400">Not rated</p>
                                    @endif
                                </div>

                                {{-- Description action --}}
                                <button
                                    type="button"
                                    wire:click="openDescription('{{ $book['key'] }}')"
                                    class="mt-2 inline-flex items-center gap-1.5 text-xs font-medium text-[#d6b779] transition hover:text-[#e5c98f] focus:outline-none focus:underline"
                                >
                                    View description
                                    <svg viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.8"
                                        class="size-3.5"
                                        aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M5 12h14m-6-6 6 6-6 6"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- Wishlist button --}}
                        <button
                            type="button"
                            wire:click="{{ $isWishlisted ? 'removeFromWishlist' : 'addToWishlist' }}('{{ $book['key'] }}')"
                            wire:loading.attr="disabled"
                            wire:target="addToWishlist,removeFromWishlist"
                            title="{{ $isWishlisted ? 'Remove from wishlist' : 'Add to wishlist' }}"
                            aria-label="{{ $isWishlisted ? 'Remove' : 'Add' }} {{ $book['title'] }} {{ $isWishlisted ? 'from' : 'to' }} wishlist"
                            class="absolute right-3 top-3 rounded-full p-2 text-slate-400 transition hover:bg-slate-700 hover:text-[#e5c98f] focus:outline-none focus:ring-2 focus:ring-[#d6b779] disabled:opacity-50"
                        >
                            <svg viewBox="0 0 24 24"
                                fill="{{ $isWishlisted ? 'currentColor' : 'none' }}"
                                stroke="currentColor"
                                stroke-width="1.7"
                                class="size-5 {{ $isWishlisted ? 'text-[#d6b779]' : '' }}"
                                aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m12 3 2.7 5.5 6.1.9-4.4 4.3-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z"/>
                            </svg>
                        </button>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-7 flex flex-col gap-4 border-t border-slate-700 pt-5 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-slate-400">
                    Showing
                    {{ (($currentPage - 1) * $perPage) + 1 }}
                    to
                    {{ (($currentPage - 1) * $perPage) + count($results) }}
                    of
                    {{ number_format($totalItem) }} books
                </p>

                <div class="flex items-center gap-3">
                    <button type="button"
                        wire:click="previousPage"
                        wire:loading.attr="disabled"
                        wire:target="previousPage,nextPage"
                        @disabled($currentPage <= 1)
                        class="rounded-md border border-slate-700 px-4 py-2 text-sm font-medium text-slate-300 transition hover:border-slate-500 hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-30">
                        Previous
                    </button>

                    <span class="whitespace-nowrap text-sm tabular-nums text-slate-400">
                        {{ $currentPage }} / {{ $lastPage }}
                    </span>

                    <button type="button"
                        wire:click="nextPage"
                        wire:loading.attr="disabled"
                        wire:target="previousPage,nextPage"
                        @disabled($currentPage >= $lastPage)
                        class="rounded-md border border-slate-700 px-4 py-2 text-sm font-medium text-slate-300 transition hover:border-slate-500 hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-30">
                        Next
                    </button>
                </div>
            </div>

        @else
            <div class="mt-10 rounded-lg border border-dashed border-slate-700 px-6 py-16 text-center">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.3"
                    class="mx-auto mb-4 size-10 text-slate-500"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20"/>
                </svg>

                <p class="font-medium text-slate-200">
                    No books to display
                </p>

                <p class="mt-2 text-sm text-slate-500">
                    Search for a title, author, or ISBN to get started.
                </p>
            </div>
        @endif
    </div>

    @include('livewire.partial.book-description-modal')
</div>
