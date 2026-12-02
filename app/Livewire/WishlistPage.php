<?php

namespace App\Livewire;

use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class WishlistPage extends Component
{
    use WithPagination;

    public bool $showDescriptionModal = false;

    public ?array $selectedBook = null;

    public function removeFromWishlist(int $id): void
    {
        Wishlist::where('user_id', Auth::id())
            ->where('id', $id)
            ->delete();
    }

    public function openDescription(string $key): void
    {
        $book = Wishlist::where('user_id', Auth::id())
            ->where('key', $key)
            ->first();

        if (is_null($book)) {
            return;
        }

        $this->selectedBook = [
            'title' => $book->title ?? 'Untitled',
            'description' => $book->description,
        ];

        $this->showDescriptionModal = true;
    }

    public function closeDescription(): void
    {
        $this->showDescriptionModal = false;
        $this->selectedBook = null;
    }

    public function render()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('livewire.wishlist-page', [
            'wishlists' => $wishlists,
        ]);
    }
}
