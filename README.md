# Multi-User Blog, Categories & Comments Platform

TAU-SEN 305: Advanced Web Application Development (Holiday Practical Assignment)

| | |
| --- | --- |
| **Full name** | Christiana Idowu |
| **Matric number** | 24/10MSS052 |
| **PHP version** | 8.1.10 |
| **Laravel version** | 10.50.5 |
| **JWT package** | php-open-source-saver/jwt-auth 2.7.3 |
| **Database** | MySQL |

A full-stack blog built with Laravel: a Blade website (Bootstrap 5) and a RESTful API secured with JWT.

## Features

**Website (Blade + Bootstrap 5)**

- Responsive layout
- Public home page with paginated published posts
- Category filter and search bar
- Single post page with comments
- Register, login and logout
- Logged-in users can create, edit and delete their own posts
- Logged-in users can post comments and delete their own comments
- Validation messages and flash messages

**REST API (`/api/v1`)**

- Public: list categories, list posts (search, category filter, pagination), show one post
- JWT protected: create, update and delete posts; add and delete comments
- Laravel API Resources for JSON output
- Proper status codes: 200, 201, 401, 403, 404, 422
- Ownership checks with Policies (403 when a user changes another user's post or comment)

**Database**

- 4 tables: `users`, `categories`, `posts`, `comments` with foreign keys and Eloquent relationships
- Migrations, factories and seeders (English sample data)

## Setup

1. Clone the repository and open the folder:

   ```
   git clone <repository-url>
   cd tau-sen305-holiday-2410mss052
   ```

2. Install the PHP packages:

   ```
   composer install
   ```

3. Copy the environment file and generate the keys:

   ```
   copy .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```

4. Create an empty MySQL database named `tau_sen305_blog`, then open `.env` and set `DB_USERNAME` and `DB_PASSWORD` for your MySQL user.

5. Create the tables and sample data:

   ```
   php artisan migrate --seed
   ```

6. Start the app:

   ```
   php artisan serve
   ```

   Open http://127.0.0.1:8000 for the website. The API is at http://127.0.0.1:8000/api/v1

Bootstrap is loaded from a CDN, so no `npm` step is needed.

## Test accounts

| Email | Password |
| --- | --- |
| demo@example.com | password |
| ada@example.com | password |
| tunde@example.com | password |

## API endpoints

Base URL: `/api/v1`

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/auth/register` | No | Create an account and get a token |
| POST | `/auth/login` | No | Log in and get a JWT bearer token |
| GET | `/auth/me` | JWT | Current user |
| POST | `/auth/refresh` | JWT | Get a new token |
| POST | `/auth/logout` | JWT | Invalidate the token |
| GET | `/categories` | No | List categories |
| GET | `/posts` | No | Published posts. Supports `?category=<slug>&search=<term>&page=2` |
| GET | `/posts/{id}` | No | One published post with comments |
| POST | `/posts` | JWT | Create a post |
| PUT / PATCH | `/posts/{id}` | JWT (owner) | Update a post |
| DELETE | `/posts/{id}` | JWT (owner) | Delete a post |
| POST | `/posts/{id}/comments` | JWT | Add a comment |
| DELETE | `/comments/{id}` | JWT (owner) | Delete a comment |

Send the token as a header: `Authorization: Bearer <token>`.

The exported Postman collection is in [`docs/api_collection.json`](docs/api_collection.json). It can be imported into Postman, Thunder Client or Bruno.

## Screenshots

### Website

| Home page | Single post |
| --- | --- |
| ![Home](screenshots/web_home.png) | ![Post](screenshots/web_post.png) |

### API tests (Thunder Client)

| Login returns a JWT (200) | Create post (201) |
| --- | --- |
| ![Login](screenshots/login_200.png) | ![Create](screenshots/post_create_201.png) |

| No token (401) | Validation error (422) |
| --- | --- |
| ![401](screenshots/post_create_401.png) | ![422](screenshots/post_create_422.png) |

| Editing another user's post (403) | Unknown post (404) |
| --- | --- |
| ![403](screenshots/post_update_403.png) | ![404](screenshots/post_404.png) |

## Project structure

```
app/
  Http/Controllers/Api/V1/   AuthController, PostController, CommentController, CategoryController
  Http/Controllers/Web/      AuthController, HomeController, PostController, CommentController
  Http/Requests/             Api/ and Web/ form requests
  Http/Resources/            API resources
  Models/                    User, Category, Post, Comment
  Policies/                  PostPolicy, CommentPolicy
database/                    migrations, factories, seeders
resources/views/             Blade templates (layouts, auth, posts, home)
routes/web.php               website routes
routes/api.php               JWT-protected API routes
docs/api_collection.json     Postman/Thunder Client collection
screenshots/                 website and API screenshots
```
