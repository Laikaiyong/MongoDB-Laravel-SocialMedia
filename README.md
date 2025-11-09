# Social Media Application

A modern social media platform built with **Laravel** and **MongoDB**, featuring user authentication, posts, comments, likes, and user following functionality.

## Features

### Core Functionality
- **User Authentication** - Register, login, and profile management
- **Posts** - Create, edit, delete, and search posts with like functionality
- **Comments** - Comment on posts with nested reply support
- **Likes** - Like posts and comments
- **User Following** - Follow/unfollow users and view follower/following lists
- **User Search** - Search for users and get personalized suggestions
- **Post Search** - Search through posts

### Technical Features
- **MongoDB Database** - NoSQL document database with Laravel MongoDB integration
- **Dual Interfaces** - Both Web and API endpoints
- **RESTful API** - Complete API with Sanctum authentication
- **Real-time Updates** - Background job processing with queues

## Tech Stack

- **Backend Framework**: Laravel 12
- **Database**: MongoDB 5.5+ (via Laravel MongoDB)
- **API Authentication**: Laravel Sanctum
- **Frontend**: Vue.js (Vite-powered)
- **Job Queue**: Laravel Queue system
- **PHP Version**: 8.2+

## Getting Started

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & npm
- MongoDB instance running

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd social-media
   ```

2. **Run setup**
   ```bash
   composer run setup
   ```

   This will:
   - Install PHP dependencies with Composer
   - Create `.env` file from `.env.example`
   - Generate application key
   - Run database migrations
   - Install Node.js dependencies
   - Build frontend assets

3. **Configure environment**
   - Update `.env` with your MongoDB connection details
   - Set `DB_CONNECTION=mongodb` in `.env`

### Development

Start the development server with all services:

```bash
composer run dev
```

This runs concurrently:
- Laravel development server
- Queue worker (for jobs)
- Application logs viewer
- Vite development server

### Database

Run migrations:
```bash
php artisan migrate
```

Seed the database with sample data:
```bash
php artisan db:seed
```

## API Endpoints

### Authentication
- `POST /api/auth/register` - Register new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user (protected)
- `GET /api/auth/me` - Get current user (protected)
- `PUT /api/auth/profile` - Update user profile (protected)

### Posts
- `GET /api/posts` - List all posts (protected)
- `POST /api/posts` - Create post (protected)
- `GET /api/posts/search` - Search posts (protected)
- `GET /api/posts/{post}` - Get single post (protected)
- `PUT /api/posts/{post}` - Update post (protected)
- `DELETE /api/posts/{post}` - Delete post (protected)
- `POST /api/posts/{post}/like` - Toggle post like (protected)
- `GET /api/posts/{post}/likes` - Get post likes (protected)

### Comments
- `GET /api/posts/{post}/comments` - List post comments (protected)
- `POST /api/posts/{post}/comments` - Create comment (protected)
- `PUT /api/comments/{comment}` - Update comment (protected)
- `DELETE /api/comments/{comment}` - Delete comment (protected)
- `GET /api/comments/{comment}/replies` - Get comment replies (protected)
- `POST /api/comments/{comment}/like` - Toggle comment like (protected)
- `GET /api/comments/{comment}/likes` - Get comment likes (protected)

### Users
- `GET /api/users/search` - Search users (protected)
- `GET /api/users/suggestions` - Get user suggestions (protected)
- `GET /api/users/{user}` - Get user profile (protected)
- `GET /api/users/{user}/posts` - Get user's posts (protected)
- `GET /api/users/{user}/followers` - Get user's followers (protected)
- `GET /api/users/{user}/following` - Get user's following list (protected)
- `POST /api/users/{user}/follow` - Toggle follow user (protected)

## Database Schema

This application uses MongoDB with advanced schema patterns including:
- **Embedding Pattern** - For related data like user profiles and statistics
- **Reference Pattern** - For relationships between documents
- **Array-Based Relationships** - For efficient storing of relationships like followers/following
- **Polymorphic Relationships** - For supporting likes on different document types

See `MONGODB_SCHEMA_DESIGN.md` for detailed schema documentation.

## Testing

Run tests:
```bash
composer run test
```

## Project Structure

```
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Request handlers
│   │   └── Requests/       # Form requests & validation
│   ├── Models/             # MongoDB models
│   └── Providers/          # Service providers
├── routes/
│   ├── api.php            # API routes
│   └── web.php            # Web routes
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Data seeders
├── resources/
│   ├── views/             # Blade templates
│   └── js/                # Vue.js components
└── config/                # Configuration files
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
