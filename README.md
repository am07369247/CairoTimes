<div align="center">
  <img src="public/logo.png" width="110" alt="CairoTimes logo">

  <h1>CairoTimes</h1>

  <p><strong>Independent journalism from Cairo — a bilingual newsroom built end-to-end with Laravel.</strong></p>

  <p><em>Read. Write. React. Belong.</em></p>

  <p>
    <a href="https://laravel.com"><img alt="Laravel 13" src="https://img.shields.io/badge/Laravel-13.17-FF2D20?logo=laravel&logoColor=white"></a>
    <a href="https://www.php.net"><img alt="PHP 8.3+" src="https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white"></a>
    <img alt="MySQL or SQLite" src="https://img.shields.io/badge/Database-MySQL%20%7C%20SQLite-4479A1?logo=mysql&logoColor=white">
    <img alt="Blade" src="https://img.shields.io/badge/Views-Blade-F7523F?logo=laravel&logoColor=white">
    <img alt="Tests: 287 passing" src="https://img.shields.io/badge/Tests-287%20passing-22C55E">
    <img alt="License: MIT" src="https://img.shields.io/badge/License-MIT-22C55E">
  </p>

  <p>
    <a href="#why-cairotimes">Why CairoTimes</a> ·
    <a href="#the-readers-journey">Reading</a> ·
    <a href="#feeds-and-discovery">Feeds</a> ·
    <a href="#engagement">Engagement</a> ·
    <a href="#the-writing-studio">Writing</a> ·
    <a href="#the-admin-command-center">Admin</a> ·
    <a href="#architecture">Architecture</a> ·
    <a href="#quick-start">Quick start</a>
  </p>
</div>

---

> **CairoTimes** is not a CRUD demo with a news theme. It is a complete editorial
> platform: a public newsroom, a reader community, a focused writing studio,
> personalized discovery, and a full administration command center — in
> **English and Arabic**, with a real right-to-left experience.

<div align="center">

| **4** | **6** | **14** | **2** | **287** |
|:---:|:---:|:---:|:---:|:---:|
| tour slides | reaction types | days of analytics | languages | tests passing |

</div>

---

## Table of contents

- [Why CairoTimes?](#why-cairotimes)
- [The reader's journey](#the-readers-journey)
- [Feeds and discovery](#feeds-and-discovery)
- [Engagement](#engagement)
- [The writing studio](#the-writing-studio)
- [Authors and community](#authors-and-community)
- [Notifications](#notifications)
- [Bilingual by design](#bilingual-by-design)
- [The admin command center](#the-admin-command-center)
- [Accounts and security](#accounts-and-security)
- [Architecture](#architecture)
- [The media pipeline](#the-media-pipeline)
- [CSV exports](#csv-exports)
- [Tech stack](#tech-stack)
- [Quick start](#quick-start)
- [Demo accounts](#demo-accounts)
- [Troubleshooting](#troubleshooting)
- [Testing](#testing)
- [Security](#security)
- [Database](#database)
- [Application map](#application-map)
- [Project structure](#project-structure)
- [Production checklist](#production-checklist)
- [Contributing](#contributing)
- [License](#license)

---

## Why CairoTimes?

Most portfolio applications stop at "users can create posts." CairoTimes goes
further and models the messy, connected reality of a newsroom.

- **Editorial-first design.** The home page, archive, author pages, article
  layout and reading-progress bar are built around the act of reading, not
  around a settings screen.
- **Engagement is native, not bolted on.** Six reactions, one-level threaded
  comments, bookmark folders and author follows are woven into the reading flow
  and appear directly on feed cards.
- **Bilingual from the ground up.** English and Arabic share one routing layer,
  one layout system and one set of Blade components, with a genuine RTL
  experience rather than a translated afterthought.
- **Administration with real numbers.** The dashboard reports actual platform
  totals, a zero-filled 14-day activity chart, reaction and status donuts, and
  ranked category, tag and author lists — not hard-coded placeholders.
- **Security at every layer.** Route middleware, form requests, policies,
  ownership checks, verified-email gates, rate limiting, CSRF protection and
  escape-first article rendering all work together.
- **A believable seeded newsroom.** Editors, writers, readers, stories,
  reactions, comments, bookmarks and follows are generated so the application
  feels alive the moment it boots.

---

## The reader's journey

### A home page with a point of view

The landing page opens on a dark editorial canvas with the CairoTimes identity,
a personalized greeting for signed-in readers, and clear paths into the latest
stories, the feeds and the writing studio.

A **four-slide interactive product tour** introduces the platform:

| Slide | What it introduces |
| --- | --- |
| **1. Read** | The public archive, article pages and the reading experience |
| **2. Write** | The writing studio, media uploads and publication states |
| **3. Authors** | Author profiles, following and the people behind the stories |
| **4. Feed** | Personalized discovery and the Following timeline |

The tour supports previous/next arrows, clickable dots, keyboard focus and snap
scrolling. It is a real onboarding surface, not a static image.

### The public archive

Anyone — signed in or not — can browse the newsroom.

- Articles are listed newest-first in a responsive editorial grid.
- Readers can narrow the archive by **category** or **tag**.
- Each page holds **twelve stories**, with query-aware pagination so filters
  survive page changes.
- Article URLs use readable slugs instead of numeric IDs.
- Public author pages connect every story back to the person who wrote it.

### The article page

The reading view is built for long-form attention:

- Breadcrumbs and category links establish place and context.
- Author, publication date and reading metadata sit alongside the headline.
- A gradient **reading-progress bar** tracks scroll position.
- Article bodies support formatted text and inline media inserted through safe
  `[[media:id]]` markers.
- Reactions, bookmark controls and the comment thread live at the end of the
  story, so engagement happens where the reading finishes.
- Drafts and archived stories are visible only to their author and to
  administrators.

### Public identity

The newsroom distinguishes public content from account-only actions. Readers
can explore articles and author profiles freely; publishing, reacting,
commenting, bookmarking, following and notifications require an authenticated,
verified account.

---

## Feeds and discovery

CairoTimes ships two distinct feed experiences, both behind a verified-email
gate.

### For You

The personalized discovery surface combines three rails:

1. **Latest stories** — the twelve newest articles.
2. **Top stories** — a ranked rail driven by reaction volume.
3. **Writers to follow** — authors ranked by follower count, giving readers an
   immediate way to shape their own experience.

Every card is fully interactive: react, bookmark or open the conversation
without leaving the feed. This keeps discovery and engagement in one place
instead of forcing a trip to the article page for every action.

### Following

The Following feed is intentionally narrower: a paginated timeline of stories
written by authors the reader follows, twelve per page. Follows are deduplicated
at the database level, and following or unfollowing an author immediately
changes what appears here.

The separation matters:

- **For You** answers *"What is happening across CairoTimes?"*
- **Following** answers *"What did the people I care about publish?"*

---

## Engagement

### Six reactions, one interaction

Readers can respond with:

| Reaction | Meaning |
|:---:|---|
| 👍 | Like |
| ❤️ | Love |
| 😂 | Laugh |
| 😮 | Wow |
| 😢 | Sad |
| 😠 | Angry |

The reaction control is a self-contained Alpine.js island. A single toggle
endpoint adds a reaction, updates it when the reader chooses a different type,
or removes it when the same reaction is clicked again. The interface updates
immediately:

- live total count;
- per-type reaction breakdown;
- a proportional reaction meter;
- an animated emoji burst;
- reduced-motion support through `prefers-reduced-motion`.

A plain HTML form fallback is rendered inside `<noscript>`, so the feature
degrades gracefully when JavaScript is unavailable.

### Comments with real ownership

Authenticated readers can join the conversation beneath any article.

- Comments support **one level of replies**.
- Authors can edit and delete their own comments.
- Administrators can moderate and remove inappropriate comments.
- Policies decide who may update or delete a specific comment, so moderation is
  never a blind controller check.
- Deleting a parent comment cascades to its replies, keeping the thread
  structurally sound.

### Bookmark folders

Bookmarks are more than a flat "save" list.

- Readers create named folders such as *Research*, *Weekend reads* or *Work*.
- Bookmarks can be moved between folders.
- Folders can be created, renamed, browsed and deleted.
- Deleting a folder **keeps its bookmarks** and returns them to the
  uncategorised shelf through `nullOnDelete` behaviour.
- Bookmark and folder policies keep private reading lists connected to their
  rightful owner.

### Following authors

Following is a first-class relationship, not a counter.

- One click follows or unfollows an author.
- Follow records are deduplicated.
- The Following feed updates from the same relationship.
- Author profiles expose follower and following counts.
- Follow policies protect ownership-sensitive operations.

---

## The writing studio

The publishing experience is designed to keep the writer in the text.

### A focused editor

- A large, prominent title field.
- A distraction-free body textarea.
- A **live word count** that updates as the writer types.
- A settings rail for category, tags and publication status.
- A media uploader that inserts `[[media:id]]` markers at the cursor.
- A clear separation between writing and publishing decisions.

### Publication lifecycle

| Status | Behaviour |
| --- | --- |
| `draft` | Private work in progress; visible to the author and administrators |
| `published` | Publicly readable and eligible for feeds and discovery |
| `archived` | Retained for the record, but no longer promoted |

Authorization follows the same lifecycle. Published articles are public. Drafts
and archived articles are restricted to their author and to administrators.
Creation requires a verified email address.

### Media in the body

When an editor uploads an image, video or audio file, CairoTimes stores it and
returns an identifier. The editor inserts a marker like:

```text
[[media:42]]
```

The rendering pipeline turns that marker into safe media markup. This keeps
article bodies portable and prevents raw HTML from being trusted.

### Cleanup on delete

Deleting an article triggers a model event that scans the body for
`[[media:id]]` markers and removes the referenced media records and files. The
newsroom does not accumulate orphaned uploads when stories are withdrawn.

---

## Authors and community

The author directory is a real discovery surface.

- Authors are ranked by follower count.
- Only writers with published work appear in the directory.
- Each profile includes a bio, avatar, published-story count, follower count and
  following count.
- A paginated article history lists everything the author has published.
- Readers can follow or unfollow directly from the profile.

This turns authors into destinations, not just bylines. A reader who finds a
writer they trust can follow them once and see their work in the Following feed
from then on.

---

## Notifications

CairoTimes notifies readers about the events that matter in a newsroom:

- someone reacted to their article;
- someone commented on their article;
- someone followed them.

Notifications are:

- **database-backed**, so they survive page reloads;
- **queued**, so request latency stays low;
- delivered through a bell with an unread badge;
- previewed through a polled toast;
- collected in a full notification inbox;
- individually markable as read, with a one-click "mark all as read" action.

Because delivery is queued, `php artisan queue:work` must be running in
development for notifications to appear promptly. The same applies to
verification and password-reset emails, which are dispatched through queued
jobs.

---

## Bilingual by design

CairoTimes treats Arabic as a first-class reading experience.

### Locale resolution

The active locale is chosen in a clear priority order:

1. an explicit `?lang=xx` query parameter;
2. the locale remembered in the session;
3. the application default.

The language switcher writes the choice to the session, so it persists as the
reader moves through the application.

### A real RTL layout

- The entire interface flips direction for Arabic.
- Layouts use logical Tailwind utilities and `rtl:` variants rather than
  duplicated stylesheets.
- **Cairo** is used for Arabic typography.
- **Inter** and **Space Grotesk** carry the Latin interface.
- Navigation, cards, forms, tables and empty states all respect direction.

### Complete string coverage

UI copy lives in `lang/en` and `lang/ar`, including:

- navigation and section headings;
- authentication and validation messages;
- article and engagement labels;
- empty states;
- flash messages;
- administrative screens.

Adding a language means adding a locale directory, not hunting through Blade
templates for hard-coded text.

---

## The admin command center

The administration area is protected by `auth` plus the custom `admin`
middleware. Non-administrators receive a `403` rather than a partially rendered
dashboard.

### Dashboard analytics

The dashboard reports live platform totals across the entire domain:

- users, active users, suspended users and administrators;
- articles by status: published, draft and archived;
- categories and tags;
- comments, reactions, bookmarks and bookmark groups;
- follows;
- media records and total media storage in readable units.

### Fourteen days of activity

A dedicated chart covers exactly the **last 14 days** for:

- articles created;
- comments posted;
- reactions added;
- bookmarks created;
- users registered.

Every day in the range is present, even when the count is zero. This makes the
chart honest: quiet days are visible instead of being silently skipped.

### Ranking and composition

The dashboard also surfaces:

- top categories by article count;
- top tags by article count;
- top authors by published articles;
- reaction totals by type;
- article status distribution;
- latest articles;
- newest members.

### Moderation and management

| Screen | Capabilities |
| --- | --- |
| **Articles** | Filter by status, category, author, tag or title; bulk publish, draft, archive or delete; export filtered results |
| **Users** | Filter by role or status; search first name, last name, email or username; promote to admin; activate or suspend; bulk status actions; export |
| **Comments** | Search, review, delete and bulk-delete comments; export |
| **Categories** | Full create, edit and delete management |
| **Tags** | Full create, edit and delete management |
| **Media** | Browse the library, inspect storage usage, delete files, export |
| **Reactions** | Review engagement across the platform |
| **Bookmarks** | Review saved-content activity across the platform |

### Bulk actions are constrained

Bulk operations do not accept arbitrary values. Dedicated form requests validate
the submitted IDs and restrict each action to a known set:

| Module | Allowed bulk actions |
| --- | --- |
| Articles | `delete`, `publish`, `draft`, `archive` |
| Users | `suspend`, `activate` |
| Comments | `delete` |

Roles are limited to `user` and `admin`. Account statuses are limited to
`active` and `suspended`. This keeps destructive operations explicit and
auditable.

---

## Accounts and security

### The full account lifecycle

- Registration.
- Login and logout.
- Email verification notice, resend and signed verification links.
- Forgot-password requests.
- Token-based password resets.
- Profile viewing and editing.
- Optional password changes.

### Profile management

Readers can maintain:

- first and last name;
- username;
- email address;
- phone number;
- bio;
- avatar.

Password changes are optional and enforce mixed-case and numeric requirements
when used.

### Authentication protections

- Login is limited to **3 attempts per minute** per email address and IP.
- Password-reset and verification endpoints are limited to **6 requests per
  minute**.
- Email verification is required before publishing, uploading media and using
  the feeds.
- Sessions are database-backed by default.
- Passwords are hashed with Bcrypt at cost 12.
- CSRF protection applies to every state-changing web form.

---

## Architecture

CairoTimes follows a thin-controller, action-oriented structure. Each request
moves through a predictable pipeline:

```text
Request
  → Route
  → Middleware        auth · admin · locale · throttle
  → Form Request      authorize + validate
  → Controller        orchestration only
  → Action            business transaction
  → Eloquent model    relationships + domain events
  → Response          Blade view, redirect or JSON payload
```

### Application layers

| Layer | Responsibility |
| --- | --- |
| **Actions** | One class per use case: authentication, articles, comments, reactions, bookmarks, follows, media, categories, tags and admin operations |
| **Form requests** | Validation and policy authorization before controller code runs |
| **Policies** | Ownership and role rules for articles, comments, bookmarks, bookmark groups, follows and users |
| **Enums** | Typed domain values such as reaction types |
| **Models** | Relationships, casts and domain events |
| **Blade components** | Header, engagement panel, language switcher, notifications, bookmark menu and shared UI |
| **Services** | Reusable infrastructure such as the streamed CSV exporter |

### Why actions?

Controllers stay readable because they do not contain the transaction itself.
An action can be tested, reused and reasoned about in isolation. Bulk
moderation, media cleanup and export generation all benefit from this boundary.

### The engagement island

Reactions and bookmarks share a self-contained Alpine.js component:

- JSON endpoints update counts, chips and meters immediately.
- Animated particles respect reduced-motion preferences.
- Bookmark folders open inline with move and remove actions.
- `<noscript>` forms keep the core actions available without JavaScript.

The component is deliberately local. It does not need a global store, and it
does not leak engagement state into unrelated pages.

---

## The media pipeline

Media handling is a good example of how the application separates storage,
authorization and rendering.

```text
Editor uploads a file
        ↓
UploadMediaRequest
  · verified email required
  · MIME allow-list
  · 10 MB maximum
        ↓
UploadMedia action
  · stores the file
  · creates a Media record
        ↓
Editor inserts [[media:id]] at the cursor
        ↓
RenderArticleContent
  · escapes the entire article body first
  · expands markers into safe image/video/audio markup
        ↓
Reader sees media inside the story
```

### Why escape first?

The article body is escaped with `e()` **before** media markers are expanded.
Only the generated media markup is injected back into the rendered output.
Authors therefore cannot smuggle scripts through the editor, and the safety
boundary is easy to audit.

### Upload rules

- Allowed types: `jpg`, `jpeg`, `png`, `webp`, `gif`, `webm`, `mp4`, `mov`,
  `mp3`, `wav`, `ogg`.
- Maximum size: **10 MB**.
- Uploads require a verified email address.
- Deleting an article cleans up the media referenced in its body.

---

## CSV exports

Articles, users, comments and media can be exported from the administration
area through a shared streamed CSV service.

### Export behaviour

- **Streamed responses** — rows are written progressively instead of building a
  giant string in memory.
- **Filters preserved** — the active management filters shape the export.
- **UTF-8 BOM** — Excel renders Arabic text correctly.
- **Per-module headers and filenames** — each export has a clear schema and
  download name.
- **Admin-only access** — exports sit behind the same middleware as the rest of
  the admin area.

This is deliberate infrastructure rather than four copy-pasted download
methods.

---
## Tech stack

### Backend

| Layer | Choice |
| --- | --- |
| Language | PHP 8.3+ |
| Framework | Laravel 13.17 |
| Database | MySQL 8+|
| ORM | Eloquent |
| Templating | Blade |
| Background jobs | Database queue |
| Testing | PHPUnit 12.5 |
| Dependency manager | Composer |
| Code style | Laravel Pint |

### Frontend
| Authentication | Laravel session guard |

| Layer | Choice |
| --- | --- |
| Markup | HTML5 |
| Styling | CSS3 |
| Behaviour | JavaScript |

The frontend uses **HTML, CSS and JavaScript only** — no React, Vue, Angular,
or any other SPA framework.

## Quick start

### Requirements

- PHP 8.3 or newer
- Composer 2
- MySQL 8+ or SQLite 3
- A terminal and a browser

No Node.js installation is required for the default CDN-powered interface.

### Install

```bash
git clone https://github.com/am07369247/CairoTimes.git
cd CairoTimes

composer install
cp .env.example .env
php artisan key:generate
```

Set the application name in `.env`:

```dotenv
APP_NAME=CairoTimes
```

### Option A — SQLite, the fastest path

```dotenv
DB_CONNECTION=sqlite
```

```bash
touch database/database.sqlite
php artisan migrate --seed
```

### Option B — MySQL

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=cairotimes
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
```

### Finish setup

```bash
php artisan storage:link   # public URLs for uploaded media
php artisan serve          # http://localhost:8000
```

In a second terminal, start the queue worker so notifications and mail are
delivered:

```bash
php artisan queue:work
```

The seeded application is immediately usable. The administration area lives at
`/admin`.

> **Demo data is for local development only.** Reset the newsroom with
> `php artisan migrate:fresh --seed`, but understand that this permanently
> destroys existing data.

---

## Demo accounts

Every seeded account uses the password `password`. Most are pre-verified so the
full experience is available immediately.

| Role | Email | Password |
| --- | --- | --- |
| Admin | `ahmed@x.com` | `password` |
| Admin | `nour@cairotimes.com` | `password` |
| Author | `salma@cairotimes.com` | `password` |
| Reader | `omar@cairotimes.com` | `password` |

The seeders go beyond accounts. They create realistic categories, tags,
articles, media, comments, reactions, bookmarks and follows, so the feeds,
author pages and dashboard all have meaningful data on first boot.

---

## Troubleshooting

| Symptom | Fix |
| --- | --- |
| `Table 'sessions' doesn't exist` | Run `php artisan migrate` |
| Uploaded images return 404 | Run `php artisan storage:link` |
| Notifications never arrive | Start `php artisan queue:work` |
| Verification or reset emails do not arrive | Check the queue worker and `MAIL_*` settings |
| Styles or fonts look unstyled | The interface needs access to its CDNs |
| Stale configuration after editing `.env` | Run `php artisan optimize:clear` |
| Permission denied on storage | Make `storage/` and `bootstrap/cache/` writable |
| Blank dashboard after seeding | Confirm you ran `php artisan migrate --seed` |

---

## Testing

```bash
php artisan test
```

The suite covers authentication, email verification, password resets, article
authorization, comments, reactions, bookmarks and folders, follows, feeds,
notifications, media uploads, localization, admin authorization, bulk actions
and CSV exports.

**Current status: 287 tests / 622 assertions passing.**

Code style is handled by Laravel Pint:

```bash
./vendor/bin/pint
```

---

## Security

### Access control

- `auth` protects every account, publishing, engagement and notification route.
- The custom `admin` middleware gates `/admin/*` and returns `403` to
  non-administrators.
- Policies enforce ownership for articles, comments, bookmarks, bookmark
  groups, follows and users.
- Verified-email gates protect publishing, media uploads and the feeds.

### Input and output

- Form requests validate every sensitive operation before it reaches a
  controller.
- CSRF tokens protect all state-changing web forms.
- Blade escapes output, and Eloquent uses parameter binding.
- Article bodies are escaped with `e()` before media markers are expanded.
- Only safe image, video and audio markup is injected back into rendered
  content.

### Abuse prevention

- Login: **3 requests per minute** per email address and IP.
- Password reset and verification: **6 requests per minute**.
- Bulk operations are restricted to known actions and validated IDs.
- Destructive admin operations require both admin middleware and request-level
  authorization.

### Uploads and sessions

- Strict MIME allow-list and a 10 MB cap.
- Verified-email requirement on upload.
- Authorization checks before media deletion.
- Bcrypt password hashing at cost 12.
- Database-backed sessions by default.
- Article deletion cleans up referenced media.

### Production hardening

- Set `APP_DEBUG=false` and serve over HTTPS.
- Rotate `APP_KEY` and database credentials.
- Replace every demo account and password.
- Use secure, HTTP-only session cookies.
- Back up the database and uploaded media.
- Keep Composer dependencies patched.

---

## Database

CairoTimes uses normalized Eloquent relationships with foreign-key integrity.

### Entity-relationship diagrams

![CairoTimes ERD](erd.png)

![CairoTimes compact ERD](mini_erd.png)

### Relationship summary

```text
User ──< Articles
User ──< Comments
User ──< Reactions
User ──< Bookmarks
User ──< BookmarkGroups
User ──< Media
User ──< Follows

Category ──< Articles
Article ──< Comments
Article ──< Reactions
Article ──< Bookmarks
Article >──< Tags

Comment ──< Replies
BookmarkGroup ──< Bookmarks
```

### Core tables

`users` · `articles` · `categories` · `tags` · `article_tag` · `comments` ·
`reactions` · `bookmark_groups` · `bookmarks` · `follows` · `media`

Laravel infrastructure tables cover notifications, sessions, cache, jobs, job
batches and failed jobs.

### Integrity rules

- Deleting a user cascades to their articles, comments, reactions, bookmarks,
  follows and media.
- Deleting an article cascades to its comments, reactions and bookmarks.
- Deleting an article also removes the media referenced in its body.
- Deleting a category nulls the category reference on its articles.
- Deleting a bookmark folder nulls the folder reference and keeps the
  bookmarks.
- Deleting a parent comment cascades to its replies.
- Article slugs are unique and used in public URLs.

---

## Application map

A quick tour of the most important web routes:

| Area | Route | Purpose |
| --- | --- | --- |
| Home | `/` | Editorial landing page and product tour |
| Archive | `/articles` | Public article listing with category and tag filters |
| Article | `/articles/{slug}` | Full reading experience and engagement |
| Authors | `/authors` | Author directory ranked by followers |
| Author | `/authors/{username}` | Public profile and published history |
| Feed | `/feed` | Personalized For You discovery |
| Feed | `/feed/following` | Stories from followed authors |
| Bookmarks | `/bookmarks` | Saved stories and folders |
| Notifications | `/notifications` | Full notification inbox |
| Write | `/articles/create` | Writing studio |
| Profile | `/profile` | Account profile and settings |
| Admin | `/admin` | Dashboard and moderation command center |

---

## Project structure

```text
CairoTimes/
├── app/
│   ├── Actions/              # One focused class per use case
│   │   ├── Admin/            # Bulk moderation and exports
│   │   ├── Article/          # Rendering and article workflows
│   │   ├── Auth/             # Registration, login, profile, reset
│   │   ├── Bookmark/         # Bookmarks and folders
│   │   ├── Comment/          # Comment lifecycle
│   │   ├── Follow/           # Follow relationships
│   │   ├── Media/            # Upload and deletion
│   │   ├── Reaction/         # Reaction toggling
│   │   ├── Category/         # Category management
│   │   └── Tag/              # Tag management
│   ├── Enums/                # Typed domain values
│   ├── Http/
│   │   ├── Controllers/      # Public, account, engagement and admin
│   │   ├── Middleware/       # AdminMiddleware, SetLocale
│   │   └── Requests/         # Validation and authorization
│   ├── Jobs/                 # Queued verification and reset emails
│   ├── Mail/                 # Verification and reset mailables
│   ├── Models/               # Eloquent models and relationships
│   ├── Notifications/        # Queued database notifications
│   ├── Policies/             # Ownership and role rules
│   ├── Providers/            # Framework service providers
│   └── Services/             # CsvExporter and shared infrastructure
│
├── database/
│   ├── factories/            # Test and demo record factories
│   ├── migrations/           # Full schema and integrity rules
│   └── seeders/              # Realistic newsroom dataset
│
├── lang/
│   ├── en/                   # English UI strings
│   └── ar/                   # Arabic UI strings
│
├── resources/
│   ├── views/                # Admin, articles, auth, authors,
│   │                         # bookmarks, components, feed, layouts
│   ├── css/                  # Stylesheet sources
│   └── js/                   # JavaScript sources
│
├── routes/
│   └── web.php               # Public, account, engagement and admin
│
├── public/                   # Logo and public assets
├── tests/                    # Feature and unit coverage
├── erd.png                   # Full database diagram
├── mini_erd.png              # Compact database diagram
├── vite.config.js            # Optional bundled asset pipeline
└── composer.json
```

---

## Production checklist

### Deploy

```bash
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan storage:link
php artisan optimize
```

### Environment

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=cairotimes
DB_USERNAME=your-db-user
DB_PASSWORD=your-db-password

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### Before going live

- Point the web server at `public/`.
- Keep `storage/` and `bootstrap/cache/` writable.
- Persist `storage/app/public` and keep the `public/storage` symlink.
- Run a supervised `php artisan queue:work` process.
- Serve over HTTPS and enable secure session cookies.
- Replace all demo credentials.
- Back up the database and uploaded media.
- Monitor logs, failed jobs and disk usage.
- Rebuild configuration, route and view caches after deployment.

---

## Contributing

1. Create a feature branch.
2. Keep controllers thin; put behaviour in actions.
3. Validate with form requests and authorize with policies.
4. Preserve the escape-first rendering boundary for article content.
5. Add or update tests for new behaviour.
6. Run `./vendor/bin/pint` and `php artisan test`.
7. Never commit `.env`, credentials or uploaded user files.
8. Document schema changes through migrations, not manual database edits.

---

## License

CairoTimes is released under the **MIT License**.

Laravel is open-source software licensed under the
[MIT License](https://opensource.org/licenses/MIT).

<div align="center">
  <sub>Stories from Egypt and the world.</sub>
</div>
