# Elmbarn

Open Elmbarn when the warehouse in Sydney needs Wholesale Order Manager handled beside payroll, vendors, and the week's cash.

![Dashboard of Elmbarn](docs/screenshots/dashboard.svg)

Wholesale Order Manager is the wholesale desk Elmbarn runs in Sydney, Australia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in AUD. Tax is seeded as GST at 10%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Elmbarn
- Admin at `/admin` with a dashboard that counts every book in AUD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `ELMB-0781`
- Three roles: owner, lead, and floor
- Sample rows that name Elmbarn and are not the rows of another app
- Chat on the public site
- Australia profile: AUD, GST 10%, timezone Australia/Sydney, locale en_AU, address 881 George Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Elmbarn uses Wholesale Order Manager to keep the day's work in Sydney: the main record, the people who pay, the money in AUD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `ELMB-0781`

This copy is seeded for Australia (AUD, GST 10%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Elmbarn only.

## Books

### Wholesale Order Manager

Table `b0781_record`.

- **Order number** (`order_no`, string)
- **Account** (`account_name`, string)
- **Priority** (`priority_band`, select)
- **Location** (`location_name`, string)
- **Window start** (`window_start`, datetime)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Wholesale Order Manager record 1 · Elena Berg Elmbarn · Elmbarn · 479.00
- Wholesale Order Manager record 2 · Jonas Rossi Elmbarn · Elmbarn · 503.00
- Wholesale Order Manager record 3 · Ines Berg Elmbarn · Elmbarn · 527.00
- Wholesale Order Manager record 4 · Hugo Rossi Elmbarn · Elmbarn · 551.00

### Accounts · Wholesale Order Manager

Table `b0781_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **Amount** (`money_amount`, decimal)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Wholesale Order Manager party 1 · Greta Berg Elmbarn · Elmbarn · 490.00
- Wholesale Order Manager party 2 · Luca Rossi Elmbarn · Elmbarn · 514.00
- Wholesale Order Manager party 3 · Freya Berg Elmbarn · Elmbarn · 538.00
- Wholesale Order Manager party 4 · Mateo Rossi Elmbarn · Elmbarn · 562.00

### Money · Elmbarn

Table `b0781_cash`.

- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Wholesale Order Manager cash 1 · Clara Berg Elmbarn · Elmbarn · 501.00
- Wholesale Order Manager cash 2 · Soren Rossi Elmbarn · Elmbarn · 525.00
- Wholesale Order Manager cash 3 · Petra Berg Elmbarn · Elmbarn · 549.00
- Wholesale Order Manager cash 4 · Nolan Rossi Elmbarn · Elmbarn · 573.00

### Crew · Sydney

Table `b0781_crew`.

- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)

Sample rows already loaded:

- Wholesale Order Manager crew 1 · Elena Berg Elmbarn · Elmbarn · 512.00
- Wholesale Order Manager crew 2 · Jonas Rossi Elmbarn · Elmbarn · 536.00
- Wholesale Order Manager crew 3 · Ines Berg Elmbarn · Elmbarn · 560.00
- Wholesale Order Manager crew 4 · Hugo Rossi Elmbarn · Elmbarn · 584.00

### Suppliers · Wholesale Order Manager

Table `b0781_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Wholesale Order Manager supply 1 · Greta Berg Elmbarn · Elmbarn · 523.00
- Wholesale Order Manager supply 2 · Luca Rossi Elmbarn · Elmbarn · 547.00
- Wholesale Order Manager supply 3 · Freya Berg Elmbarn · Elmbarn · 571.00
- Wholesale Order Manager supply 4 · Mateo Rossi Elmbarn · Elmbarn · 595.00

### Diary · Elmbarn

Table `b0781_diary`.

- **Next step** (`next_step`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Wholesale Order Manager diary 1 · Clara Berg Elmbarn · Elmbarn · 534.00
- Wholesale Order Manager diary 2 · Soren Rossi Elmbarn · Elmbarn · 558.00
- Wholesale Order Manager diary 3 · Petra Berg Elmbarn · Elmbarn · 582.00
- Wholesale Order Manager diary 4 · Nolan Rossi Elmbarn · Elmbarn · 606.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Elmbarn Owner | admin@example.com | password | Every book, settings, and users |
| Elena Berg Elmbarn | manager@wholesale-order-manager.test | password | Money, crew, and suppliers |
| Jonas Rossi Elmbarn | staff@wholesale-order-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Order Manager**. The first sample already there is “Wholesale Order Manager record 1 · Elena Berg Elmbarn · Elmbarn”.
3. The lead checks **Money · Elmbarn** and marks what was paid.
4. Crew changes go on **Crew · Sydney**. Supplier changes go on **Suppliers · Wholesale Order Manager**.
5. The day closes with a line on **Diary · Elmbarn**.
6. Settings is where the owner changes the logo, the Australia tax, or the AUD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Elmbarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Elmbarn uses it for the desk assistant: draft a reply, summarize **Diary · Elmbarn**, or turn a wholesale note into a customer message in the language of Australia.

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

Elmbarn uses it when a AUD document has to print in the script Sydney actually uses. An invoice prefix `ELMB-0781`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Order Manager stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Order Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Elmbarn in Sydney
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in AUD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Australia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

