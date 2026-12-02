<p align="center">
    <img src="public/favicon.svg" alt="Librivo Logo" width="120">
</p>

<h1 align="center">Librivo</h1>

Librivo is a web-based book search system built with Laravel and PHP 8.4, powered by the [Open Library API](https://openlibrary.org/). It allows users to search and discover books, view book information, and add books to their personal wishlist for future reference.

## Features

- **Book Search** - Search and discover books using the Open Library API.
- **Book Details** - View information about books.
- **Personal Wishlist** - Add books to a personal wishlist.
- **Wishlist Management** - View and manage saved books.

## Tech Stack

- **Backend:** PHP 8.4, Laravel 13
- **Frontend:** Livewire 4
- **Authentication:** Laravel Fortify
- **External API:** Open Library API
- **Build Tool:** Vite

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/amc-portfolio/librivo.git
   cd librivo
   ```

2. Install dependencies and set up the application:

   ```bash
   composer run setup
   ```

3. Configure your database and environment settings in the `.env` file.

4. Start the development server:

   ```bash
   composer run dev
   ```

5. Open the application at:

   ```text
   http://localhost:8000
   ```

## Testing

```bash
php artisan test
```

## License

This project is open-source and available under the [MIT License](https://opensource.org/licenses/MIT).