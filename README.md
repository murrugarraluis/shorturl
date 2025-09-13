<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="300" alt="Laravel Logo">
</p>

# 🚀 Laravel URL Shortener

A simple yet powerful **URL shortener** built with **Laravel 12, Vite, TailwindCSS, and Motion One**.

## Project Screenshot

<p align="center">
  <img src="screenshots/screen1.png" alt="Project Screenshot" width="600">
</p>
<p align="center">
  <img src="screenshots/screen2.png" alt="Project Screenshot" width="600">
</p>

## ✨ Features

- 🔗 Shorten long URLs into shareable links.
- 📱 Auto-generated **QR codes** (SVG & PNG).
- 🌓 **Dark/Light mode** with smooth emoji toggle animation.
- 🎬 **UI animations** powered by [Motion One](https://motion.dev/).
- ⏳ Link expiration with proper HTTP **410 Gone** response.
- 🚫 Unsafe URLs handled with custom exceptions.
- 📤 Share buttons for **WhatsApp** and **Telegram**.

## ⚡ Tech Stack

- [Laravel 12](https://laravel.com/)
- [Vite](https://vitejs.dev/)
- [TailwindCSS](https://tailwindcss.com/)
- [Motion One](https://motion.dev/)
- [Simple QrCode](https://github.com/SimpleSoftwareIO/simple-qrcode)

## Quick Start

```bash
# Install PHP dependencies
./vendor/bin/sail composer install

# Install Node.js dependencies
npm install
npm run dev

# Copy .env and generate key
cp .env.example .env
./vendor/bin/sail artisan key:generate

# Configure DB in .env, then migrate
./vendor/bin/sail artisan migrate

# Start environment
./vendor/bin/sail up -d
