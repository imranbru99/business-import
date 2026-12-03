# Swiftwest

Swiftwest's Business Import is the local business record: a customer, a job, a price, and the person who did the work.

![Dashboard of Swiftwest](docs/screenshots/dashboard.svg)

Business Import is the local business desk Swiftwest runs in Sao Paulo, Brazil. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in BRL. Tax is seeded as ICMS at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Swiftwest
- Admin at `/admin` with a dashboard that counts every book in BRL
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SWIF-0975`
- Three roles: owner, lead, and floor
- Sample rows that name Swiftwest and are not the rows of another app
- Chat on the public site
- Brazil profile: BRL, ICMS 18%, timezone America/Sao_Paulo, locale pt_BR, address 1075 Avenida Paulista
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Swiftwest uses Business Import to keep the day's work in Sao Paulo: the main record, the people who pay, the money in BRL, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, ICMS, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SWIF-0975`

This copy is seeded for Brazil (BRL, ICMS 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Swiftwest only.

## Books

### Business Import

Table `b0975_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Owner** (`owner_name`, string)
- **Handler** (`handler_name`, string)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Business Import record 1 · Mateo Duarte Swiftwest · Swiftwest · 4165.00
- Business Import record 2 · Sofia Cunha Swiftwest · Swiftwest · 4189.00
- Business Import record 3 · Camila Duarte Swiftwest · Swiftwest · 4213.00
- Business Import record 4 · Andre Cunha Swiftwest · Swiftwest · 4237.00

### Accounts · Business Import

Table `b0975_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Quantity** (`quantity_count`, int)
- **Amount** (`money_amount`, decimal)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Business Import party 1 · Lucia Duarte Swiftwest · Swiftwest · 4176.00
- Business Import party 2 · Diego Cunha Swiftwest · Swiftwest · 4200.00
- Business Import party 3 · Valentina Duarte Swiftwest · Swiftwest · 4224.00
- Business Import party 4 · Noah Cunha Swiftwest · Swiftwest · 4248.00

### Money · Swiftwest

Table `b0975_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Chase on** (`chase_on`, date)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Business Import cash 1 · Isabella Duarte Swiftwest · Swiftwest · 4187.00
- Business Import cash 2 · Leo Cunha Swiftwest · Swiftwest · 4211.00
- Business Import cash 3 · Maya Duarte Swiftwest · Swiftwest · 4235.00
- Business Import cash 4 · Owen Cunha Swiftwest · Swiftwest · 4259.00

### Crew · Sao Paulo

Table `b0975_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Business Import crew 1 · Mateo Duarte Swiftwest · Swiftwest · 4198.00
- Business Import crew 2 · Sofia Cunha Swiftwest · Swiftwest · 4222.00
- Business Import crew 3 · Camila Duarte Swiftwest · Swiftwest · 4246.00
- Business Import crew 4 · Andre Cunha Swiftwest · Swiftwest · 4270.00

### Suppliers · Business Import

Table `b0975_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)

Sample rows already loaded:

- Business Import supply 1 · Lucia Duarte Swiftwest · Swiftwest · 4209.00
- Business Import supply 2 · Diego Cunha Swiftwest · Swiftwest · 4233.00
- Business Import supply 3 · Valentina Duarte Swiftwest · Swiftwest · 4257.00
- Business Import supply 4 · Noah Cunha Swiftwest · Swiftwest · 4281.00

### Diary · Swiftwest

Table `b0975_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Owner** (`owner_name`, string)
- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Import diary 1 · Isabella Duarte Swiftwest · Swiftwest · 4220.00
- Business Import diary 2 · Leo Cunha Swiftwest · Swiftwest · 4244.00
- Business Import diary 3 · Maya Duarte Swiftwest · Swiftwest · 4268.00
- Business Import diary 4 · Owen Cunha Swiftwest · Swiftwest · 4292.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Swiftwest Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Swiftwest | manager@business-import.test | password | Money, crew, and suppliers |
| Sofia Cunha Swiftwest | staff@business-import.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Import**. The first sample already there is “Business Import record 1 · Mateo Duarte Swiftwest · Swiftwest”.
3. The lead checks **Money · Swiftwest** and marks what was paid.
4. Crew changes go on **Crew · Sao Paulo**. Supplier changes go on **Suppliers · Business Import**.
5. The day closes with a line on **Diary · Swiftwest**.
6. Settings is where the owner changes the logo, the Brazil tax, or the BRL label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Swiftwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Swiftwest uses it for the desk assistant: draft a reply, summarize **Diary · Swiftwest**, or turn a local business note into a customer message in the language of Brazil.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Swiftwest uses it when a BRL document has to print in the script Sao Paulo actually uses. An invoice prefix `SWIF-0975`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Import stay readable in the local script. A post, a knowledge article, or a record title from **Business Import** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Swiftwest in Sao Paulo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in BRL
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Brazil and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

