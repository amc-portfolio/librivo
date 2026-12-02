
<main class="min-h-screen bg-[#111827] px-4 py-10 text-slate-100 sm:py-14">
    <div class="mx-auto max-w-6xl">

        {{-- Page heading --}}
        <section class="mb-9">
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-[#d6b779]">
                Your personal collection
            </p>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-4xl font-semibold tracking-tight text-white">
                        My Wishlist
                    </h2>
                    <p class="mt-3 text-sm leading-6 text-slate-400">
                        Books you've saved for another time.
                    </p>
                </div>

                <p class="text-sm text-slate-400">
                    {{ number_format($wishlists->total()) }}
                    {{ $wishlists->total() === 1 ? 'book' : 'books' }} saved
                </p>
            </div>
        </section>

        {{-- Wishlist books --}}
        @if ($wishlists->isNotEmpty())
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ($wishlists as $book)
                    <article wire:key="wishlist-{{ $book->id }}"
                        class="relative flex gap-5 rounded-lg border border-slate-700/80 bg-[#1b2638] p-4 transition hover:border-slate-500 hover:bg-[#202d41]">

                        {{-- Book cover --}}
                        <div class="shrink-0">
                            @if ($book->cover_xid)
                                <img
                                    src="https://covers.openlibrary.org/b/id/{{ $book->cover_xid }}-M.jpg"
                                    alt="{{ $book->title }} cover"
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
                            <h3 class="line-clamp-3 text-base font-semibold leading-snug text-slate-100">
                                {{ $book->title }}
                            </h3>

                            <div class="mt-4 space-y-3 text-sm">
                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Author
                                    </p>
                                    <p class="text-slate-300">
                                        {{ implode(', ', (array) $book->author_names) ?: 'Unknown author' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        First published
                                    </p>
                                    <p class="text-slate-300">
                                        {{ $book->first_publish_year ?? 'Unknown' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Saved
                                    </p>
                                    <p class="text-slate-300">
                                        {{ $book->created_at->format('M d, Y') }}
                                    </p>
                                </div>

                                {{-- Rating --}}
                                <div>
                                    <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-[0.14em] text-slate-500">
                                        Rating
                                    </p>

                                    @if (isset($book->ratings_average) && is_numeric($book->ratings_average))
                                        <div class="flex items-center gap-1.5 text-sm">
                                            <svg viewBox="0 0 24 24"
                                                fill="currentColor"
                                                class="size-4 text-[#d6b779]"
                                                aria-hidden="true">
                                                <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3-6.2 3.3 1.2-6.9-5-4.9 6.9-1L12 2Z"/>
                                            </svg>

                                            <span class="font-medium text-slate-200">
                                                {{ number_format((float) $book->ratings_average, 2) }}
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
                                    wire:click="openDescription('{{ $book->key }}')"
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

                        {{-- Remove button --}}
                        <button
                            type="button"
                            wire:click="removeFromWishlist({{ $book->id }})"
                            wire:confirm="Are you sure you want to remove this book from your wishlist?"
                            wire:loading.attr="disabled"
                            wire:target="removeFromWishlist({{ $book->id }})"
                            title="Remove from wishlist"
                            aria-label="Remove {{ $book->title }} from wishlist"
                            class="absolute right-3 top-3 rounded-full p-2 text-[#d6b779] transition hover:bg-slate-700 hover:text-red-400 focus:outline-none focus:ring-2 focus:ring-[#d6b779] disabled:opacity-50"
                        >
                            <svg viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.7"
                                class="size-5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 7h12m-10 0 .7 13h6.6L16 7M9 7V4h6v3m-5 4v5m4-5v5"/>
                            </svg>
                        </button>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-7 border-t border-slate-700 pt-5">
                {{ $wishlists->links() }}
            </div>

        @else
            {{-- Empty state --}}
            <div class="rounded-lg border border-dashed border-slate-700 px-6 py-20 text-center">
                <svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.3"
                    class="mx-auto mb-5 size-12 text-slate-500">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"/>
                </svg>

                <h3 class="text-lg font-medium text-slate-200">
                    Your wishlist is empty
                </h3>

                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                    Save books that catch your interest and they'll appear here for you to revisit.
                </p>

                <a href="{{ url('/') }}"
                    class="mt-6 inline-flex items-center gap-2 rounded-md bg-[#d6b779] px-5 py-2.5 text-sm font-semibold text-[#172033] transition hover:bg-[#e5c98f]">
                    Explore books
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        @endif
    </div>
    @include('livewire.partial.book-description-modal')
</main>
