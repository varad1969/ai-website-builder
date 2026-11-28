# Decisions

## Key choices
- **Laravel + MySQL:** the assignment asked for Laravel and MySQL, so the whole app uses them.
- **Blade + Tailwind via CDN:** used instead of React to save time and keep the frontend simple.
- **Gemini (gemini-3.8-flash):** free Gemini API key, called directly from Laravel with HTTP. The model was changed from gemini-2.5-flash because Google said it is no longer available to new users.
- **Golden Rule enforced in the prompt:** the AI prompt says to use only the provided facts, never invent phone, price, address, or hours, and to list missing facts. Missing facts are shown as "Needs your input".
- **Sections stored as JSON with versions:** each website section is a row in `website_sections` with a version number, so edits and regenerations save a new version instead of overwriting silently.
- **API key only in `.env`:** the Gemini key is read from `env('GEMINI_API_KEY')` and never appears in code, README, or the repo. `.env` is gitignored.
- **Fallbacks for blocked sources:** if a social site blocks scraping, the source is saved as-is and the user is asked to paste the information instead of the app inventing it.

## What I cut
- **Web search ingestion:** not built yet — the generator currently uses PDF text, the Google Business link, and social links from the form.
- **Conflicts UI:** the `conflicts` table exists, but there is no screen yet to show and resolve disagreeing sources.
- **Same-name disambiguation screen:** the slug is name + city, but there is no screen yet to pick between two businesses with the same name.

## What's next
- Web search (top results saved as sources) and a conflicts box where the user picks the correct value.
- Same-name disambiguation screen.
- Photo gallery section using uploaded photos.