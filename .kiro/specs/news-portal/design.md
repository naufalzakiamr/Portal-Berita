# Design Document

## Overview

Portal berita web akan dibangun menggunakan Laravel 12 sebagai backend framework dengan arsitektur MVC. Frontend menggunakan Blade templating engine yang diperkuat dengan TailwindCSS untuk styling dan Alpine.js untuk interaktivitas. Sistem menggunakan SQLite sebagai database dan Vite sebagai build tool untuk asset management.

## Architecture

### High-Level Architecture

```mermaid
graph TB
    A[Web Browser] --> B[Laravel Router]
    B --> C[Controllers]
    C --> D[Services]
    D --> E[Models/Eloquent]
    E --> F[SQLite Database]
    
    C --> G[Blade Views]
    G --> H[TailwindCSS + Alpine.js]
    H --> A
    
    I[Admin Dashboard] --> B
    J[Public Frontend] --> B
```

### Technology Stack

- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Blade Templates + TailwindCSS + Alpine.js
- **Database**: SQLite
- **Build Tool**: Vite
- **Authentication**: Laravel Breeze (sudah terinstall)
- **Testing**: Pest PHP
- **Asset Management**: Laravel Vite Plugin

## Components and Interfaces

### 1. Database Schema

#### Articles Table
```sql
- id (primary key)
- title (string, 255)
- slug (string, 255, unique)
- excerpt (text)
- content (longtext)
- featured_image (string, nullable)
- category_id (foreign key)
- user_id (foreign key)
- status (enum: draft, published)
- view_count (integer, default 0)
- is_featured (boolean, default false)
- published_at (timestamp, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### Categories Table
```sql
- id (primary key)
- name (string, 100)
- slug (string, 100, unique)
- description (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### Users Table (extends Laravel default)
```sql
- id (primary key)
- name (string)
- email (string, unique)
- email_verified_at (timestamp, nullable)
- password (string)
- role (enum: admin, editor, writer)
- is_active (boolean, default true)
- remember_token (string, nullable)
- created_at (timestamp)
- updated_at (timestamp)
```

#### Comments Table
```sql
- id (primary key)
- article_id (foreign key)
- name (string, 100)
- email (string, 150)
- content (text)
- status (enum: pending, approved, rejected)
- created_at (timestamp)
- updated_at (timestamp)
```

### 2. Model Relationships

#### Article Model
```php
- belongsTo(Category::class)
- belongsTo(User::class)
- hasMany(Comment::class)
- scope: published(), featured(), byCategory()
```

#### Category Model
```php
- hasMany(Article::class)
- scope: withArticleCount()
```

#### User Model
```php
- hasMany(Article::class)
- scope: byRole()
```

#### Comment Model
```php
- belongsTo(Article::class)
- scope: approved(), pending()
```

### 3. Controller Structure

#### Public Controllers
- **HomeController**: Halaman beranda dengan berita terbaru dan featured
- **ArticleController**: Detail artikel dan listing per kategori
- **CategoryController**: Listing artikel per kategori
- **SearchController**: Pencarian artikel
- **CommentController**: Submit komentar

#### Admin Controllers (dengan middleware auth)
- **Admin\DashboardController**: Statistik dan overview
- **Admin\ArticleController**: CRUD artikel
- **Admin\CategoryController**: CRUD kategori
- **Admin\UserController**: Manajemen user
- **Admin\CommentController**: Moderasi komentar

### 4. Service Layer

#### ArticleService
- `getLatestArticles()`
- `getFeaturedArticles()`
- `getPopularArticles()`
- `searchArticles($query, $filters)`
- `incrementViewCount($article)`

#### CategoryService
- `getCategoriesWithCount()`
- `getArticlesByCategory($category, $paginate)`

#### CommentService
- `submitComment($articleId, $data)`
- `moderateComment($commentId, $status)`

## Data Models

### Article Entity
```php
class Article extends Model
{
    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 
        'featured_image', 'category_id', 'user_id', 
        'status', 'is_featured', 'published_at'
    ];
    
    protected $casts = [
        'published_at' => 'datetime',
        'is_featured' => 'boolean'
    ];
}
```

### Category Entity
```php
class Category extends Model
{
    protected $fillable = ['name', 'slug', 'description'];
}
```

### Comment Entity
```php
class Comment extends Model
{
    protected $fillable = [
        'article_id', 'name', 'email', 'content', 'status'
    ];
}
```

## User Interface Design

### 1. Public Frontend Layout

#### Header Component
- Logo portal berita
- Navigation menu (Home, Kategori dropdown, Tentang, Kontak)
- Search bar
- Responsive hamburger menu untuk mobile

#### Homepage Layout
```
[Header]
[Hero Section - Featured Article dengan gambar besar]
[Latest News Grid - 3 kolom]
[Popular Articles Sidebar]
[Categories Section]
[Footer]
```

#### Article Detail Layout
```
[Header]
[Breadcrumb]
[Article Header - Title, Meta (date, author, category)]
[Article Content - Text, Images, Videos]
[Social Share Buttons]
[Comment Section]
[Related Articles]
[Footer]
```

### 2. Admin Dashboard Layout

#### Sidebar Navigation
- Dashboard (statistik)
- Articles (list, create, edit)
- Categories (manage)
- Comments (moderate)
- Users (manage)
- Settings

#### Dashboard Cards
- Total Articles
- Total Views Today
- Pending Comments
- Popular Articles Chart

## Error Handling

### 1. Application Level
- Custom error pages (404, 500, 403)
- Form validation dengan Laravel Request classes
- Database transaction rollback untuk operasi critical
- Logging semua error ke storage/logs

### 2. User Experience
- Flash messages untuk feedback operasi
- Client-side validation dengan Alpine.js
- Loading states untuk operasi async
- Graceful degradation untuk JavaScript disabled

### 3. Security Measures
- CSRF protection untuk semua forms
- XSS protection dengan Blade escaping
- SQL injection prevention dengan Eloquent ORM
- Rate limiting untuk search dan comment submission
- File upload validation untuk images

## Testing Strategy

### 1. Unit Tests
- Model relationships dan scopes
- Service layer methods
- Helper functions dan utilities

### 2. Feature Tests
- Public routes dan responses
- Admin CRUD operations
- Authentication dan authorization
- Form submissions dan validations

### 3. Browser Tests (Optional)
- Critical user journeys
- Admin workflow testing
- Responsive design validation

## Performance Optimization

### 1. Database Optimization
- Indexing pada kolom yang sering di-query (slug, category_id, status)
- Eager loading untuk relationships
- Database query optimization dengan Laravel Debugbar

### 2. Caching Strategy
- Route caching untuk production
- View caching untuk static content
- Query result caching untuk popular articles
- File caching untuk categories dan navigation

### 3. Asset Optimization
- Vite untuk bundling dan minification
- Image optimization dan lazy loading
- TailwindCSS purging untuk smaller CSS
- Alpine.js untuk minimal JavaScript footprint

## SEO Considerations

### 1. URL Structure
- SEO-friendly slugs untuk articles dan categories
- Clean URLs tanpa query parameters
- Canonical URLs untuk duplicate content prevention

### 2. Meta Tags
- Dynamic title dan description per page
- Open Graph tags untuk social sharing
- Schema.org markup untuk articles

### 3. Content Optimization
- Automatic excerpt generation
- Image alt tags dan captions
- Sitemap generation
- RSS feed untuk articles

## Security Implementation

### 1. Authentication & Authorization
- Laravel Breeze untuk user authentication
- Role-based access control (admin, editor, writer)
- Middleware untuk protecting admin routes

### 2. Data Protection
- Input sanitization dan validation
- File upload restrictions dan validation
- SQL injection prevention
- XSS protection dengan proper escaping

### 3. Additional Security
- Rate limiting untuk API endpoints
- HTTPS enforcement
- Secure headers implementation
- Regular security updates