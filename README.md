# Harborpoint

Cairo is where Harborpoint put Retail Chain Extra. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Harborpoint](docs/screenshots/dashboard.svg)

Retail Chain Extra is the local business desk Harborpoint runs in Cairo, Egypt. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EGP. Tax is seeded as VAT at 14%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborpoint
- Admin at `/admin` with a dashboard that counts every book in EGP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0902`
- Three roles: owner, lead, and floor
- Sample rows that name Harborpoint and are not the rows of another app
- Chat on the public site
- Egypt profile: EGP, VAT 14%, timezone Africa/Cairo, locale ar_EG, address 1002 Talaat Harb
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborpoint uses Retail Chain Extra to keep the day's work in Cairo: the main record, the people who pay, the money in EGP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0902`

This copy is seeded for Egypt (EGP, VAT 14%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborpoint only.

## Books

### Retail Chain Extra

Table `b0902_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Charge** (`charge_amt`, decimal)
- **Opened** (`opened_on`, date)
- **Location** (`location_name`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Chain Extra record 1 · Omar Farouk Harborpoint · Harborpoint · 2778.00
- Retail Chain Extra record 2 · Layla Rahal Harborpoint · Harborpoint · 2802.00
- Retail Chain Extra record 3 · Hassan Farouk Harborpoint · Harborpoint · 2826.00
- Retail Chain Extra record 4 · Yara Rahal Harborpoint · Harborpoint · 2850.00

### Accounts · Retail Chain Extra

Table `b0902_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Account note** (`account_note`, text)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Retail Chain Extra party 1 · Karim Farouk Harborpoint · Harborpoint · 2789.00
- Retail Chain Extra party 2 · Hiba Rahal Harborpoint · Harborpoint · 2813.00
- Retail Chain Extra party 3 · Samir Farouk Harborpoint · Harborpoint · 2837.00
- Retail Chain Extra party 4 · Dina Rahal Harborpoint · Harborpoint · 2861.00

### Money · Harborpoint

Table `b0902_cash`.

- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Money note** (`money_note`, text)
- **Tax** (`tax_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)

Sample rows already loaded:

- Retail Chain Extra cash 1 · Rashid Farouk Harborpoint · Harborpoint · 2800.00
- Retail Chain Extra cash 2 · Salma Rahal Harborpoint · Harborpoint · 2824.00
- Retail Chain Extra cash 3 · Farid Farouk Harborpoint · Harborpoint · 2848.00
- Retail Chain Extra cash 4 · Amira Rahal Harborpoint · Harborpoint · 2872.00

### Crew · Cairo

Table `b0902_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Retail Chain Extra crew 1 · Omar Farouk Harborpoint · Harborpoint · 2811.00
- Retail Chain Extra crew 2 · Layla Rahal Harborpoint · Harborpoint · 2835.00
- Retail Chain Extra crew 3 · Hassan Farouk Harborpoint · Harborpoint · 2859.00
- Retail Chain Extra crew 4 · Yara Rahal Harborpoint · Harborpoint · 2883.00

### Suppliers · Retail Chain Extra

Table `b0902_supply`.

- **Ships from** (`warehouse_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Retail Chain Extra supply 1 · Karim Farouk Harborpoint · Harborpoint · 2822.00
- Retail Chain Extra supply 2 · Hiba Rahal Harborpoint · Harborpoint · 2846.00
- Retail Chain Extra supply 3 · Samir Farouk Harborpoint · Harborpoint · 2870.00
- Retail Chain Extra supply 4 · Dina Rahal Harborpoint · Harborpoint · 2894.00

### Diary · Harborpoint

Table `b0902_diary`.

- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **What happened** (`entry_body`, text)

Sample rows already loaded:

- Retail Chain Extra diary 1 · Rashid Farouk Harborpoint · Harborpoint · 2833.00
- Retail Chain Extra diary 2 · Salma Rahal Harborpoint · Harborpoint · 2857.00
- Retail Chain Extra diary 3 · Farid Farouk Harborpoint · Harborpoint · 2881.00
- Retail Chain Extra diary 4 · Amira Rahal Harborpoint · Harborpoint · 2905.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborpoint Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Harborpoint | manager@retail-chain-extra.test | password | Money, crew, and suppliers |
| Layla Rahal Harborpoint | staff@retail-chain-extra.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Retail Chain Extra**. The first sample already there is “Retail Chain Extra record 1 · Omar Farouk Harborpoint · Harborpoint”.
3. The lead checks **Money · Harborpoint** and marks what was paid.
4. Crew changes go on **Crew · Cairo**. Supplier changes go on **Suppliers · Retail Chain Extra**.
5. The day closes with a line on **Diary · Harborpoint**.
6. Settings is where the owner changes the logo, the Egypt tax, or the EGP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborpoint uses it for the desk assistant: draft a reply, summarize **Diary · Harborpoint**, or turn a local business note into a customer message in the language of Egypt.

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

Harborpoint uses it when a EGP document has to print in the script Cairo actually uses. An invoice prefix `HARB-0902`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Retail Chain Extra stay readable in the local script. A post, a knowledge article, or a record title from **Retail Chain Extra** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborpoint in Cairo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in EGP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Egypt and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

