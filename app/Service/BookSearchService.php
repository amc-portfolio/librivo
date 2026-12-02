<?php

namespace App\Service;

use Illuminate\Support\Facades\Validator;
use OpenLibrary\Client;
use OpenLibrary\Search\SearchQuery;
use OpenLibrary\Search\SearchResult;

class BookSearchService
{
    protected ?Client $client = null;

    public function initClient(): Client
    {
        if (! is_null($this->client)) {
            return $this->client;
        }

        return $this->client = new Client;
    }

    public function search(string $query, int $page = 1, int $limit = 10): ?SearchResult
    {
        $validated = Validator::make([
            'query' => $query,
            'page' => $page,
            'limit' => $limit,
        ], [
            'query' => ['required', 'string', 'min:1', 'max:255'],
            'page' => ['required', 'integer', 'min:1'],
            'limit' => ['required', 'integer', 'min:1', 'max:100'],
        ])->validate();

        $this->initClient();

        if (empty($query)) {
            return null;
        }

        $results = $this->client->search(
            SearchQuery::query($validated['query'])
                ->page($validated['page'])
                ->limit($validated['limit'])
                ->fields('title,author_key,author_name,isbn,language,ebook_access,edition_count,key,cover_i,cover_height,cover_width,first_publish_year,public_scan_b,description,ratings_average')
        );

        return $results;
    }
}
