# Laravel E-commerce Store

![Laravel Logo](https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg)

## Introduction
This is a full Laravel-based E-commerce platform for selling elegant men’s products such as clothes, watches, perfumes, and sportswear.

## Features
- Authentication with email verification for all roles (Owner/Admin created from dashboard, Seller/User via register page).
- Role-based permissions and profile management (profile picture, personal info, messages, account deletion, role switching).
- Sellers can create categories and products with full control (price, quantity, description).
- Cart & Checkout system with update, delete, and order placement.
- Orders management: users place orders → admins/owner review, confirm, or mark as completed.
- Contact Us form for users to send messages to the team, managed in dashboard.
- News system: sellers can create and publish articles; visible to other registered users.
- Password reset functionality via email link.
- Dashboard for Owner/Admin to view and manage all orders, products, categories, messages, and statistics.
- Owner profile includes ability to add personal info (social media links, photo, etc.) displayed on the site.

## Tech Stack
- Laravel 12 (PHP Framework)
- PHP
- MySQL
- Bootstrap
- JavaScript

## Local Setup Instructions
```bash
git clone https://github.com/username/ecommerce.git
cd ecommerce
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Online Demo
[Placeholder for Online Demo link]

## Screenshots
[Add screenshots section if found in the project]
