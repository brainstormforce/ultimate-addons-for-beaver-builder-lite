# Module: core (`classes/`)

The plugin's engine room: bootstrap, static options cache, admin settings, analytics/cron, cloud templates, global styling, WPML, icon fonts, and BB compat shims.

Read `architecture.md` in this folder before changing this module.

## Rules

- Read module/branding/global options from the static cache `UABB_Init::$uabb_options` (`class-uabb-init.php:168`), not `get_option()` in hot paths.
- After writing a cached option, call `UABB_Init::set_uabb_options()` to refresh the static cache (`class-uabb-admin-settings.php:527`, `uabb-global-settings.php:132`). A new cached key must also be registered in that method's array (`class-uabb-init.php:169`) or reads throw undefined-index.
- Every WP-AJAX handler verifies a nonce AND `current_user_can( 'manage_options' )` (`class-uabb-iconfonts.php:41`, `class-uabb-cloud-templates.php:258`). There are no `wp_ajax_nopriv_*` endpoints.
- `FLBuilderAJAX::add_action()` handlers only get BB's login + nonce + `edit_post` check, so any handler that changes site-wide state must check a capability itself (`save_uabb_global_settings` uses `delete_others_posts`, matching BB's own global settings save).
- Do not redefine the branding constants `UABB_PREFIX` / `UABB_CAT` — set once in `set_constants()` (`class-uabb-helper.php:56`).
- Never pass a user-supplied image URL to `getimagesize()`, `wp_get_image_editor()` or `file_exists()`. Resolve it with `get_local_image_path()` (http(s), site roots, realpath containment, image extensions, a null-byte guard before `realpath()`, and files under a deny-all `.htaccess` refused) or fetch it with `download_remote_image()` (`wp_safe_remote_get`, 5 MB cap with truncated responses rejected; the temp file ends in `.tmp`, so pass `array( 'mime_type' => wp_get_image_mime( $tmp_file ) )` to `wp_get_image_editor()` or WP picks Imagick without a format check and the crop fails on hosts whose Imagick lacks that format), both in `class-uabb-helper.php`. Same-site URLs are never fetched over HTTP — a local image is read from disk or not used, so the server never requests itself and a local SVG does not re-download each render.

## Gotchas

- `image-icon`, `uabb-separator`, `uabb-button` are force-enabled regardless of the saved modules list (`class-uabb-helper.php:602`). They are hard dependencies — code trying to disable them via the option will find they still load.
- Two-phase init ordering: `init` priority 10 loads globals/fields/textdomain; priority 40 runs WPML, icon fonts, and `load_modules()` (`class-uabb-init.php:112-114`). Modules depend on globals already being loaded — reordering breaks registration.
- Multisite opt-in storage split: `uabb_usage_optin` is written via `FLBuilderModel::update_admin_settings_option()` (`class-uabb-admin-settings.php:513`) but read via plain `get_option()` (`:63`). On multisite these can target different stores — cron/opt-in can silently disagree.
- First-run icon copy is gated by the one-shot option `_uabb_enabled_icons` (`class-uabb-iconfonts.php:64`); "Reload Icons" just deletes it. If BB's cache dir is wiped but the option survives, icons vanish until reload.
- Builder menu items must be added via the PHP `fl_builder_main_menu` filter: an `'event'` item whose `eventName` JS hooks with `FLBuilder.addHook` (`UABBGlobalSetting::add_main_menu_item()`), or a `'link'` item in `$views['help']` (`add_help_menu_items()`). The old `actions-lightbox-settings` JS hook no longer fires on BB 2.x, so items added that way never show. BB prints menu `label`/`url` unescaped, so escape them in PHP. The `help` view is absent in BB's simplified UI (users without Unrestricted Editing), so guard with `isset()`.
- Settings forms may only use field types that exist: BB core types or ones registered in `fields/_config.php`. `uabb-toggle-switch` was removed from Lite, so a field using it renders as a bare label. The global settings form now uses `select`; `objects/fl-nested-form-button.php` still references it twice.
- `assets/js/uabb-builder.js` runs inside the builder iframe, but BB 2.x renders settings panels in the parent document. Delegate panel events on `$( 'body', window.parent.document )`, as BB does; a plain `$( 'body' )` binding never fires.
- Beaver Builder guards are load-bearing: `UABB_Init` aborts all loading if `FLBuilder` is absent (`class-uabb-init.php:27`), and `FL_BUILDER_VERSION` is defensively defined to `''` if unset (`class-uabb-compatibility.php:11`). Do not remove these.

## After changes

- Boundary, rule, or reasoning changed? Update `architecture.md` in the same change.
- Not for internal refactors that change nothing a caller can observe.
- New architectural decision? Add an ADR under `docs/decisions/`.
- Run: `composer run lint` and `composer run phpstan`
