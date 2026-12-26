
# Week 3 - Day 4: Database Integration

## Project Overview
A Laravel database integration project demonstrating
Eloquent ORM, migrations, model relationships,
factories, seeders, and database queries.

## Technologies
- PHP 8.2
- Laravel 12
- MySQL
- Eloquent ORM

## Database Tables

### Posts
- id
- title
- content
- created_at
- updated_at

### Comments
- id
- post_id (Foreign Key)
- author
- body
- created_at
- updated_at

## Eloquent Relationships

### Post Model
One Post has many Comments.

```php
public function comments()
{
    return $this->hasMany(Comment::class);
}
```

### Comment Model
One Comment belongs to one Post.

```php
public function post()
{
    return $this->belongsTo(Post::class);
}
```

## Eloquent Query Examples

### Get all posts
```php
Post::all();
```

### Filter posts
```php
Post::where('id', 1)->get();
```

### Order posts
```php
Post::orderBy('created_at', 'desc')->get();
```

### Eager Loading
```php
Post::with('comments')->get();
```

## Database Seeding

Run migrations and seed the database:

```bash
php artisan migrate:fresh --seed
```

The BlogSeeder creates:
- 20 Posts
- 60 Comments

## Setup Instructions

1. Clone the repository.
2. Run `composer install`.
3. Copy `.env.example` to `.env`.
4. Configure MySQL database credentials.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate:fresh --seed`.
