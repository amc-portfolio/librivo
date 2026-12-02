<?php

namespace App\Livewire;

use App\Models\Wishlist;
use App\Service\BookSearchService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class BookSearch extends Component
{
    protected BookSearchService $bookSearch;

    public string $searchQuery = '';

    public array $results = [];

    public int $totalItem = 0;

    public int $currentPage = 1;

    public int $perPage = 10;

    public bool $showDescriptionModal = false;

    public ?array $selectedBook = null;

    public function boot(BookSearchService $bookSearch): void
    {
        $this->bookSearch = $bookSearch;
    }

    public function search(): void
    {
        $this->currentPage = 1;
        $this->loadResults();
    }

    private function loadResults(): void
    {
        $validated = $this->validate([
            'searchQuery' => ['required', 'string', 'min:3'],
        ]);
        $results = $this->bookSearch->search(
            $validated['searchQuery'],
            $this->currentPage,
            $this->perPage
        );

        if (is_null($results)) {
            $this->results = [];
            $this->totalItem = 0;

            return;
        }

        $raw = $results->raw();

        $this->totalItem = $results->total();
        $this->results = $raw['docs'] ?? [];
    }

    public function nextPage(): void
    {
        if ($this->currentPage >= $this->lastPage()) {
            return;
        }

        $this->currentPage++;
        $this->loadResults();
    }

    public function previousPage(): void
    {
        if ($this->currentPage <= 1) {
            return;
        }

        $this->currentPage--;
        $this->loadResults();
    }

    public function lastPage(): int
    {
        return (int) ceil($this->totalItem / $this->perPage);
    }

    public function openDescription(string $key): void
    {
        $book = collect($this->results)
            ->firstWhere('key', $key);

        if (is_null($book)) {
            return;
        }

        $this->selectedBook = [
            'title' => $book['title'] ?? 'Untitled',
            'description' => $book['description'] ?? null,
        ];

        $this->showDescriptionModal = true;
    }

    public function closeDescription(): void
    {
        $this->showDescriptionModal = false;
        $this->selectedBook = null;
    }

    public function addToWishlist(string $key): void
    {
        $results = $this->bookSearch->search($key);

        if (is_null($results) || $results->total() === 0) {
            session()->flash('error', 'Cannot find this book. Failed to add to wishlist.');

            return;
        }

        $book = collect($results->raw()['docs'] ?? [])
            ->firstWhere('key', $key);

        if (is_null($book)) {
            session()->flash('error', 'Cannot find this book. Failed to add to wishlist.');

            return;
        }

        $data = [
            'user_id' => Auth::id(),
            'title' => $book['title'] ?? null,
            'author_keys' => $book['author_key'] ?? [],
            'author_names' => $book['author_name'] ?? [],
            'isbn' => $book['isbn'] ?? [],
            'languages' => $book['language'] ?? [],
            'ebook_access' => $book['ebook_access'] ?? 'unknown',
            'edition_count' => $book['edition_count'] ?? 0,
            'key' => $book['key'] ?? null,
            'cover_xid' => isset($book['cover_i']) ? (string) $book['cover_i'] : null,
            'cover_height' => $book['cover_height'] ?? null,
            'cover_width' => $book['cover_width'] ?? null,
            'first_publish_year' => $book['first_publish_year'] ?? null,
            'public_scan_b' => $book['public_scan_b'] ?? false,
            'description' => $book['description'] ?? null,
            'ratings_average' => isset($book['ratings_average']) ? round((float) $book['ratings_average'], 2) : null,
        ];

        $validator = Validator::make($data, [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'title' => ['required', 'string'],
            'author_keys' => ['required', 'array'],
            'author_names' => ['required', 'array'],
            'isbn' => ['required', 'array'],
            'languages' => ['required', 'array'],
            'ebook_access' => ['required', 'string', 'max:50'],
            'edition_count' => ['required', 'integer', 'min:0'],
            'key' => ['required', 'string', 'max:100', 'unique:wishlists,key'],
            'cover_xid' => ['nullable', 'string', 'max:60'],
            'cover_height' => ['nullable', 'integer', 'min:1'],
            'cover_width' => ['nullable', 'integer', 'min:1'],
            'first_publish_year' => ['nullable', 'integer', 'between:1901,2155'],
            'public_scan_b' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],
            'ratings_average' => ['nullable', 'numeric', 'between:0,5'],
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Invalid book data or this book is already in your wishlist.');

            return;
        }

        Wishlist::create($validator->validated());
    }

    public function removeFromWishlist(string $key): void
    {
        Wishlist::where('user_id', Auth::id())
            ->where('key', $key)
            ->delete();
    }

    public function render()
    {
        $wishlistKeys = Wishlist::where('user_id', Auth::id())
            ->pluck('key')
            ->all();

        return view('livewire.book-search', [
            'wishlistKeys' => $wishlistKeys,
            'lastPage' => $this->lastPage(),
        ]);
    }
}
