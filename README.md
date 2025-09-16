# 📚 Library Management System

A modern library management system built with Laravel 12 and Livewire, featuring both web interface and REST API for managing book loans and inventory.

## ✨ Features

### Web Interface (Livewire)
- **Dark Mode Theme** - Professional dark theme for better readability
- **Dashboard** - Overview with statistics and recent activity
- **Book Management** - Add, edit, delete, and search books
- **Loan Management** - Handle book borrowing and returns
- **User Authentication** - Secure login and registration
- **Real-time Updates** - Live search and filters

### API Features
- **RESTful API** - Complete CRUD operations
- **Book Inventory** - Manage book collection
- **Loan System** - Handle borrowing and returns
- **User Management** - Track borrowers
- **Overdue Tracking** - Monitor late returns
- **Loan Extensions** - Extend due dates

## 🛠️ Tech Stack

- **Backend:** Laravel 12
- **Frontend:** Livewire 3, Alpine.js
- **Styling:** Tailwind CSS (Dark Mode)
- **Database:** SQLite (development), MySQL/PostgreSQL (production)
- **Authentication:** Laravel Breeze

## 📋 Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (default) or MySQL/PostgreSQL

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd library-management-system
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Install Node Dependencies
```bash
npm install
```

### 4. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Environment Variables
Edit `.env` file:

```env
APP_NAME="Library Management System"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database (SQLite - Default)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

# For MySQL (Optional)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=library_management
# DB_USERNAME=root
# DB_PASSWORD=

# Mail Configuration (Optional)
MAIL_MAILER=log
```

### 6. Database Setup
```bash
# Create SQLite database file
touch database/database.sqlite

# Run migrations
php artisan migrate

# Seed with sample data
php artisan db:seed
```

### 7. Build Assets
```bash
# Development
npm run dev

# Production
npm run build
```

### 8. Start the Application
```bash
# Start Laravel server
php artisan serve

# If using npm run dev, run in separate terminal:
npm run dev
```

Visit: `http://localhost:8000`

## 👤 Default Login Credentials

After seeding, you can use:
- **Email:** admin@library.com
- **Password:** password

## 📱 Web Interface

### Dashboard
- Book statistics overview
- Recent loan activity
- Popular books
- Quick navigation

### Book Management (`/books`)
- View all books with search and filters
- Add new books with form validation
- Edit existing book details
- Delete books (with loan checks)
- Status management (Available/Unavailable/Maintenance)

### Loan Management (`/loans`)
- View all loan records
- Borrow books with user selection
- Return books
- Extend loan periods
- Filter by status and user
- Overdue loan tracking

## 🔌 API Documentation

Base URL: `http://localhost:8000/api`

### Authentication
Currently using session-based authentication. For API tokens, implement Laravel Sanctum.

### Books API

#### GET /api/books
Get all books with pagination and filters.

**Query Parameters:**
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15)
- `status` - Filter by status (`available`, `unavailable`, `maintenance`)
- `available` - Show only available books (`true`)
- `search` - Search in title, author, or ISBN

**Example:**
```bash
curl -X GET "http://localhost:8000/api/books?status=available&search=laravel"
```

**Response:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "title": "Laravel Mastery",
        "author": "John Doe",
        "isbn": "978-1234567890",
        "description": "Advanced Laravel techniques",
        "status": "available",
        "available_copies": 3,
        "created_at": "2025-09-16T10:00:00.000000Z",
        "updated_at": "2025-09-16T10:00:00.000000Z"
      }
    ],
    "total": 50,
    "per_page": 15
  },
  "message": "Books retrieved successfully"
}
```

#### POST /api/books
Create a new book.

**Request Body:**
```json
{
  "title": "New Book Title",
  "author": "Author Name",
  "isbn": "978-1234567890",
  "description": "Book description",
  "status": "available",
  "available_copies": 5
}
```

#### GET /api/books/{id}
Get a specific book by ID.

#### PUT /api/books/{id}
Update a book.

#### DELETE /api/books/{id}
Delete a book (only if no active loans).

### Book Loans API

#### GET /api/book-loans
Get all loans with filters.

**Query Parameters:**
- `status` - Filter by status (`borrowed`, `returned`)
- `user_id` - Filter by user ID
- `book_id` - Filter by book ID
- `overdue` - Show only overdue loans (`true`)

**Example:**
```bash
curl -X GET "http://localhost:8000/api/book-loans?status=borrowed"
```

#### POST /api/book-loans
Borrow a book.

**Request Body:**
```json
{
  "user_id": 1,
  "book_id": 1,
  "loan_days": 14
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 1,
    "book_id": 1,
    "loan_date": "2025-09-16T10:00:00.000000Z",
    "due_date": "2025-09-30T10:00:00.000000Z",
    "return_date": null,
    "status": "borrowed",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    },
    "book": {
      "id": 1,
      "title": "Laravel Mastery",
      "author": "Jane Smith"
    }
  },
  "message": "Book borrowed successfully"
}
```

#### GET /api/book-loans/{id}
Get a specific loan by ID.

#### PUT /api/book-loans/{id}
Update a loan (extend due date or return).

**Request Body (Extend):**
```json
{
  "due_date": "2025-10-15"
}
```

**Request Body (Return):**
```json
{
  "status": "returned"
}
```

#### DELETE /api/book-loans/{id}
Delete a loan record.

#### POST /api/book-loans/return
Return a book.

**Request Body:**
```json
{
  "loan_id": 1
}
```

#### POST /api/book-loans/extend
Extend a loan period.

**Request Body:**
```json
{
  "loan_id": 1,
  "days": 7
}
```

#### GET /api/book-loans/overdue
Get all overdue loans.

### Error Responses

All API endpoints return errors in this format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": [
      "Validation error message"
    ]
  }
}
```

**Common HTTP Status Codes:**
- `200` - Success
- `201` - Created
- `422` - Validation Error
- `404` - Not Found
- `500` - Server Error

## 🎨 UI Features

### Dark Mode Theme
The application features a professional dark theme with:
- High contrast for better readability
- Consistent color scheme across all components
- Properly styled forms and buttons
- Dark tables and cards
- Accessible color combinations

### Components
- **Dashboard Stats** - Real-time statistics cards
- **Data Tables** - Sortable and filterable tables
- **Modal Forms** - For adding/editing records
- **Search & Filters** - Live search functionality
- **Pagination** - Efficient data loading
- **Flash Messages** - Success/error notifications

## 🔒 Business Rules

### Book Management
- ISBN must be unique
- Available copies cannot be negative
- Books with active loans cannot be deleted

### Loan System
- Maximum loan period: 30 days
- Maximum active loans per user: 5 books
- Users cannot borrow the same book twice simultaneously
- Overdue loans cannot be extended
- Returned books automatically increment available copies

### User Restrictions
- Users can extend loans up to 14 additional days
- Only active (borrowed) loans can be extended
- Overdue loans require return before new borrowing

## 🧪 Testing

```bash
# Run all tests
php artisan test

# Run specific test suite
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## 📁 Project Structure

```
├── app/
│   ├── Http/Controllers/     # API Controllers
│   ├── Livewire/            # Livewire Components
│   └── Models/              # Eloquent Models
├── database/
│   ├── migrations/          # Database Migrations
│   └── seeders/            # Database Seeders
├── resources/
│   ├── views/
│   │   ├── livewire/       # Livewire Views
│   │   └── components/     # Blade Components
│   └── css/                # Stylesheets
├── routes/
│   ├── web.php             # Web Routes
│   └── api.php             # API Routes
└── tests/                  # Application Tests
```

