# MoMo Truck | License Management Server

This is the central licensing authority for the MoMo Truck fleet management ecosystem. It manages users, subscriptions, and cryptographic security for client applications.

## 🚀 Quick Start

1.  **Configure `.env`**: Set your MySQL database credentials.
2.  **Generate Keys**: `php artisan key:generate && php artisan license:generate-keys`
3.  **Seed Data**: `php artisan migrate:fresh --seed`
4.  **Serve**: `php artisan serve`

## 📖 Full Documentation
For a detailed guide on **Architecture, Database Schema, API Reference**, and **Troubleshooting**, please refer to the primary documentation:
👉 **[DOCUMENTATION.md](./DOCUMENTATION.md)**

## 🔐 Credentials (Demo)
- **Admin**: `admin@momotruck.com` / `admin123`
- **User**: `user@momotruck.com` / `user123`
- **OTP**: Check `storage/logs/laravel.log` in development.

## 🛠️ Tech Stack
- **Framework**: Laravel 12
- **Database**: MySQL (Default)
- **Security**: RSA-4096 / OpenSSL
- **Payments**: Razorpay & Paytm (with Mock Simulation)
