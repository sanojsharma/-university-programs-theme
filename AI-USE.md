# AI Use

The brief allows AI tools as long as their use is disclosed. This document describes how they were used in this project.

## Tools

| Tool | Used for |
| --- | --- |
| **Claude** (claude.ai chat) | Planning, step-by-step implementation guides with reference code, code review and debugging, writing some features, Git messages and documentation |
| **Claude Code** with the **Figma connector** | Reading the Figma file (tokens, layout, assets) and turning the design into the theme |

## How I worked with AI

I set the direction and owned the result: I read the brief, made the decisions (theme type, routing approach, what goes where), asked the recruiter the open questions, ran and tested everything on my local site, fixed environment problems (XAMPP permissions, Git branches), and handled the Git workflow and pull requests.

For most phases, Claude produced a **step-by-step guide** (concept, reference code, a check and a commit message per step). I built the step from the guide in my editor, tested it, and asked Claude to review my code and fix what was wrong. Some features were generated directly into the theme by Claude after I asked for it; those are listed below.

## What AI did, by area

| Area | How AI was involved |
| --- | --- |
| Planning | Claude broke the brief into phases with a checklist and estimates, and drafted TASK-UNDERSTANDING.md, which I reviewed and adjusted. |
| Phase 1: setup | **I set up** the local WordPress on XAMPP, the GitHub repository and the `main` / `uat` / `dev` branches, and downloaded the Underscores starter theme. Claude generated the theme scaffold on top of Underscores (build config, `webpack.config.js`, PHPCS config, `.gitignore`, `inc/` module structure) and restored Underscores files that were missing from my download. |
| Phase 3: CPT, taxonomy, meta | **I wrote the CPT, taxonomy, default terms and meta registration** in my editor, following Claude's step-by-step guide (which included reference code). Claude helped me debug (my code was in a misnamed file) and pointed out WordPress coding-standard issues. Claude generated the **seeder** (admin page + WP-CLI command) and the placeholder seed images. |
| Phase 3: React admin metabox | **I wrote the metabox** (PHP registration and the React app: fields, repeater, media picker, styles) following Claude's guide and reference code, and tested it in the editor. Claude reviewed it and fixed three bugs: a hook registered inside its own callback, the missing enqueue/save handlers, and an `\|` vs `\|\|` typo. |
| Phase 4: routing | **I wrote the routing** (rewrite rules, request filter, term links, slug guards, templates, titles, breadcrumbs) following Claude's guide and reference code, and tested every URL case. Claude reviewed it. |
| Phase 5: card and detail page | **I wrote the tracking helper, program card and detail page** following Claude's guide and reference code, and tested them. Claude reviewed them. |
| **Phase 7: Interactivity API filter** | The Interactivity API was **new to me**. I built the server side (render helper, REST endpoint, filter bar, listing template) from Claude's guide; **Claude wrote the Interactivity API JavaScript store** and the filter styles directly into the theme, and explained how directives, derived state and server-side directive processing work in a classic theme. |
| Lead form popup | **I defined the feature**: the fields and options, the validation rules (including Indian phone numbers), the consent text with an admin-selectable privacy page, the thank-you message, and that "Apply now" and "Enquire now" open the same popup. Claude generated the code to that specification (popup markup, Customizer option, validation JavaScript, styles); I tested it and it was restyled to the Figma design in Phase 6. |
| **Phase 6: Figma design** | **Built with Claude Code using the Figma connector**: design tokens, fonts, header, footer, home page sections, the hero slider, and restyling of the existing components to match the design. |
| Phase 8: click tracking | Claude generated the delegated click listener, the `POST /programs/v1/track` endpoint with validation and rate limiting, the log writer and the log cleanup cron, and tested the validation logic. I tested it end to end on my site (browser, `curl`, log file, 403 check). |
| **Git commit messages and PR descriptions** | **Written by AI** (Claude), then used by me. |
| **README** | **Written and updated by AI** (Claude) from the actual code, Git history and my real log file. |

Everything AI produced was run, tested and reviewed by me on my local site before it was merged.

## Review prompt

This is the prompt for a final AI security and code-quality review of the theme, run in Claude Code in the theme folder. Any fixes from it go through a separate `fix/` branch and pull request.

```text
You are a senior WordPress theme developer and a WordPress security reviewer. You know the
WordPress Coding Standards (WPCS 3), the WordPress security APIs, the REST API, the
Interactivity API, @wordpress/scripts, and web accessibility (WCAG 2.2 AA).

Context
- This folder is a classic WordPress theme (built on Underscores) for a recruiter's practical
  test. Read README.md and TASK-UNDERSTANDING.md first for the requirements and decisions.
- Rules from the brief: no third-party or custom plugins (everything lives in the theme);
  sanitize input, escape output, nonces and capability checks wherever needed; no
  query_posts(), no hardcoded URLs or IDs, no jQuery on the frontend; follow WordPress
  coding standards.
- Key files: inc/*.php, inc/admin/*.php, template-parts/**, *.php templates in the root,
  src/admin/*, src/frontend/*, src/interactivity/view.js. Ignore build/, vendor/, node_modules/.

Part 1: Security audit
Review every PHP and JS file. Check at least:
1. Output escaping: every echo/print of dynamic data uses the right escaping function
   (esc_html, esc_attr, esc_url, wp_kses_post, wp_json_encode inside esc_attr). Flag every
   phpcs:ignore and confirm the reason is valid.
2. Input handling: $_POST/$_GET/$_SERVER and REST parameters are unslashed, sanitized and
   validated before use; JSON bodies are size-limited and validated key by key.
3. Authorization: nonce + current_user_can() on every save handler, admin action and
   admin-post handler; every register_rest_route() has an explicit permission_callback, and
   public endpoints are justified and protected (validation, size and rate limits).
4. Data exposure: register_post_meta() auth_callback and show_in_rest schemas; no private data
   in REST responses; the tracking log stores no personal data (IP, email, cookies, query
   strings).
5. File system: the tracking log path cannot be manipulated by a request, the log folder is
   protected (.htaccess + index.php; note the nginx rule), writes use LOCK_EX and fail
   gracefully, cron cleanup only deletes the intended files.
6. Routing: the request filter and slug guards cannot be abused to load unintended content;
   404s stay real 404s.
7. JavaScript: no innerHTML with untrusted data (confirm the filter's innerHTML only receives
   server-escaped markup), no eval, safe JSON.parse with try/catch, tracking can never block
   navigation.
8. Admin React app: data from data-initial is parsed safely; the media picker only stores
   attachment IDs.

Part 2: Code quality
1. Run composer run lint:wpcs, npm run lint:js and npm run lint:css; list and fix every issue.
2. WordPress best practices: correct hooks and priorities, prefixed functions and globals,
   translation functions with the university-theme text domain and translators comments,
   no direct database queries, efficient WP_Query arguments (no_found_rows, fields),
   no N+1 queries in loops.
3. Remove dead code (for example functions that are no longer called) and duplicated logic.
4. Accessibility: headings order, labels, aria attributes, focus management in the dialog,
   keyboard use of the slider and filter, alt text, colour contrast of the Figma tokens.
5. Performance: assets only load where needed, images use wp_get_attachment_image (srcset,
   lazy loading), the script module only loads on listing pages.

Part 3: Documentation
1. Every PHP function has a complete DocBlock: one-line summary, @param with type and
   description for every parameter, @return with type and description of the response
   (including WP_Error cases and HTTP status codes for REST callbacks).
2. Every JS function has a JSDoc block with @param and @return.
3. Each file starts with a header comment saying what the file is responsible for.
4. Add short inline comments only where the reason for the code is not obvious.

Output
1. A findings table, grouped by severity:
   - Critical: exploitable security issues or data loss.
   - Medium: security hardening, broken requirements, WPCS errors, accessibility failures.
   - Low: code quality, naming, documentation, minor performance.
   For each finding: file and line, what is wrong, why it matters, and the exact fix.
2. Then apply the fixes: Critical and Medium first, then Low. Keep each change small and
   behaviour-preserving, and do not change public function names, hooks, REST routes,
   the data-track payload format or the log line format.
3. After fixing, run the linters again and confirm they pass, and list anything you chose
   not to change with the reason.
4. Suggest a commit message for each group of fixes (conventional commits: fix:, refactor:,
   docs:, style:).
```
