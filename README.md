# School Supplies Inventory

A Laravel 13 inventory system for school supplies (IT 373, 3A).

## Features
- Add, view, edit and delete items
- Form validation
- Search by name and filter by category
- Low stock labels and stock summary
- Pagination

## Setup
1. composer install
2. copy .env.example .env
3. php artisan key:generate
4. php artisan migrate --seed
5. php artisan serve