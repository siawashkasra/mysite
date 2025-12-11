# Admin Panel Setup Guide

## Overview

A Filament-based admin panel has been set up to manage news articles on your website. This guide will help you access and use the admin panel.

## Features

-   **Create News Articles**: Add new news articles with title, description, category, publish date, and color theme
-   **Edit Articles**: Update existing articles
-   **Delete Articles**: Remove articles from the system
-   **Search & Filter**: Find articles by title or category
-   **Dynamic Display**: News articles automatically appear on the homepage based on database records

## Installation & Setup

### 1. Install Dependencies

All dependencies have been installed via Composer. If you need to reinstall:

```bash
composer require filament/filament:"^3.0"
```

### 2. Database Setup

The migration has been run to create the `news` table. If needed, run:

```bash
php artisan migrate
```

### 3. Seed Sample Data

Sample news articles have been created in the database. To re-seed:

```bash
php artisan db:seed --class=NewsSeeder
```

## Accessing the Admin Panel

### Start the Development Server

```bash
php artisan serve
```

### Admin Panel URL

Once the server is running, access the admin panel at:

```
http://localhost:8000/admin
```

### Default Credentials

The default test user has been created with:

-   **Email**: `test@example.com`
-   **Password**: `password`

**Note**: For production, change these credentials immediately.

## News Management

### Creating a News Article

1. Navigate to `/admin/news`
2. Click the **Create** button
3. Fill in the following fields:

    - **Title**: Article headline (required)
    - **Description**: Article content (max 1000 characters) (required)
    - **Category**: Article category/tag (e.g., "Release", "Success", "Security") (required)
    - **Published Date**: When the article was published (required)
    - **Color**: Theme color for the article card
        - Blue (default)
        - Green
        - Orange

4. Click **Save** to create the article

### Viewing Articles

1. Go to `/admin/news`
2. All articles are displayed in a table with:
    - Title (searchable)
    - Category
    - Published Date
    - Color badge

### Editing an Article

1. Go to `/admin/news`
2. Click the **Edit** button (pencil icon) on the article you want to modify
3. Update the fields as needed
4. Click **Save**

### Deleting Articles

1. Go to `/admin/news`
2. Click the **Delete** button (trash icon) to remove an article
3. Confirm the deletion

### Bulk Actions

-   Select multiple articles using the checkboxes
-   Use the **Bulk Actions** dropdown to:
    -   Delete multiple articles at once

## Frontend Integration

### How News Articles Display

The news component automatically fetches the 3 most recent articles from the database:

```php
\App\Models\News::orderBy('published_date', 'desc')->limit(3)->get()
```

**Location**: `/resources/views/components/news.blade.php`

### Customization

To change the number of articles displayed, edit the component:

```blade
@include('components.news', ['news' => $news ?? \App\Models\News::orderBy('published_date', 'desc')->limit(3)->get()])
```

Change the `limit(3)` value to display more or fewer articles.

## Database Schema

The `news` table contains:

| Column         | Type       | Description                            |
| -------------- | ---------- | -------------------------------------- |
| id             | Increments | Primary key                            |
| title          | String     | Article title (255 chars max)          |
| description    | Text       | Article content (1000 chars max)       |
| category       | String     | Article category/tag (50 chars max)    |
| published_date | Date       | Publication date                       |
| color          | String     | Card color theme (blue, green, orange) |
| created_at     | Timestamp  | Created timestamp                      |
| updated_at     | Timestamp  | Last updated timestamp                 |

## Model

**Location**: `/app/Models/News.php`

```php
class News extends Model
{
    protected $fillable = ['title', 'description', 'category', 'published_date', 'color'];

    protected $casts = [
        'published_date' => 'date',
    ];
}
```

## Filament Resource

**Location**: `/app/Filament/Resources/NewsResource.php`

The resource is automatically registered in the admin panel and provides:

-   Full CRUD operations
-   Search functionality
-   Sorting capabilities
-   Bulk actions
-   Color-coded badges in the table

## Admin Panel Provider

**Location**: `/app/Providers/Filament/AdminPanelProvider.php`

The admin panel is configured with:

-   Auto-discovery of resources (resources in `app/Filament/Resources`)
-   Login authentication
-   Dashboard
-   Default navigation

## Security Considerations

For production deployment:

1. **Change Default Credentials**: Create a new admin user
2. **Enable Authentication**: Ensure login middleware is active
3. **Use Environment Variables**: Store sensitive configuration in `.env`
4. **Database Backups**: Implement regular database backups
5. **Access Control**: Restrict admin panel access by IP if needed

## Troubleshooting

### Admin Panel Not Loading

1. Clear cache: `php artisan config:clear`
2. Clear routes: `php artisan route:clear`
3. Republish Filament assets: `php artisan filament:upgrade`

### News Articles Not Showing on Homepage

1. Verify the migration ran: `php artisan migrate:status`
2. Check if news exists in database: `php artisan tinker` → `\App\Models\News::all()`
3. Ensure the component is included in `welcome.blade.php`

### Database Issues

Reset the database:

```bash
php artisan migrate:fresh --seed
```

## Next Steps

-   Create new admin users for your team
-   Add additional fields to news articles (e.g., featured image, author, etc.)
-   Create more Filament resources for other sections
-   Set up authentication guards for public API access

## Support

For Filament documentation, visit: https://filamentphp.com
For Laravel documentation, visit: https://laravel.com
