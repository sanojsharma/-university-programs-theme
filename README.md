# University Programs Theme

A custom classic WordPress theme for a university website, built from the provided Figma design, with a **Programs module**: a custom post type and taxonomy, a React admin UI, custom frontend routing, a reusable program card, a program detail page, an Interactivity API filter, a lead form popup and click tracking written to a log file.

Everything is custom code inside the theme. No third-party or custom plugins are used (brief rule).

---

## Contents

1. [Requirements](#requirements)
2. [Setup](#setup)
3. [Build steps](#build-steps)
4. [Folder structure](#folder-structure)
5. [Features](#features)
6. [Decisions](#decisions)
7. [Click tracking and the log file](#click-tracking-and-the-log-file)
8. [Sample log lines](#sample-log-lines)
9. [Git workflow](#git-workflow)
10. [Plan vs Actual](#plan-vs-actual)
11. [AI use](#ai-use)
12. [Known limitations](#known-limitations)

---

## Requirements

| Tool | Version |
| --- | --- |
| WordPress | 6.8 or newer (Interactivity API `withSyncEvent`, script modules) |
| PHP | 8.1 or newer |
| Node.js | 20 or newer (developed on 22) |
| Composer | 2.x (only for coding standards checks) |
| Permalinks | "Post name" (custom routes need pretty permalinks) |

Developed and tested on **XAMPP (Apache) on macOS**.

## Setup

1. Clone the repository into `wp-content/themes/`:
   ```bash
   cd wp-content/themes
   git clone https://github.com/sanojsharma/-university-programs-theme.git university-theme
   cd university-theme
   ```
2. Install and build (the compiled `build/` folder is already committed, so this step is only needed after changing `src/`):
   ```bash
   npm ci
   npm run build
   composer install   # optional: coding standards tools
   ```
3. In WP Admin, go to **Appearance → Themes** and activate **University Theme**.
   Activation registers the post types, creates the **Undergraduate** and **Postgraduate** program types, flushes the rewrite rules and schedules the log cleanup.
4. Go to **Settings → Permalinks**, choose **Post name** and save.
5. Add sample content, either way:
   - **Tools → Seed Programs → Seed programs** (or `wp programs seed` with WP-CLI): creates 10 programs (5 per type) with featured images, meta and content sections. Safe to run twice.
   - Or import the WXR file shared with this submission (**Tools → Import → WordPress**).
6. Optional settings:
   - **Settings → General → Site Title**: used in the lead form consent text.
   - **Appearance → Customize → Lead form**: choose the Privacy Policy page.
   - **Appearance → Customize → Home page / Footer**: home sections, footer contact details and social links.
   - **Appearance → Menus**: assign the Primary, Header utility, Footer and Footer legal menus.
   - **Slides** (admin menu): add hero slides for the home page.

## Build steps

| Command | What it does |
| --- | --- |
| `npm run start` | Development build, rebuilds on every save |
| `npm run build` | Production build (minified) into `build/` |
| `npm run lint:js` / `npm run lint:css` | Lint JS / SCSS with the WordPress rules |
| `npm run format` | Format JS with the WordPress Prettier config |
| `composer run lint:wpcs` / `composer run fix:wpcs` | Check / auto-fix PHP against WordPress Coding Standards |

**`build/` is committed on purpose** (confirmed by the recruiter), so the theme works straight after cloning. Source maps (`build/**/*.map`) are git-ignored; `node_modules/`, `vendor/` and log files are never committed.

The build has three entries (see `webpack.config.js`):

| Entry | Type | Loaded |
| --- | --- | --- |
| `src/admin/index.js` → `build/admin/` | Classic script (React) | Program edit screen only |
| `src/frontend/index.js` → `build/frontend/` | Classic script + CSS | Every frontend page |
| `src/interactivity/view.js` → `build/interactivity/` | Script module (Interactivity API) | `/programmes` and type pages only |

## Folder structure

```
university-theme/
├── functions.php                Underscores setup + loads the inc/ modules
├── style.css                    Theme header (WP 6.8+, PHP 8.1+)
├── webpack.config.js            Build entries (admin, frontend, interactivity)
├── inc/
│   ├── assets.php               Loads build/ files via *.asset.php; tracking endpoint URL
│   ├── post-types.php           program CPT, program-type taxonomy, activation setup
│   ├── meta.php                 register_post_meta() with show_in_rest + repeater sanitizer
│   ├── seeder.php / cli.php     Sample programs: Tools > Seed Programs and `wp programs seed`
│   ├── admin/metabox.php        React metabox root, admin assets, secure save handler
│   ├── admin/term-image.php     Image field for program types (home page cards)
│   ├── rewrites.php             Routing, request filter, term links, slug guards, pre_get_posts
│   ├── template-helpers.php     program_card(), listings renderer, titles, breadcrumbs, related
│   ├── rest-programs.php        GET programs/v1/list (filter)
│   ├── tracking.php             program_track_attr(), POST programs/v1/track, log writer, cron cleanup
│   ├── lead-form.php            Lead form options, privacy page setting, popup output
│   ├── home-slider.php          Slides post type for the home hero slider
│   ├── home-sections.php        Customizer: home page sections
│   └── site-footer.php          Customizer: footer contact details and social links
├── src/
│   ├── admin/                   React metabox app (App, SectionRow, ImagePicker, styles)
│   ├── frontend/                Styles, lead form, home slider, click tracking (vanilla JS)
│   └── interactivity/view.js    Interactivity API store for the programmes filter
├── build/                       Compiled assets (committed)
├── template-parts/
│   ├── program-card.php         Reusable program card
│   ├── programmes-page.php      Listing with server-side directive processing
│   ├── filter-bar.php           All / Undergraduate / Postgraduate filter
│   ├── breadcrumbs.php          Accessible breadcrumbs
│   ├── lead-form-modal.php      Lead form popup + thank-you message
│   ├── home/                    hero-slider, programmes, careers
│   └── footer/                  social-links
├── front-page.php               Home page (one template part per Figma section)
├── archive-program.php          /programmes
├── taxonomy-program-type.php    /programmes/{type}
├── single-program.php           /programmes/{program}
├── assets/                      Fonts, images and icons from Figma; seed images
├── TASK-UNDERSTANDING.md        Task 1 document
└── AI-USE.md                    How AI tools were used
```

## Features

### Content structure (Task 2)
- `program` custom post type (label **Programs**), public rewrite slug `programmes`.
- Hierarchical `program-type` taxonomy with **Undergraduate** and **Postgraduate**, created on theme activation.
- 10 sample programs via the seeder, each with a featured image, title and meta.

### Custom fields and admin UI (Task 3)
- Meta registered with `register_post_meta()` and `show_in_rest => true`: `academic_year`, `duration`, `apply_url`, and `content_sections` (array of `title`, `description`, `image_id`, with a REST schema).
- Metabox built with `@wordpress/element` (React), compiled with `@wordpress/scripts`, with custom styling (cards, spacing, focus/error/empty states).
- Repeater: add, remove (with confirm), reorder (up/down), collapse/expand (single and all), image from the media library (`wp.media`).
- Save handler: nonce, autosave and revision guards, `edit_post` capability check, field validation (academic year `YYYY-YY`) and sanitization (`sanitize_text_field`, `wp_kses_post`, `absint` + `wp_attachment_is_image`).

### Frontend routing (Task 4)

| URL | Shows |
| --- | --- |
| `/programmes` | All programs, grouped by type with a heading per type |
| `/programmes/undergraduate` | Undergraduate programs only |
| `/programmes/postgraduate` | Postgraduate programs only |
| `/programmes/{program-slug}` | Program detail page |
| `/programmes/anything-else` | Real 404 |

Page titles (`document_title_parts`) and breadcrumbs follow the current context.

### Reusable program card (Task 5)
- One template part, printed with `program_card( $post_id, $args )`: usable on any page, no shortcode.
- Shows only image, title, academic year and duration.
- Semantic HTML (`article`, heading, `dl`), alt text (attachment alt or program title), visible focus state; the whole card is clickable through one stretched link.
- Grid: 3 / 2 / 1 columns.

### Program detail page (Task 6)
Featured image, title, program type linked to its archive, academic year, duration, main content, the repeater sections, "Back to programmes", "Enquire now" (opens the lead form popup) and related programmes of the same type. "Apply now" is in the header menu bar (see [Decisions](#decisions)).

### Interactivity API filter (Task 7)
- All / Undergraduate / Postgraduate filter on `/programmes` and the type pages, using `data-wp-interactive`, `data-wp-on--click`, `data-wp-bind`, `data-wp-class`, `data-wp-text`, `data-wp-context`, `data-wp-init` and `store()`. No jQuery.
- Cards load without a page reload from **`GET /wp-json/programs/v1/list?type=…`** (bonus: REST fetch). The URL updates with `history.pushState`, and back/forward work.
- Loading state (spinner, `aria-busy`) and empty state.
- **Works without JavaScript:** the filter items are real links, and directives are processed on the server (`wp_interactivity_process_directives()`), so the first render is correct.

### Click tracking (Task 8)
See [Click tracking and the log file](#click-tracking-and-the-log-file).

### Figma screens
- **Home page** (`front-page.php`): hero slider, Our Programmes, Careers and Employability; header and footer.
- **Related programs**: section on the program detail page, using the reusable card.
- **Programs for**: the `/programmes` listing and its type pages.
- **Lead form popup** and **Thank you** screen.
- **Slider:** custom, accessible (CSS scroll-snap + vanilla JS, labelled buttons, dots, no autoplay), with no slider plugin.

### Lead form popup
- Native `<dialog>`: focus is trapped, Esc and backdrop clicks close it, and focus returns to the trigger.
- Opened by any button with `aria-controls="lead-form-modal"` (header "Apply now", program page "Enquire now"); from a program page, the programme and level are preselected.
- Fields: I am enquiring as, level of interest, programme of interest (filtered by level), first name, last name, country, city, Indian mobile number, email, consent text with the Privacy Policy link.
- **Frontend-only validation** with accessible inline errors; a valid submit shows the thank-you message. **Nothing is sent or stored** (as agreed with the recruiter).

### Bonus items
- WP-CLI command and admin seeder for the 10 sample programs.
- REST API fetch for the filter.
- WP-Cron cleanup of tracking logs older than 30 days.

## Decisions

| Decision | Why |
| --- | --- |
| **Classic theme** (based on Underscores) | Full PHP control over custom routing templates, `get_template_part()` with args and pixel-matching Figma. The Interactivity API still works in a classic theme through script modules and `wp_interactivity_process_directives()`. |
| **Everything in the theme** | The brief does not allow third-party or custom plugins. In production, the CPT, meta, REST routes and tracking would live in a plugin so content survives a theme change. |
| **One generic rewrite rule** for `/programmes/{slug}` plus a `request` filter | Program types and programs share one URL level. The filter checks the slug against program types first. New types work without flushing; rules are flushed **only on theme activation** (confirmed by the recruiter). |
| **Slug collision guards** | A program can never take a program type's slug (`-2` suffix added); a new type can't take a program's slug. |
| **Metabox save via `save_post`** with a hidden JSON field | Gives a real nonce + capability check, as the brief requires, and works in the block editor and the classic editor. |
| **One PHP renderer** for listings | Page loads and the REST filter response produce identical markup, including `data-track`. |
| **"Apply now" in the header** | Per the design, "Apply now" sits in the menu bar and, like "Enquire now", opens the lead form popup. It is tracked with the label `apply-now`. |
| **Lead form is frontend-only** | Required: popup, validation and thank-you screen. Submission handling was optional (recruiter); none was built. |
| **Daily log files `data-track-YYYY-MM-DD.log`** | The brief mentions both daily files and `uploads/logs/data-track.log`; this combines them. |

## Click tracking and the log file

**How it works**

1. Every tracked element gets a `data-track` attribute from **one PHP helper**, `program_track_attr( $event, $label, $section, $component )`, which builds the payload as an array and prints `esc_attr( wp_json_encode( … ) )`. No template hand-writes `data-track`.
2. One delegated click listener (`src/frontend/tracking.js`, vanilla JS, capture phase) finds the closest `[data-track]`, parses it inside `try/catch` (invalid JSON is ignored), and sends it with `navigator.sendBeacon()` (fallback: `fetch` with `keepalive: true`). It never blocks or delays navigation, and works for cards added later by the filter.
3. **`POST /wp-json/programs/v1/track`** validates the payload and appends one JSON line to the log.

**Tracked elements**

| Element | event | label | sectionName | uiComponent |
| --- | --- | --- | --- | --- |
| Program card link | link | program slug | programme-listing / related-programmes | componentCard |
| Filter items | link | all / undergraduate / postgraduate | programme-filter | componentFilter |
| Breadcrumb links | link | home / programmes / type slug | breadcrumb | componentBreadcrumb |
| Program type link | link | type slug | programme-overview | componentLink |
| Back to programmes | link | back-to-programmes | programme-overview | componentLink |
| Apply now (header) | button | apply-now | header | componentButton |
| Enquire now | button | open-enquiry-form | programme-overview | componentButton |
| Lead form submit | button | submit-enquiry | lead-form | componentButton |
| Home page CTAs | link | per CTA | home sections | componentCard / componentLink |

**Endpoint validation**

| Check | Response |
| --- | --- |
| Body over 2 KB | 413 |
| More than 60 events per minute from one visitor | 429 |
| Not a JSON object | 400 |
| `type` not `click`; `event` not `link`/`button`; label not a short slug (max 60); `sectionName`/`uiComponent` missing, not strings or over 60 characters | 422 |
| Log can't be written | 500 (logged to the PHP error log; the page is unaffected) |
| Valid | 204 |

Unknown keys are dropped: the logged payload is rebuilt from the allowed keys only.

**Why the endpoint is public** (`permission_callback => '__return_true'`): visitors are logged out, and `sendBeacon()` cannot send a nonce header. It is protected by the 2 KB body limit, strict validation and the rate limit (a transient keyed on a hash of the IP and the current minute; the IP itself is never stored).

**Where the log is stored**

- `wp-content/uploads/logs/data-track-YYYY-MM-DD.log`, one file per day (UTC), [JSON Lines](https://jsonlines.org/).
- The folder is created automatically, with an `.htaccess` (`Require all denied`) and an empty `index.php`. The log URL returns **403**.
- Lines are appended with `FILE_APPEND | LOCK_EX`; write failures are handled gracefully.
- The path is filterable:
  ```php
  add_filter( 'programs_track_log_path', function ( $path ) {
  	return '/var/private-logs/data-track-' . gmdate( 'Y-m-d' ) . '.log'; // e.g. outside the web root
  } );
  ```
- **Nginx** ignores `.htaccess`; add this to the server block:
  ```nginx
  location ~* /wp-content/uploads/logs/ { deny all; }
  ```
- **No personal data:** no IP addresses, emails or cookies are logged; `page_url` is a same-site path only, without a query string.
- Logs older than 30 days are deleted by a daily WP-Cron task.
- The log file is **not in Git**; it is shared separately with the deliverables.

## Sample log lines

13 real lines from `wp-content/uploads/logs/data-track-2026-12-10.log`, covering a home page programme card, programme listing cards, a breadcrumb link, the header "Apply now" button and the "Enquire now" button:

```json
{"timestamp":"2026-12-10T07:36:33+00:00","page_url":"/university/","payload":{"type":"click","event":"link","link":{"label":"see-more-undergraduate"},"content_data":{"sectionName":"homeProgrammes","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T07:36:44+00:00","page_url":"/university/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"ba-english-literature"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T07:36:49+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T07:37:06+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:03+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"button","button":{"label":"apply-now"},"content_data":{"sectionName":"header","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:06+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"link","link":{"label":"undergraduate"},"content_data":{"sectionName":"breadcrumb","uiComponent":"componentBreadcrumb"}}}
{"timestamp":"2026-12-10T08:02:08+00:00","page_url":"/university/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"ba-english-literature"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T08:02:10+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:14+00:00","page_url":"/university/programmes/ba-english-literature/","payload":{"type":"click","event":"button","button":{"label":"apply-now"},"content_data":{"sectionName":"header","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:20+00:00","page_url":"/university/","payload":{"type":"click","event":"link","link":{"label":"see-more-undergraduate"},"content_data":{"sectionName":"homeProgrammes","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T08:02:23+00:00","page_url":"/university/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"bba-business-administration"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T08:02:25+00:00","page_url":"/university/programmes/bba-business-administration/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:37+00:00","page_url":"/university/programmes/bba-business-administration/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-10T08:02:50+00:00","page_url":"/university/programmes/","payload":{"type":"click","event":"link","link":{"label":"bsc-computer-science"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-10T08:02:57+00:00","page_url":"/university/programmes/bsc-computer-science/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
```

## Git workflow

```
feature/* ──PR──▶ dev ──PR──▶ uat ──PR──▶ main
```

- The repository started with `main` only; `uat` was created from `main`, and `dev` from `uat`.
- All work was done in feature branches created from the latest `dev`. Nothing was committed directly to `dev`, `uat` or `main`.
- Commits are small and use a consistent format (`feat:`, `fix:`, `style:`, `refactor:`, `chore:`, `docs:`).
- `build/` is committed as the last commit of each branch that changes `src/`.
- Every PR has a title and a description covering what changed, how to test it and known limitations. All branches are kept.

| PR | Branch → target | Contents |
| --- | --- | --- |
| [#1](https://github.com/sanojsharma/-university-programs-theme/pull/1) | `feature/setup` → `dev` | Theme scaffold, build pipeline, coding standards |
| [#2](https://github.com/sanojsharma/-university-programs-theme/pull/2) | `feature/task-understanding` → `dev` | TASK-UNDERSTANDING.md |
| [#3](https://github.com/sanojsharma/-university-programs-theme/pull/3) | `feature/cpt-setup` → `dev` | CPT, taxonomy, meta, seeder |
| [#4](https://github.com/sanojsharma/-university-programs-theme/pull/4) | `feature/admin-ui` → `dev` | React admin metabox |
| [#5](https://github.com/sanojsharma/-university-programs-theme/pull/5) | `feature/routing` → `dev` | Routing, titles, breadcrumbs |
| [#6](https://github.com/sanojsharma/-university-programs-theme/pull/6) | `feature/program-templates` → `dev` | Tracking helper, program card, detail page |
| [#7](https://github.com/sanojsharma/-university-programs-theme/pull/7) | `feature/filter` → `dev` | Interactivity API filter, REST list endpoint |
| [#8](https://github.com/sanojsharma/-university-programs-theme/pull/8) | `feature/lead-form` → `dev` | Lead form popup |
| [#9](https://github.com/sanojsharma/-university-programs-theme/pull/9) | `feature/figma-pages` → `dev` | Figma design: home page, header, footer, slider, restyles |
| [#10](https://github.com/sanojsharma/-university-programs-theme/pull/10) | `feature/tracking` → `dev` | Click tracking endpoint and log |
| #11 (next) | `feature/readme` → `dev` | This README and AI-USE.md |
| #12 (next) | `dev` → `uat` | Release to UAT |
| #13 (next) | `uat` → `main` | Release to main |

## Plan vs Actual

Estimates come from `TASK-UNDERSTANDING.md`.

| # | Work | Planned | Actual | Notes |
| --- | --- | --- | --- | --- |
| 1 | Setup | 1.5 h | 0.9 h | Underscores' `inc/` files were missing after download and had to be restored |
| 2 | Task Understanding | 2 h | 1.2 h | |
| 3 | CPT, taxonomy, meta, seeder | 2 h | 1.2 h | Seeder also given an admin page, because WP-CLI wasn't set up on XAMPP |
| 4 | React admin metabox | 4 h | 2.4 h | Drag and drop cut; up/down buttons meet the brief |
| 5 | Routing | 2.5 h | 1.5 h | Switched from per-term rules to one generic rule after the recruiter confirmed "flush only on activation" |
| 6 | Card and detail page | 3 h | 1.8 h | |
| 7 | Figma screens | 6 h | 2 h | Built with Claude Code and the Figma connector, after the filter and lead form |
| 8 | Interactivity API filter | 3 h | 1.8 h | New API for me; the store JavaScript was written with AI help |
| 9 | Click tracking | 3.5 h | 2.1 h | |
| 10 | Bonus | 2 h | 1.2 h | Did REST fetch, seeder and log cleanup; skipped JSON-LD, caching and tests |
| 11 | README, QA, releases | 2 h | — | README written by AI |

**What changed from the plan:** the lead form was built as a frontend-only popup (agreed with the recruiter), "Apply now" moved to the header per the design, and the Figma work moved later so the feature work wasn't blocked while the design was being reviewed.

## AI use

AI tools were used and are disclosed in full in **[AI-USE.md](AI-USE.md)**, as the brief requires.

## Known limitations

- All logic lives in the theme (brief rule); switching themes hides the Programs content until this theme is active again.
- Renaming an **existing** program type's slug to a program's slug is not blocked (new types are).
- Breadcrumbs don't change when filtering without a reload; they update on a full page load.
- The lead form has no backend: nothing is stored or emailed (by design).
- Lead form country list contains India only; the city list is a sample.
- The tracking endpoint is public by design (see above); nginx needs the deny rule.
- `apply_url` meta and its admin field are kept for a future external application link but aren't shown on the frontend.
