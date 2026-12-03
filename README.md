# Summithouse

For manufacturing in Oslo, Summithouse uses Production Scheduler instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Summithouse](docs/screenshots/dashboard.svg)

Production Scheduler is the manufacturing desk Summithouse runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Summithouse
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SUMM-0160`
- Three roles: owner, lead, and floor
- Sample rows that name Summithouse and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 260 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Summithouse uses Production Scheduler to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SUMM-0160`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Summithouse only.

## Books

### Production Scheduler

Table `b0160_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Unit cost** (`unit_cost`, decimal)
- **Location** (`location_name`, string)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Production Scheduler record 1 · Elena Horvat Summithouse · Summithouse · 3080.00
- Production Scheduler record 2 · Jonas Silva Summithouse · Summithouse · 3104.00
- Production Scheduler record 3 · Ines Horvat Summithouse · Summithouse · 3128.00
- Production Scheduler record 4 · Hugo Silva Summithouse · Summithouse · 3152.00

### Accounts · Production Scheduler

Table `b0160_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Production Scheduler party 1 · Greta Horvat Summithouse · Summithouse · 3091.00
- Production Scheduler party 2 · Luca Silva Summithouse · Summithouse · 3115.00
- Production Scheduler party 3 · Freya Horvat Summithouse · Summithouse · 3139.00
- Production Scheduler party 4 · Mateo Silva Summithouse · Summithouse · 3163.00

### Money · Summithouse

Table `b0160_cash`.

- **Money record** (`money_title`, string)
- **Money state** (`money_state`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Production Scheduler cash 1 · Clara Horvat Summithouse · Summithouse · 3102.00
- Production Scheduler cash 2 · Soren Silva Summithouse · Summithouse · 3126.00
- Production Scheduler cash 3 · Petra Horvat Summithouse · Summithouse · 3150.00
- Production Scheduler cash 4 · Nolan Silva Summithouse · Summithouse · 3174.00

### Crew · Oslo

Table `b0160_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Production Scheduler crew 1 · Elena Horvat Summithouse · Summithouse · 3113.00
- Production Scheduler crew 2 · Jonas Silva Summithouse · Summithouse · 3137.00
- Production Scheduler crew 3 · Ines Horvat Summithouse · Summithouse · 3161.00
- Production Scheduler crew 4 · Hugo Silva Summithouse · Summithouse · 3185.00

### Suppliers · Production Scheduler

Table `b0160_supply`.

- **Item** (`item_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Quality ok** (`quality_ok`, bool)

Sample rows already loaded:

- Production Scheduler supply 1 · Greta Horvat Summithouse · Summithouse · 3124.00
- Production Scheduler supply 2 · Luca Silva Summithouse · Summithouse · 3148.00
- Production Scheduler supply 3 · Freya Horvat Summithouse · Summithouse · 3172.00
- Production Scheduler supply 4 · Mateo Silva Summithouse · Summithouse · 3196.00

### Diary · Summithouse

Table `b0160_diary`.

- **Location** (`location_name`, string)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Happened** (`happened_on`, date)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Production Scheduler diary 1 · Clara Horvat Summithouse · Summithouse · 3135.00
- Production Scheduler diary 2 · Soren Silva Summithouse · Summithouse · 3159.00
- Production Scheduler diary 3 · Petra Horvat Summithouse · Summithouse · 3183.00
- Production Scheduler diary 4 · Nolan Silva Summithouse · Summithouse · 3207.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Summithouse Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Summithouse | manager@production-scheduler.test | password | Money, crew, and suppliers |
| Jonas Silva Summithouse | staff@production-scheduler.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Production Scheduler**. The first sample already there is “Production Scheduler record 1 · Elena Horvat Summithouse · Summithouse”.
3. The lead checks **Money · Summithouse** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Production Scheduler**.
5. The day closes with a line on **Diary · Summithouse**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Summithouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Summithouse uses it for the desk assistant: draft a reply, summarize **Diary · Summithouse**, or turn a manufacturing note into a customer message in the language of Norway.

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

Summithouse uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `SUMM-0160`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Production Scheduler stay readable in the local script. A post, a knowledge article, or a record title from **Production Scheduler** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Summithouse in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

