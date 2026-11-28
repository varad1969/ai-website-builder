# AI Builds My Website

A Laravel app that turns what a business owner shares — name, city, social links, Google Business listing, PDF / price list / photos — into a ready-to-publish website using AI.

## Golden Rule

Never invent facts. If a fact is missing, the site leaves it blank and lists it under "Needs your input" instead of guessing a phone number, price, address, or opening hours.

## Features

- Business input form: name, city, Google Business link, Instagram, Facebook, website, file uploads (PDF, price list, photos)
- PDF reading with Smalot PdfParser — extracted text is fed to the AI as facts
- AI generation with Groq (openai/gpt-oss-20b, fallback llama-3.1-8b-instant) — strict prompt, returns only valid JSON
- 5 sections per website: Hero, About, Services, Pricing, Contact
- Edit any section (version goes up), regenerate any single section
- Publish to a public URL: `/sites/{slug}`
- Missing facts are shown to the user instead of being invented
- All data saved in MySQL: businesses, sources, website_sections, conflicts

## Tech

Laravel 12 / PHP 8.2 / MySQL / Groq (openai/gpt-oss-20b, fallback llama-3.1-8b-instant) / Blade + Tailwind via CDN

## Setup

1. Clone the repo
2. `composer install`
3. Copy `.env.example` to `.env` and fill in your values:
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `GROQ_API_KEY` — get a free key at https://console.groq.com
   - `APP_KEY` — run `php artisan key:generate`
4. `php artisan migrate`
5. `php artisan storage:link`
6. `php artisan serve`
7. Open http://localhost:8000

Live demo: https://ai-website-builder-5upt.onrender.com

## Demo businesses

- Khadilkar Agency, Sangli — https://ai-website-builder-5upt.onrender.com/sites/khadilkar-agency-sangli
- Ganesh Saloon, Sangli — https://ai-website-builder-5upt.onrender.com/sites/ganesh-saloon-sangli
- Domino's Pizza, Sangli — https://ai-website-builder-5upt.onrender.com/sites/dominos-pizza-sangli

## Environment variables

See `.env.example` for the full list. Real keys and passwords live only in `.env` (local) and in the hosting dashboard (production) — never in the repo.