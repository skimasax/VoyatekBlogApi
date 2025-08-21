A simple RESTful API built with Laravel 10 to manage blogs, posts, likes, and comments.
The API includes token-based authentication middleware (X-API-TOKEN: vg@123) and allows viewers to interact with posts.

Features Include:
        View All Blogs
        Create Blog
        Show Blog
        Update Blog
        Delete Blog
        View All Posts
        Create Post
        Show Post
        Update Post
        Delete Post
        Like Post
        Comment on Post

Steps to Get started
1. Clone the Repository
2. run composer install
3. Copy .env.example → .env
4. php artisan key:generate
5. php artisan migrate 
6. php artisan db:seed 
7. php artisan serve

Baseurl: {{url}}/api/{{endpoint}}

