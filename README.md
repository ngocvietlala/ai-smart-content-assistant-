# AI Text Optimizer

A single-page Laravel app that optimizes raw text with AI. Paste any text and get:

1. **Corrected Spelling & Grammar** — mistakes fixed, meaning kept.
2. **Professional Tone** — the same content rewritten for business communication.

Results appear in two clean, responsive sections (Tailwind CSS), with a loading
spinner while the AI works. Output is returned in the **same language** as the input.

**Stack:** Laravel 11 · Tailwind CSS 3 + Vite · Alpine.js · OpenAI `gpt-4o-mini`

---

## Demo

**Result — two distinct sections:**

![Optimized result with corrected spelling and professional tone](public/images/demo-result.png)

**Loading state while the AI processes:**

![Loading spinner shown while processing](public/images/demo-loading.png)

**Error state (e.g. missing API key or network issue):**

![Friendly error message shown when processing fails](public/images/demo-error.png)

---

## Quick Start

> Prerequisites: **PHP 8.2+**, **Composer 2**, **Node.js 18+ / npm**, and an
> **OpenAI API key** ([get one here](https://platform.openai.com/api-keys)).

```bash
# 1. Install dependencies
composer install
npm install

# 2. Create the env file + app key
cp .env.example .env          # Windows PowerShell: Copy-Item .env.example .env
php artisan key:generate

# 3. Build the frontend assets
npm run build

# 4. Start the app
php artisan serve
```

Then **add your OpenAI key** to `.env`:

```env
OPENAI_API_KEY=sk-your-key-here
```

Open <http://127.0.0.1:8000> and start optimizing. Done. ✅

> **No database required.** Sessions, cache, and queue use file/sync drivers, so there's
> nothing to migrate — you just need PHP. `php artisan serve` runs it anywhere; no
> MySQL, no SQLite, no web server to configure.

### Develop with hot reload (optional)

Instead of `npm run build`, run Vite in watch mode in a second terminal:

```bash
npm run dev
```

---

## Running Tests

The test suite mocks the OpenAI API, so it runs **without an API key or any cost**:

```bash
php artisan test
```

Expected:

```text
PASS  Tests\Feature\TextOptimizerTest
✓ home page loads
✓ optimize returns both sections
✓ text is required
✓ text is limited to 8000 characters
```

Covered: the page loads, `/optimize` returns both sections, and input validation
(required + 8,000-char limit) works.

---

## How It Works

| Layer | File |
| --- | --- |
| Routes (`GET /`, `POST /optimize`) | `routes/web.php` |
| Controller | `app/Http/Controllers/TextOptimizerController.php` |
| OpenAI integration | `app/Services/TextOptimizer.php` |
| Single-page UI | `resources/views/optimizer.blade.php` |
| Blade UI components | `resources/views/components/` (`button`, `spinner`, `result-card`) |
| Alpine logic | `resources/js/components/optimizer.js` |

The page submits text via `fetch` (AJAX). The button is disabled and a spinner shows
while waiting. The controller makes **one** `gpt-4o-mini` call using OpenAI
**Structured Outputs** (a JSON schema), guaranteeing a `{ corrected, professional }`
response, then returns it as JSON for the two sections to render.

The `POST /optimize` route is rate-limited (`throttle:60,1` — 60 requests/min).

---

## Troubleshooting

| Problem | Fix |
| --- | --- |
| **"Could not process your text"** | Missing/invalid `OPENAI_API_KEY`, no API credit, or no network. Check `storage/logs/laravel.log`. |
| **Styles/buttons look unstyled** | Assets weren't built — run `npm run build` (or keep `npm run dev` running). |
| **419 / "Page Expired"** | Hard-refresh the page (the CSRF token is included in a `<meta>` tag). |
| **"Too many requests"** | You hit the 60/min rate limit — wait a moment. |
| **`cURL error 60: SSL certificate problem`** (common on Windows) | Your PHP has no CA bundle. Download [cacert.pem](https://curl.se/ca/cacert.pem) and add to `php.ini`: `curl.cainfo = "C:\path\to\cacert.pem"` and `openssl.cafile = "C:\path\to\cacert.pem"`, then restart. (Laragon ships one at `C:\laragon\etc\ssl\cacert.pem`.) |
| **`Port 8000 ... Failed to listen` / wrong page on :8000** | Another service (e.g. a VM) holds port 8000. Run `php artisan serve --port=8080` and open `http://127.0.0.1:8080`. |

---

## Notes

- Max input length is **8,000 characters** (validated server-side).
- One OpenAI request per submission returns both outputs, keeping latency and cost low.
