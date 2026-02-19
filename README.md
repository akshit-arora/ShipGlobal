<p align="center">
  <h1 align="center">🚀 ShipGlobal</h1>
  <p align="center">
    <strong>Write release notes once. Ship them worldwide.</strong>
  </p>
  <p align="center">
    A lean, self-hosted, polyglot Release Notes manager for modern software teams.
  </p>
  <p align="center">
    <a href="#"><img src="https://img.shields.io/badge/license-MIT-blue.svg" alt="MIT License" /></a>
    <a href="#"><img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12" /></a>
    <a href="#"><img src="https://img.shields.io/badge/React-19-61DAFB?logo=react&logoColor=black" alt="React 19" /></a>
    <a href="#"><img src="https://img.shields.io/badge/Inertia.js-v2-6C47FF" alt="Inertia.js v2" /></a>
    <a href="#"><img src="https://img.shields.io/badge/Tailwind_CSS-v4-38BDF8?logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" /></a>
    <a href="#"><img src="https://img.shields.io/badge/PostgreSQL-16-336791?logo=postgresql&logoColor=white" alt="PostgreSQL" /></a>
  </p>
</p>

---

![ShipGlobal Dashboard](./docs/dashboard.png)

---

## 🤔 The Problem

Shipping release notes in a single language is easy. Shipping them in **10+ languages** is a nightmare:

- **Manual translation** is slow, expensive, and doesn't scale.
- Engineering teams waste hours coordinating with translators instead of building product.
- Stale or missing translations erode trust with international users.
- Third-party localization SaaS platforms charge **per-word markups** on top of the underlying AI cost.

## ✅ The Solution

**ShipGlobal** eliminates the bottleneck entirely. Write your release notes **once** in English, hit publish, and ShipGlobal handles the rest:

1. A background queue picks up the new release note.
2. [Lingo.dev](https://lingo.dev) — an open-source localization orchestrator — fans out translations to your configured languages.
3. Your **own** LLM API key powers every translation. No middleman markup. No vendor lock-in.
4. Translated notes are available via a REST API, ready to be consumed by your marketing site, in-app changelog widget, or mobile app.

> **Result:** Your release notes go live in every language within minutes — not days.

---

## 🏗️ Tech Stack

| Layer           | Technology                                                      |
| --------------- | --------------------------------------------------------------- |
| **Backend**     | [Laravel 12](https://laravel.com) (PHP 8.2+)                   |
| **Frontend**    | [React 19](https://react.dev) via [Inertia.js v2](https://inertiajs.com) |
| **Styling**     | [Tailwind CSS v4](https://tailwindcss.com)                      |
| **Database**    | [PostgreSQL](https://www.postgresql.org) (SQLite supported for local dev) |
| **Queue**       | [Laravel Queues](https://laravel.com/docs/queues) (database, Redis, SQS…) |
| **Translations**| [Lingo.dev](https://lingo.dev) — open-source localization orchestrator |
| **Testing**     | [Pest v4](https://pestphp.com)                                  |

---

## ✨ Features

### 🔑 Bring Your Own LLM (BYO-LLM)

Plug in **your own** OpenAI (or compatible) API key. Every translation call goes directly to the provider — **zero markup, zero middleman**. You pay only what the LLM charges.

### ⚡ Asynchronous Background Translations

Translations are dispatched to Laravel Queues the moment you publish a release note. Your dashboard stays snappy; translations arrive in the background without blocking your workflow.

### 🌐 REST API for Frontend Widgets

Expose your translated release notes through a clean REST API. Build an in-app changelog, embed a widget on your marketing site, or power a mobile notification feed — all from a single source of truth.

### 🛡️ Self-Hosted & Private

Your data never leaves your infrastructure. Deploy on your own servers, your own cloud, your own rules.

---

## 🚀 Quick Start

### Prerequisites

- **PHP** ≥ 8.2
- **Composer** ≥ 2.x
- **Node.js** ≥ 20.x & **npm**
- **PostgreSQL** (or SQLite for local development)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/your-org/shipglobal.git
cd shipglobal

# 2. Install PHP dependencies
composer install

# 3. Install frontend dependencies
npm install

# 4. Set up environment
cp .env.example .env
php artisan key:generate
```

### ⚙️ Configuration

Open `.env` and configure the essentials:

```dotenv
# App
APP_NAME=ShipGlobal
APP_URL=http://localhost

# Database (PostgreSQL recommended for production)
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=shipglobal
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

# Queue driver
QUEUE_CONNECTION=database

# Your LLM API key — this is what powers translations
OPENAI_API_KEY=sk-your-openai-api-key
```

### 🗄️ Database & Build

```bash
# Run migrations
php artisan migrate

# Build frontend assets
npm run build
```

### ▶️ Start the Dev Server

The project includes a convenient `composer run dev` command that starts the web server, queue worker, log viewer, and Vite dev server **simultaneously**:

```bash
composer run dev
```

This is equivalent to running:
- `php artisan serve` — Laravel dev server
- `php artisan queue:listen` — Queue worker for background translations
- `php artisan pail` — Real-time log viewer
- `npm run dev` — Vite HMR for frontend development

Visit **http://localhost:8000** and you're in business. 🎉

---

## 🗺️ Roadmap

ShipGlobal is being built in three distinct phases, prioritizing core translation stability before scaling out distribution and enterprise features.

### Phase 1: The Core Engine (Current)
- [ ] Database architecture for semantic versioning and localized relationships.
- [ ] Integration with the Lingo.dev Managed SDK for real-time and queued translations.
- [ ] Implementation of the Lingo.dev Compiler to localize the internal ShipGlobal dashboard UI.
- [ ] Secure API layer to serve English fallbacks and localized release data.

### Phase 2: Distribution & DX (Developer Experience)
- [ ] **Drop-in React Widget:** A lightweight, embeddable `<script>` tag so teams can render the release notes directly inside their own SaaS dashboards.
- [ ] **Lingo.dev Webhook Sync:** Automatically update local database records when translations are refined in the Lingo.dev dashboard.
- [ ] **Webhook Broadcasting:** Automatically ping Slack, Discord, or Microsoft Teams channels the moment a translated release is published.
- [ ] **Markdown & Asset Support:** Securely parse Markdown and handle inline image uploads for richer release notes.

### Phase 3: Scale & Advanced AI
- [ ] **Translation Caching Layer:** Implement Redis caching on the API layer to serve highly-trafficked widgets in milliseconds without hitting the primary database.
- [ ] **Custom AI Glossary:** A configuration UI to define "Brand Terms" (ensuring the LLM never accidentally translates your company's name or trademarked features).
- [ ] **Locale Analytics:** Track which language widgets are viewed the most to help teams understand their global user distribution.

---

## 🤝 Contributing

Contributions are welcome! Please open an issue first to discuss what you'd like to change.

```bash
# Run the test suite
php artisan test --compact

# Lint PHP code
vendor/bin/pint

# Lint & format frontend code
npm run lint
npm run format
```

---

## 📄 License

ShipGlobal is open-sourced software licensed under the [MIT License](LICENSE).

---

<p align="center">
  Built with ❤️ for teams that ship globally.
</p>
