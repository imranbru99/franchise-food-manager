# Kindreddesk

Addis Ababa is where Kindreddesk put Franchise Food Manager. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Kindreddesk](docs/screenshots/dashboard.svg)

Franchise Food Manager is the restaurant desk Kindreddesk runs in Addis Ababa, Ethiopia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ETB. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Kindreddesk
- Admin at `/admin` with a dashboard that counts every book in ETB
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `KIND-0126`
- Three roles: owner, lead, and floor
- Sample rows that name Kindreddesk and are not the rows of another app
- Chat on the public site
- Ethiopia profile: ETB, VAT 15%, timezone Africa/Addis_Ababa, locale en_ET, address 226 Bole Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Kindreddesk uses Franchise Food Manager to keep the day's work in Addis Ababa: the main record, the people who pay, the money in ETB, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `KIND-0126`

This copy is seeded for Ethiopia (ETB, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Kindreddesk only.

## Books

### Franchise Food Manager

Table `b0126_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Franchise Food Manager record 1 · Amara Mwangi Kindreddesk · Kindreddesk · 2434.00
- Franchise Food Manager record 2 · Chika Okeke Kindreddesk · Kindreddesk · 2458.00
- Franchise Food Manager record 3 · Kwame Mwangi Kindreddesk · Kindreddesk · 2482.00
- Franchise Food Manager record 4 · Amina Okeke Kindreddesk · Kindreddesk · 2506.00

### Accounts · Franchise Food Manager

Table `b0126_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Account** (`account_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)

Sample rows already loaded:

- Franchise Food Manager party 1 · Jelani Mwangi Kindreddesk · Kindreddesk · 2445.00
- Franchise Food Manager party 2 · Zuri Okeke Kindreddesk · Kindreddesk · 2469.00
- Franchise Food Manager party 3 · Kofi Mwangi Kindreddesk · Kindreddesk · 2493.00
- Franchise Food Manager party 4 · Ayo Okeke Kindreddesk · Kindreddesk · 2517.00

### Money · Kindreddesk

Table `b0126_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Receipt sent** (`receipt_sent`, bool)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Franchise Food Manager cash 1 · Imani Mwangi Kindreddesk · Kindreddesk · 2456.00
- Franchise Food Manager cash 2 · Thabo Okeke Kindreddesk · Kindreddesk · 2480.00
- Franchise Food Manager cash 3 · Nia Mwangi Kindreddesk · Kindreddesk · 2504.00
- Franchise Food Manager cash 4 · Sefu Okeke Kindreddesk · Kindreddesk · 2528.00

### Crew · Addis Ababa

Table `b0126_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Franchise Food Manager crew 1 · Amara Mwangi Kindreddesk · Kindreddesk · 2467.00
- Franchise Food Manager crew 2 · Chika Okeke Kindreddesk · Kindreddesk · 2491.00
- Franchise Food Manager crew 3 · Kwame Mwangi Kindreddesk · Kindreddesk · 2515.00
- Franchise Food Manager crew 4 · Amina Okeke Kindreddesk · Kindreddesk · 2539.00

### Suppliers · Franchise Food Manager

Table `b0126_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Franchise Food Manager supply 1 · Jelani Mwangi Kindreddesk · Kindreddesk · 2478.00
- Franchise Food Manager supply 2 · Zuri Okeke Kindreddesk · Kindreddesk · 2502.00
- Franchise Food Manager supply 3 · Kofi Mwangi Kindreddesk · Kindreddesk · 2526.00
- Franchise Food Manager supply 4 · Ayo Okeke Kindreddesk · Kindreddesk · 2550.00

### Diary · Kindreddesk

Table `b0126_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Franchise Food Manager diary 1 · Imani Mwangi Kindreddesk · Kindreddesk · 2489.00
- Franchise Food Manager diary 2 · Thabo Okeke Kindreddesk · Kindreddesk · 2513.00
- Franchise Food Manager diary 3 · Nia Mwangi Kindreddesk · Kindreddesk · 2537.00
- Franchise Food Manager diary 4 · Sefu Okeke Kindreddesk · Kindreddesk · 2561.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Kindreddesk Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mwangi Kindreddesk | manager@franchise-food-manager.test | password | Money, crew, and suppliers |
| Chika Okeke Kindreddesk | staff@franchise-food-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Franchise Food Manager**. The first sample already there is “Franchise Food Manager record 1 · Amara Mwangi Kindreddesk · Kindreddesk”.
3. The lead checks **Money · Kindreddesk** and marks what was paid.
4. Crew changes go on **Crew · Addis Ababa**. Supplier changes go on **Suppliers · Franchise Food Manager**.
5. The day closes with a line on **Diary · Kindreddesk**.
6. Settings is where the owner changes the logo, the Ethiopia tax, or the ETB label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Kindreddesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Kindreddesk uses it for the desk assistant: draft a reply, summarize **Diary · Kindreddesk**, or turn a restaurant note into a customer message in the language of Ethiopia.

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

Kindreddesk uses it when a ETB document has to print in the script Addis Ababa actually uses. An invoice prefix `KIND-0126`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Franchise Food Manager stay readable in the local script. A post, a knowledge article, or a record title from **Franchise Food Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Kindreddesk in Addis Ababa
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in ETB
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ethiopia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

