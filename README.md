# AI Builds My Website

A Laravel app that turns a business owner's inputs into a ready-to-publish website.

A business owner shares their business name and city, social media links, a Google Business listing, and files (PDF price list, photos). The app reads the files, uses Gemini AI to generate a website, lets the user edit and regenerate sections, and publishes it to a public URL. All data is saved in MySQL.

## Golden Rule
Never invent facts. If a fact is missing, it is left blank and listed as "Needs your input".

## Features
- Business input form (name, city, Google Business link, Instagram, Facebook, website, file uploads)
- PDF text extraction
- Gemini AI website generation (hero, about, services, pricing, contact)
- Edit a section by hand (saved as a new version)
- Regenerate a single section with AI
- Publish to a public URL at `/sites/{slug}`
- MySQL storage: businesses, sources, website_sections, conflicts

## Tech
- Laravel 12, PHP 8.2
- MySQL
- Gemini API (gemini-3.8-flash)
- Blade + Tailwind CSS

## Setup
1. `composer install`
2. Copy `.env.example` to `.env` and fill in your database and `GEMINI_API_KEY`
3. `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan storage:link`
6. `php artisan serve`

## Demo businesses
- Ganesh Saloon, Sangli
- Khadilkar Agency