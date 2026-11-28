# Decisions

## Key choices

- **Laravel + MySQL** — as required by the assignment.
- **Blade + Tailwind via CDN** — instead of React, to save time and keep the whole app in one Laravel project.
- **AI: Groq, not Gemini** — the assignment suggested Gemini, and the app was first built on Gemini (gemini-3.8-flash). On 2026-11-28 Gemini returned 503 overload on every model all day, even with a fresh key, so generation was switched to Groq's free tier (openai/gpt-oss-20b, fallback llama-3.1-8b-instant) using its OpenAI-compatible API. Same strict prompt, same JSON output. The switch is in `app/Services/WebsiteGeneratorService.php`.
- **Golden Rule enforced in the prompt** — the AI is told to use only the given facts, never invent phone / price / address / hours, leave missing facts blank, and list them in `missing_facts`. The preview page shows those as "Needs your input".
- **Sections stored as JSON with versions** — each section is a row in `website_sections` with `content` (JSON) and `version`. Editing or regenerating a section bumps its version, so changes are visible and traceable.
- **API key only in `.env`** — read via `env('GROQ_API_KEY')`, never hardcoded in code, README, or the repo. `.env` is gitignored. A key was once hardcoded in `config/services.php` by mistake — GitHub push protection caught it, and it was fixed before pushing.
- **Blocked-source fallback** — a source that cannot be read is saved as-is with status `failed`, and the user is asked to paste the information instead of the app failing.
- **Hosting: Render (free Docker) + Railway MySQL** — free tier, Docker image from the repo's Dockerfile, migrations run on deploy.

## What I cut

- **Web search ingestion** — not built. The generator uses PDF text, the Google Business link, and the social links from the form. A web search step would add facts, but was cut for time.
- **Conflicts UI** — the `conflicts` table exists (field, value_a, value_b, source_a, source_b, resolved_value, status), but there is no UI to show or resolve disagreements between sources yet.
- **Same-name disambiguation screen** — not built. Businesses with the same name in the same city are kept apart only by the unique slug (name + city). A proper disambiguation screen would ask the user to pick the right one.
- **Photo gallery section** — uploaded photos are stored as sources, but there is no gallery section on the public site yet.

## What's next

- Web search + a conflicts box on the preview page, asking the user to pick the right value when sources disagree.
- Same-name disambiguation screen at creation time.
- Photo gallery section using the uploaded photos.
- Richer public-site design (themes, colours, layout options).