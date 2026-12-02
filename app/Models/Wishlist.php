<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author_keys',
        'author_names',
        'isbn',
        'languages',
        'ebook_access',
        'edition_count',
        'key',
        'cover_xid',
        'cover_height',
        'cover_width',
        'first_publish_year',
        'public_scan_b',
        'user_id',
        'description',
        'ratings_average',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'author_keys' => 'array',
            'author_names' => 'array',
            'isbn' => 'array',
            'languages' => 'array',
            'public_scan_b' => 'boolean',
        ];
    }
}
