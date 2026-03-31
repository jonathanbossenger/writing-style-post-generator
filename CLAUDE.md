# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Build Commands

```bash
npm start       # Development mode with file watching
npm run build   # Production build (JS + CSS)
```

PHP dependencies managed via Composer. WordPress Coding Standards (`wpcs`) is available as a dev dependency.

## Architecture

This is a WordPress plugin demonstrating the **WordPress AI Client** library (`wordpress/wp-ai-client`). It provides an admin tool (under Tools menu) for generating blog posts using AI and analyzing existing posts to extract reusable writing style instructions.

### Backend (PHP, procedural)

All PHP functions are prefixed `writing_style_post_generator_*`. The includes are organized by concern:

- **`abilities.php`** — Registers three AI Client abilities: `generate-post`, `generate-writing-style`, `get-writing-style`. These are the entry points the React UI calls.
- **`content.php`** — Text generation via `AI_Client::prompt()`, writing style analysis, and options storage for style instructions.
- **`post.php`** — Orchestrates post generation (content + image + `wp_insert_post`) and returns `WP_Error` on failure.
- **`image.php`** — AI image generation and conversion of base64 images to WordPress media attachments.
- **`admin.php`** — Registers the admin submenu page, enqueues the React bundle and WordPress abilities scripts.
- **`ai-client.php`** — AI Client initialization with a 120-second request timeout.

The main plugin file (`writing-style-post-generator.php`) loads the autoloader and wires all hooks.

### Frontend (React)

Source in `src/`, built output in `build/`. Uses `@wordpress/scripts` for bundling.

- **`components/settings-page.jsx`** — Single-page admin UI with two tabs: "Generate Post" (title + prompt form) and "Writing Style" (post selector + style analysis). Uses WordPress DataForm component and the abilities JS API to invoke registered abilities.

### Data Flow

1. User triggers an ability from the React UI
2. The ability callback invokes `AI_Client::prompt()` with `generate_text()` or `generate_image()`
3. Writing style instructions are stored/retrieved via `get_option()`/`update_option()` with key `writing_style_post_generator_writing_style`
4. Generated posts are created as drafts via `wp_insert_post()`
