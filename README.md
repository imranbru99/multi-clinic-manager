# Willowyard

Willowyard keeps Multi Clinic Manager on one screen so a healthcare team in Warsaw can see jobs, stock, and cash together.

![Dashboard of Willowyard](docs/screenshots/dashboard.svg)

Multi Clinic Manager is the healthcare desk Willowyard runs in Warsaw, Poland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in PLN. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowyard
- Admin at `/admin` with a dashboard that counts every book in PLN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0299`
- Three roles: owner, lead, and floor
- Sample rows that name Willowyard and are not the rows of another app
- Chat on the public site
- Poland profile: PLN, VAT 23%, timezone Europe/Warsaw, locale pl_PL, address 399 Nowy Swiat
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowyard uses Multi Clinic Manager to keep the day's work in Warsaw: the main record, the people who pay, the money in PLN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0299`

This copy is seeded for Poland (PLN, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowyard only.

## Books

### Multi Clinic Manager

Table `b0299_record`.

- **Chart** (`chart_no`, string)
- **Clinician** (`clinician_name`, string)
- **Fee** (`fee_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Multi Clinic Manager record 1 · Elena Costa Willowyard · Willowyard · 921.00
- Multi Clinic Manager record 2 · Jonas Moreau Willowyard · Willowyard · 945.00
- Multi Clinic Manager record 3 · Ines Costa Willowyard · Willowyard · 969.00
- Multi Clinic Manager record 4 · Hugo Moreau Willowyard · Willowyard · 993.00

### Accounts · Multi Clinic Manager

Table `b0299_party`.

- **Patient** (`patient_name`, string)
- **Chart** (`chart_no`, string)
- **Visits** (`visit_count`, int)
- **Balance** (`balance_due`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Window end** (`window_end`, datetime)

Sample rows already loaded:

- Multi Clinic Manager party 1 · Greta Costa Willowyard · Willowyard · 932.00
- Multi Clinic Manager party 2 · Luca Moreau Willowyard · Willowyard · 956.00
- Multi Clinic Manager party 3 · Freya Costa Willowyard · Willowyard · 980.00
- Multi Clinic Manager party 4 · Mateo Moreau Willowyard · Willowyard · 1004.00

### Money · Willowyard

Table `b0299_cash`.

- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)

Sample rows already loaded:

- Multi Clinic Manager cash 1 · Clara Costa Willowyard · Willowyard · 943.00
- Multi Clinic Manager cash 2 · Soren Moreau Willowyard · Willowyard · 967.00
- Multi Clinic Manager cash 3 · Petra Costa Willowyard · Willowyard · 991.00
- Multi Clinic Manager cash 4 · Nolan Moreau Willowyard · Willowyard · 1015.00

### Crew · Warsaw

Table `b0299_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)

Sample rows already loaded:

- Multi Clinic Manager crew 1 · Elena Costa Willowyard · Willowyard · 954.00
- Multi Clinic Manager crew 2 · Jonas Moreau Willowyard · Willowyard · 978.00
- Multi Clinic Manager crew 3 · Ines Costa Willowyard · Willowyard · 1002.00
- Multi Clinic Manager crew 4 · Hugo Moreau Willowyard · Willowyard · 1026.00

### Suppliers · Multi Clinic Manager

Table `b0299_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Quality ok** (`quality_ok`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Multi Clinic Manager supply 1 · Greta Costa Willowyard · Willowyard · 965.00
- Multi Clinic Manager supply 2 · Luca Moreau Willowyard · Willowyard · 989.00
- Multi Clinic Manager supply 3 · Freya Costa Willowyard · Willowyard · 1013.00
- Multi Clinic Manager supply 4 · Mateo Moreau Willowyard · Willowyard · 1037.00

### Diary · Willowyard

Table `b0299_diary`.

- **Location** (`location_name`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Multi Clinic Manager diary 1 · Clara Costa Willowyard · Willowyard · 976.00
- Multi Clinic Manager diary 2 · Soren Moreau Willowyard · Willowyard · 1000.00
- Multi Clinic Manager diary 3 · Petra Costa Willowyard · Willowyard · 1024.00
- Multi Clinic Manager diary 4 · Nolan Moreau Willowyard · Willowyard · 1048.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowyard Owner | admin@example.com | password | Every book, settings, and users |
| Elena Costa Willowyard | manager@multi-clinic-manager.test | password | Money, crew, and suppliers |
| Jonas Moreau Willowyard | staff@multi-clinic-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Clinic Manager**. The first sample already there is “Multi Clinic Manager record 1 · Elena Costa Willowyard · Willowyard”.
3. The lead checks **Money · Willowyard** and marks what was paid.
4. Crew changes go on **Crew · Warsaw**. Supplier changes go on **Suppliers · Multi Clinic Manager**.
5. The day closes with a line on **Diary · Willowyard**.
6. Settings is where the owner changes the logo, the Poland tax, or the PLN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowyard uses it for the desk assistant: draft a reply, summarize **Diary · Willowyard**, or turn a healthcare note into a customer message in the language of Poland.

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

Willowyard uses it when a PLN document has to print in the script Warsaw actually uses. An invoice prefix `WILL-0299`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Clinic Manager stay readable in the local script. A post, a knowledge article, or a record title from **Multi Clinic Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowyard in Warsaw
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this healthcare desk
- Print a Unicode PDF of a record in PLN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Poland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

