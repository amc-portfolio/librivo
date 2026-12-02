
@if ($showDescriptionModal && $selectedBook)
    <div
        class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/70 px-4 py-8 backdrop-blur-sm"
        wire:click.self="closeDescription"
        wire:keydown.escape.window="closeDescription"
        role="dialog"
        aria-modal="true"
        aria-labelledby="book-description-title"
    >
        <div class="relative my-auto w-full max-w-2xl rounded-xl border border-slate-700 bg-[#1b2638] p-6 shadow-2xl sm:p-8">

            {{-- Modal header --}}
            <div class="mb-6 flex items-start justify-between gap-4">
                <div>
                    <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#d6b779]">
                        Book details
                    </p>

                    <h2
                        id="book-description-title"
                        class="text-xl font-semibold leading-snug text-white"
                    >
                        {{ $selectedBook['title'] }}
                    </h2>
                </div>
            </div>

            {{-- Description --}}
            <div class="max-h-[60vh] overflow-y-auto border-t border-slate-700 pt-5">
                @if (!empty($selectedBook['description']))
                    <p class="whitespace-pre-line text-sm leading-7 text-slate-300">
                        {{ $selectedBook['description'] }}
                    </p>
                @else
                    <p class="py-8 text-center text-sm text-slate-500">
                        No description is available for this book.
                    </p>
                @endif
            </div>

            {{-- Modal footer --}}
            <div class="mt-6 flex justify-end border-t border-slate-700 pt-5">
                <button
                    type="button"
                    wire:click="closeDescription"
                    class="rounded-md bg-[#d6b779] px-5 py-2.5 text-sm font-semibold text-[#172033] transition hover:bg-[#e5c98f]"
                >
                    Close
                </button>
            </div>
        </div>
    </div>
@endif
