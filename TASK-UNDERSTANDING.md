# Task Understanding – Programs Module

## 1. Summary

I will turn the Figma design into a fully responsive custom WordPress theme and build a Programs module inside it, using custom code only (no plugins).
The module has a `program` custom post type with a hierarchical `program-type` taxonomy (Undergraduate, Postgraduate) and 10 sample programs.
Program details (academic year, duration, and a repeater of content sections) are edited in a custom React metabox built with `@wordpress/scripts`.
On the frontend, custom rewrite rules serve `/programmes`, `/programmes/{type}` and `/programmes/{program}`, with breadcrumbs and contextual titles.
A reusable, accessible program card is used on the listing, the detail page (related programs) and the home page.
The listing has an Interactivity API filter that updates without a page reload, keeps the URL in sync and still works without JavaScript.
Every clickable element carries a `data-track` JSON payload; clicks are sent to a validated REST endpoint and written to a daily JSON Lines log file.
Work follows the required Git flow: `feature/*` → `dev` → `uat` → `main`, through pull requests only.

## 2. Task breakdown

Estimates are my realistic working hours. The brief states 8 hours; I have planned the full scope honestly and listed what I would cut first in section 7.

| # | Work | Branch | Estimate |
| --- | --- | --- | --- |
| 1 | Setup: local WordPress (XAMPP), repo with `main`/`uat`/`dev`, Underscores-based theme, `@wordpress/scripts` build, coding standards (done) | `feature/setup` | 1.5 h |
| 2 | Task understanding document and video | `feature/task-understanding` | 2 h |
| 3 | CPT, taxonomy, default terms, meta registration, WP-CLI seeder with 10 programs | `feature/cpt-setup` | 2 h |
| 4 | React admin metabox: fields, repeater (add, remove, reorder, collapse), media picker, custom styling, secure save | `feature/admin-ui` | 4 h |
| 5 | Routing: rewrite rules, slug collision guards, flush on activation, grouped listing, titles, breadcrumbs | `feature/routing` | 2.5 h |
| 6 | Tracking helper, reusable program card, program detail page | `feature/program-templates` | 3 h |
| 7 | Figma screens: home page (incl. slider), related programs, lead form popup, Thank You screen | `feature/figma-pages` | 6 h |
| 8 | Interactivity API filter with loading, empty and no-JS states (REST fetch as bonus) | `feature/filter` | 3 h |
| 9 | Click tracking: delegated JS, REST endpoint, validation, rate limiting, log writer | `feature/tracking` | 3.5 h |
| 10 | Bonus items (JSON-LD, caching, log cleanup cron, tests) | `feature/bonus` | 2 h |
| 11 | README, QA, PRs `dev` → `uat` → `main`, deliverables | `feature/readme` | 2 h |
| | **Total** | | **~31.5 h** |

Order: the steps run top to bottom. Data and admin come first because every template depends on them; routing comes before templates; the tracking helper is written together with the templates so `data-track` is never hand-written; the filter and the tracking endpoint come last because they work on top of the finished markup.

## 3. Architecture

Everything lives in the theme, because the brief does not allow third-party or custom plugins. In a production project I would move the CPT, meta, REST routes and tracking into a plugin so content survives a theme change; this is noted as a known limitation.

I chose a **classic theme** (based on Underscores) because it gives full PHP control over the custom routing templates, `get_template_part()` with arguments, and pixel-matching the Figma design. The Interactivity API still works in a classic theme through script modules and `wp_interactivity_process_directives()`.

```
university-theme/
├── functions.php               Theme setup; loads the inc/ modules
├── inc/
│   ├── assets.php              Loads compiled files from build/ (via *.asset.php)
│   ├── post-types.php          program CPT, program-type taxonomy, lead CPT, default terms
│   ├── meta.php                register_post_meta() with show_in_rest
│   ├── admin/metabox.php       React metabox root, admin assets, nonce-protected save
│   ├── cli.php                 wp programs seed
│   ├── rewrites.php            Rewrite rules, slug guards, flush on activation
│   ├── template-helpers.php    program_card(), breadcrumbs, page titles
│   ├── tracking.php            program_track_attr(), REST route, log writer
│   ├── rest-programs.php       REST route used by the filter
│   └── lead-form.php           Lead form REST route (optional extra)
├── src/                        Source JS/SCSS (compiled by @wordpress/scripts)
│   ├── admin/                  React metabox app
│   ├── frontend/               Tracking, lead modal, slider, styles
│   └── interactivity/          Filter store (script module)
├── build/                      Compiled output (committed, see README)
├── template-parts/             program-card, breadcrumbs, filter-bar, lead-form-modal, home/*
├── front-page.php              Home page
├── archive-program.php         /programmes (grouped by type)
├── taxonomy-program-type.php   /programmes/{type}
└── single-program.php          /programmes/{program}
```

## 4. Technical approach

### (a) How I will build it

- **Content:** `register_post_type( 'program' )` with rewrite slug `programmes`, a hierarchical `program-type` taxonomy, and terms Undergraduate and Postgraduate created on theme activation. Meta (`academic_year`, `duration`, `content_sections`, `apply_url`) is registered with `register_post_meta()` and `show_in_rest => true`, with a REST schema for the repeater.
- **Admin UI:** a metabox renders a root element; a React app (`@wordpress/element`) mounts there with custom CSS (cards, spacing, states). The repeater supports add, remove, reorder (up/down, drag if time allows) and collapse/expand, with images from the media library via `wp.media`. Data is saved on `save_post` after a nonce check, a capability check (`edit_post`), validation and sanitization.
- **Routing:** custom rules for `/programmes`, its pagination, and one generic `/programmes/{slug}` rule; a `request` filter decides whether the slug is a program type or a program. Slug collisions between programs and terms are prevented on save. Rules are flushed only on `after_switch_theme`.
- **Templates:** one reusable card (`get_template_part()` with args, wrapped by a `program_card()` helper) showing only image, title, academic year and duration, in a 3 / 2 / 1 column grid. All output is escaped; no `query_posts()`, hardcoded URLs/IDs or frontend jQuery.

### (b) Data tracking

- A single PHP helper `program_track_attr( $event, $label, $section, $component )` builds the payload as an array and returns `esc_attr( wp_json_encode( ... ) )`. Templates only call the helper.
- One delegated click listener (vanilla JS) finds the closest `[data-track]`, parses it inside `try/catch`, and sends it with `navigator.sendBeacon()` (fallback: `fetch` with `keepalive`). It never blocks navigation, and it works for cards added later by the filter.
- `POST /wp-json/programs/v1/track` validates strictly (type, allowed events, slug labels, sanitized strings, unknown keys dropped, size limit, rate limit by hashed IP) and appends one JSON line per event with `LOCK_EX` to a protected folder under `uploads/logs/`. The path is filterable, and no personal data is stored.

### (c) Interactivity API

- The filter bar is a set of real links (All / Undergraduate / Postgraduate), so it works without JavaScript.
- A store (`store()` from `@wordpress/interactivity`) handles `data-wp-on--click`: it prevents the default action, shows a loading state, loads the filtered cards (bonus: from a REST endpoint returning server-rendered cards), swaps the list, and updates the URL with `history.pushState()`. Back/forward is handled through `popstate`.
- `data-wp-bind` and `data-wp-class` drive the active filter, `aria-current`, the loading state and the empty state. Initial state comes from PHP via `wp_interactivity_state()`.

## 5. Assumptions

Confirmed by the recruiter (9 Dec):

- The lead form is custom-coded in the theme (no Contact Form 7). Required: popup matching Figma, client-side validation and the Thank You screen. Storing submissions through a REST route is an optional extra, documented in the README if done.
- "Related programs" is a section on the program detail page using the reusable card.
- "Programs for" is the `/programmes` listing and its Undergraduate and Postgraduate versions.
- `build/` is committed to Git and noted in the README.
- Rewrite rules are flushed only on `after_switch_theme`, never on `init`.
- The slider is custom-built (CSS scroll-snap with a little vanilla JS), simple and accessible, with no plugin.
- Desktop matches Figma; smaller screens use sensible breakpoints; the card grid is 3 / 2 / 1 columns.

My own assumptions (not yet confirmed):

- **Log file:** the brief mentions both daily files and `uploads/logs/data-track.log`. I will write daily files named `uploads/logs/data-track-YYYY-MM-DD.log`.
- **"Apply now" URL:** stored per program in an `apply_url` meta field; if empty, the button opens the lead form.
- **"Enquire now" button:** opens the lead form popup.
- **Tracking scope:** the seven listed elements plus the main calls to action on the Figma pages.
- **`page_url` in the log:** taken by the server from the request's Referer header, path only (no query string).
- **Hosting:** pretty permalinks ("Post name") are enabled; developed on Apache (XAMPP), so the `.htaccess` deny rule protects the log folder. An nginx rule is given in the README.

## 6. Questions

1. What is the submission deadline?
2. Is `data-track-YYYY-MM-DD.log` in `uploads/logs/` acceptable for the daily log files?
3. Where should "Apply now" link to, if not a per-program URL?
4. Should every link on the Figma pages be tracked, or only the elements listed in the brief?
5. Is there a preferred length or platform for the explanation video?

If I don't hear back before I need an answer, I will go ahead with the assumptions in section 5.

## 7. Risks and what I would cut first

Risks:

- **Figma fidelity** across all screens is the biggest time cost.
- **Routing edge cases** (term vs program slugs, pagination, 404s) need careful testing.
- **Interactivity API in a classic theme** needs server-side directive processing so the first render matches the client state.
- **React repeater** (drag and drop, media modal) can take longer than planned.

If time runs short, I would cut in this order:

1. Bonus items (JSON-LD, caching, log cleanup cron, tests).
2. Drag-and-drop reordering (keep up/down buttons).
3. REST fetch for the filter (keep pre-rendered cards filtered on the client).
4. Lead form server-side storage (keep validation and the Thank You screen).
5. Pixel-perfect polish on secondary sections (keep layout, spacing and responsiveness correct).

The core requirements (CPT and meta, admin UI, routing, card, detail page, filter, tracking and the Git workflow) are never cut.

A "Plan vs Actual" note will be added to the README at the end.
