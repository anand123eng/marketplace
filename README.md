# LocalBazaar

A small OLX-style marketplace built with Laravel, PHP and MySQL.

## Features
Register, log in, log out; add, edit and delete your own listings; browse by category, city, or both; listing detail page.

## Setup
1. `composer install`
2. Copy `.env.example` to `.env` and set DB_CONNECTION=mysql, DB_DATABASE=marketplace, DB_USERNAME=root, DB_PASSWORD=
3. `php artisan key:generate`
4. Create a MySQL database named `marketplace`
5. `php artisan migrate --seed`
6. `php artisan serve --port=8050` and open http://127.0.0.1:8050

## Limitations
No image upload, password reset, email verification or chat. Country, state, city and area are typed by the user.

## AI tools used
Claude (Anthropic) helped generate the code and setup steps.

## My own decisions and understanding
I used a simple Laravel login controller instead of Breeze, so Node.js is not needed.
Each listing belongs to a user and a subcategory, and only its owner can edit or delete it.
During setup I fixed a disabled PHP zip extension, commented-out database settings,
a server showing another project's database, and a pagination view error, with AI help.

Test login (after importing database/marketplace.sql): test@example.com / Test@12345
