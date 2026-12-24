# WordPress project blueprint (from the Roha Health build)

How the Roha site (`wp/wp-content/themes/roha-health-child`) is put together, written so the same structure can be reused on the next WordPress project.

Throughout, `roha` / `ROHA` is the project prefix. On a new project, swap it for the client's prefix (`aza_`, `AZA_`, `field_aza_…`). Every function, constant, ACF key and CSS class prefix below follows that rule.

> Related skills already automate parts of this: `wp-scaffold` (project folder), `site-to-php` → `php-to-wp-theme` (static site to classic theme), `wp-acf-components` (componentise a theme with ACF, Section Order and the builder set). This file is the human-readable reference for the finished shape.

---

## 1. Core ideas

1. **Classic PHP theme, no block theme, no page-builder plugin.** WordPress is the CMS; ACF Pro is the editing UI.
2. **One partial per page section.** Each page template only lists its sections; the markup lives in `components/{page}/{section}.php`.
3. **Every piece of copy is an ACF field with a hard-coded fallback.** The page looks finished on a fresh install with empty fields, and editors overwrite whatever they need.
4. **Editors control section order and visibility** per page with a "Section Order" repeater.
5. **A shared library of builder components** (flexible content) can be added to any page and slotted in among the fixed sections.
6. **Site-wide content (footer, form email settings) lives on ACF options pages**, registered in PHP.
7. **Menus are real WordPress menus** with code fallbacks, so nothing breaks before an admin sets them up.
8. **Forms are hand-built**, post to `admin-post.php`, store every submission as a private post and then email it.

---

## 2. Project folder layout

```
<client>-website/
├── .gitignore              # tracks only our code under wp/ (see below)
├── docs/
│   ├── ROADMAP.md          # session log (dated) + "Next steps" checklist
│   └── correspondence/     # client emails/notes worth keeping
├── theme/                  # design iterations before WordPress
│   ├── theme-1 … theme-6   # static HTML/PHP versions, each a step forward
│   └── theme-7-wp          # last static version, already split into components/
├── comingsoon/             # standalone holding page used before launch
├── _backups/               # dated snapshots of a component before a risky change
└── wp/                     # the WordPress install (core not tracked)
    └── wp-content/
        ├── themes/
        │   ├── <client>-child/        # the real theme
        │   └── <client>-maintenance/  # minimal fallback theme (no ACF, no CPTs)
        └── mu-plugins/                # site rules that must survive migrations
```

`.gitignore` tracks only themes and mu-plugins. Core, plugins and uploads come from WordPress.org or the live site (All-in-One WP Migration):

```gitignore
wp/*
!wp/wp-content/
wp/wp-content/*
!wp/wp-content/themes/
!wp/wp-content/mu-plugins/
wp/wp-content/themes/twenty*/
wp-config.php
*.wpress
```

---

## 3. Theme file layout

```
<client>-child/
├── style.css               # theme header only
├── functions.php           # bootstrap: constants, requires, setup, menus, assets, admin rules
├── header.php              # navbar + off-canvas sidebar, both wp_nav_menu()
├── footer.php              # footer from the Footer Settings options page + nav JS
├── front-page.php          # home: roha_render_ordered_sections( 'home_sections_order', … )
├── page.php                # default template: the_content() + builder components
├── page-builder.php        # "Page Builder" template: builder components only
├── page-{slug}.php         # one per designed page, each with "Template Name:"
├── single-{cpt}.php        # one per custom post type, built from components/common
├── archive.php, category.php, search.php, 404.php, index.php
├── inc/
│   ├── post-types.php      # every CPT + taxonomy, term seeding, one-time rewrite flush
│   ├── footer-fields.php   # Footer Settings options page + local field group
│   ├── form-entries.php    # form backend: entries CPT, Form Settings, mail transports
│   ├── contact-form.php    # one handler file per form
│   ├── newsletter-form.php
│   ├── career-form.php
│   ├── gallery-fields.php  # local field groups for a CPT (built from PHP helper functions)
│   └── vacancy-fields.php
├── components/
│   ├── builder/            # shared flexible-content components
│   │   ├── render.php      # render loop, Section Order dispatcher, row picker
│   │   ├── buttons.php     # shared button-repeater renderer
│   │   ├── builder.css     # all builder styles, classes prefixed rb-
│   │   └── {layout}.php    # one file per flexible-content layout name
│   ├── common/             # partials shared by single/archive templates
│   ├── home/               # one folder per page …
│   │   └── hero.php …      # … one file per section
│   └── {page}/{page}.css   # that page's own CSS, next to its sections
├── acf-fields*/            # exported ACF JSON (import via Custom Fields → Tools)
├── assets/                 # css/, js/, images/, fonts/, data/ (default CSVs)
└── venobox/                # vendor lightbox
```

---

## 4. Naming conventions

| Thing | Pattern | Roha example |
|---|---|---|
| Functions | `{prefix}_{verb}_{thing}` | `roha_render_ordered_sections()` |
| Constants | `{PREFIX}_THEME_DIR`, `{PREFIX}_THEME_URI` | `ROHA_THEME_DIR` |
| Page template | `page-{slug}.php` with `Template Name: {Title}` | `page-services.php` / `Services` |
| Component | `components/{page-slug}/{section}.php` | `components/services/hero.php` |
| ACF group key | `group_{prefix}_{page}` | `group_roha_services` |
| ACF field name | `{page}_{section}_{field}` | `services_hero_heading` |
| ACF field key | `field_{prefix}_{page}_{section}_{field}` | `field_roha_services_hero_heading` |
| ACF tab key | `field_{prefix}_{page}_tab_{section}` | `field_roha_services_tab_hero` |
| Section Order field | `{page}_sections_order` | `services_sections_order` |
| Builder layout | layout `name` = partial filename | `cta` → `components/builder/cta.php` |
| Builder field keys | `field_{prefix}_pbv2_{layout}_{field}` | `field_roha_pbv2_cta_heading` |
| PHP variables in partials | `$roha_{page}_{section}_{field}` | `$roha_services_hero_lede` |
| CSS | page prefix per page; `rb-` for builder | `.services-hero`, `.rb-cta` |
| Options page slug | `{prefix}-{name}-settings` | `roha-footer-settings` |

Field **names** are unique per page (prefixed with the page) so two pages never share a meta key. Field **keys** are global in ACF, so they must be unique across the whole site.

---

## 5. `functions.php` bootstrap order

1. `ABSPATH` guard, then `define( 'ROHA_THEME_DIR', get_stylesheet_directory() )` and `ROHA_THEME_URI`.
2. `require_once` every `inc/*.php` file, then `components/builder/render.php`.
3. Register the builder row picker for every page's Section Order select (see 7.3).
4. `after_setup_theme`: theme supports (`title-tag`, `post-thumbnails`, `html5`, `custom-logo`) and `register_nav_menus()`.
5. Menu helpers: flatten-on-save, fallbacks, `roha_nav_menu_name()`.
6. `roha_asset_version()` + `wp_enqueue_scripts`.
7. `roha_page_url( $slug )`, the single helper every hard-coded link goes through.
8. Admin rules: classic editor policy, hide Posts, ACF admin allow-list, restricted admin menus.

### Assets

- Vendor CSS first, the theme's own design system (`assets/css/roha-custom.css`) **last**, so it wins.
- Cache-bust local files by modified time:

```php
function roha_asset_version( $relative_path ) {
	$file = ROHA_THEME_DIR . $relative_path;
	return file_exists( $file ) ? filemtime( $file ) : '1.0.0';
}
wp_enqueue_style( 'roha-custom', ROHA_THEME_URI . '/assets/css/roha-custom.css', array( 'roha-style' ), roha_asset_version( '/assets/css/roha-custom.css' ) );
```

- Brand colours are CSS variables in `:root` in `roha-custom.css` (`--roha-structure`, `--roha-primary-action`, …). Components and builder CSS only use the variables, so re-skinning is one file.
- Each page template inlines its own CSS plus `builder.css`:

```php
<style>
<?php require ROHA_THEME_DIR . '/components/services/services.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>
```

---

## 6. Page templates and components

### Page template

Every designed page is a thin list of sections. Always include `Template Name:`. Without it the page only matches by slug, `_wp_page_template` is never saved, and ACF's `page_template` location rule never shows the fields (this happened on Progress & Milestones).

```php
<?php
/**
 * Template Name: Services
 */
get_header();
?>
<style>
<?php require ROHA_THEME_DIR . '/components/services/services.css'; ?>
<?php require ROHA_THEME_DIR . '/components/builder/builder.css'; ?>
</style>
<?php
roha_render_ordered_sections(
	'services_sections_order',
	array(                                    // section value => partial
		'hero'        => '/components/services/hero.php',
		'centers'     => '/components/services/centers.php',
		'cta'         => '/components/services/cta.php',
	),
	array(                                    // default order before the field is saved
		array( 'section' => 'hero', 'enabled' => true ),
		array( 'section' => 'centers', 'enabled' => true ),
		array( 'section' => 'cta', 'enabled' => true ),
	)
);
get_footer();
```

### Component partial

Read all fields at the top, with fallbacks, then output escaped markup. Section-specific JS goes at the bottom of the same file, only when it's needed.

```php
<?php
/**
 * ========== HERO ==========
 * Content editable on this page's edit screen, Hero tab.
 */
$roha_services_hero_eyebrow = get_field( 'services_hero_eyebrow' ) ?: 'Services';
$roha_services_hero_heading = get_field( 'services_hero_heading' ) ?: 'Every specialty you need,<em>without leaving Ethiopia.</em>';
$roha_services_hero_slides  = get_field( 'services_hero_slides' );
if ( ! $roha_services_hero_slides ) {
	$roha_services_hero_slides = array( array( 'image' => array( 'url' => ROHA_THEME_URI . '/assets/…/placeholder.jpg' ), 'caption' => '…' ) );
}
?>
<header class="services-hero">
	<div class="services-eyebrow"><?php echo esc_html( $roha_services_hero_eyebrow ); ?></div>
	<h1 class="services-h1"><?php echo wp_kses_post( $roha_services_hero_heading ); ?></h1>
	…
</header>
```

Escaping rules used everywhere:

- Plain text: `esc_html()`. Attributes: `esc_attr()`. URLs: `esc_url()`.
- Headings that allow `<em>`: textarea field + `wp_kses_post()`, with "HTML allowed, e.g. `<em>…</em>`" in the field instructions.
- Images: return format `array`, read `['url']`, skip the item when it's empty.
- Links: ACF `link` field (array: `title`, `url`, `target`); add `rel="noopener"` when target is `_blank`.

Form labels and placeholders stay in code (they're functional). Only the copy around a form is ACF.

---

## 7. ACF setup

ACF **Pro** is required (repeater, flexible content, options pages).

### 7.1 Three kinds of field group

| Kind | Location rule | Where defined | Examples |
|---|---|---|---|
| Page group | `page_template == page-{slug}.php` (home: `page_type == front_page`) | ACF JSON imported to the DB (`acf-fields-v3/`) | Services, About, Contact |
| CPT group | `post_type == {cpt}` | Local PHP (`inc/*-fields.php`) or JSON | Vacancy Details, Gallery Item, Press Release Details |
| Options page | `options_page == {prefix}-{name}-settings` | Local PHP, with the page itself | Footer Settings, Form Settings |

### 7.2 Page group layout: tabs

One group per page. The **first tab is always "Sections"** (the order repeater), then one tab per section, in page order, labelled like the section:

```
Services (group_roha_services)
├─ [tab] Sections
│   └─ services_sections_order   (repeater: section select + enabled toggle)
├─ [tab] Hero
│   ├─ services_hero_eyebrow     (text)
│   ├─ services_hero_heading     (textarea, HTML allowed)
│   ├─ services_hero_lede        (textarea)
│   └─ services_hero_slides      (repeater: image, caption)
├─ [tab] Centers
│   └─ …
└─ [tab] CTA
```

Each partial's header comment says which tab edits it ("Content editable on this page's edit screen, Hero tab").

### 7.3 Section Order & Visibility repeater

```json
{
  "key": "field_roha_services_sections_order",
  "label": "Section Order & Visibility",
  "name": "services_sections_order",
  "type": "repeater",
  "layout": "table",
  "button_label": "Add Section",
  "instructions": "Drag rows to reorder sections. Untick Enabled to hide a section without deleting its content. …",
  "sub_fields": [
    { "key": "field_roha_services_section_key", "name": "section", "label": "Section", "type": "select", "required": 1,
      "choices": { "hero": "Hero", "centers": "Centers of Excellence", "cta": "CTA Banner",
                   "builder": "Page Builder Components (all)" } },
    { "key": "field_roha_services_section_enabled", "name": "enabled", "label": "Enabled",
      "type": "true_false", "ui": 1, "default_value": 1 }
  ]
}
```

- Choice values match the keys of the `$partials` array in the page template.
- `builder` renders the whole Page Builder Components field at that point.
- `builder_<N>` renders only row N of it. These choices are added at load time by the row picker (below), so they appear only after a component has been added and the page saved once.
- Register the picker for every page's select key in `functions.php`:

```php
foreach ( array( 'field_roha_services_section_key', 'field_roha_about_section_key', /* … */ ) as $key ) {
	roha_register_page_builder_row_picker( $key );
}
```

### 7.4 Page Builder Components (flexible content)

- One group, `group_roha_page_builder_v2`, one flexible content field `page_builder_v2` (key `field_roha_pbv2`).
- **Location:** an OR rule for every page template, the front page and every CPT, so any page or post can add components.
- **Layouts (21):** hero, cta, rich_text, quote, split_media, feature_grid, stats, tag_cloud, logo_grid, gallery_slider, photo_mosaic, document_list, card_grid, team_grid, contact_block, faq, tabs, newsletter, news_featured, news_archive, news_grid.
- Layout `name` = filename in `components/builder/`. Adding a component means adding a layout and a partial, with no change to the renderer.
- Builder partials use `get_sub_field()`, never `get_field()`. Buttons are a repeater of `{ link, style }` rendered by the shared `roha_render_builder_buttons()`. Themes are a select (`dark` / `brand` / `light`) mapped to a modifier class (`rb-cta--dark`).

`components/builder/render.php` holds the three functions everything uses:

```php
roha_render_page_builder( $field = 'page_builder' );            // whole field, row by row
roha_render_page_builder_row( $field, $index );                 // one row by 0-based position
roha_render_ordered_sections( $order_field, $partials, $defaults, $builder_field = 'page_builder_v2' );
```

Gotcha in `roha_render_page_builder_row()`: let the `have_rows()` loop run to the end and **don't `break`**. ACF keeps a loop stack per field that's only popped when `have_rows()` returns false, so breaking early makes a second call for the same field in the same request render nothing.

Where the builder appears:

- `page.php`: `the_content()` and then `roha_render_page_builder( 'page_builder_v2' )`.
- `page-builder.php`: builder only.
- Designed pages: through `builder` / `builder_<N>` in Section Order.
- `single-{cpt}.php`: between the article body and the "more" block, per post.

### 7.5 Reusing field definitions in PHP

When the same set of sub-fields is used in more than one place, build it with a function that takes a key prefix (field keys must stay unique):

```php
function roha_gallery_photo_section_fields( $key_prefix ) {
	return array(
		array( 'key' => $key_prefix . '_name', 'name' => 'section_name', 'label' => 'Section Name', 'type' => 'text' ),
		…
	);
}
```

### 7.6 Local PHP group template

Always guard on ACF being active and hook `acf/init`:

```php
function roha_register_footer_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}
	acf_add_local_field_group( array(
		'key'      => 'group_roha_footer_settings',
		'title'    => 'Footer Settings',
		'fields'   => array( /* … */ ),
		'location' => array( array( array( 'param' => 'options_page', 'operator' => '==', 'value' => 'roha-footer-settings' ) ) ),
	) );
}
add_action( 'acf/init', 'roha_register_footer_acf_fields' );
```

### 7.7 Field-writing habits worth keeping

- Write `instructions` for editors in plain language, and say what happens when a field is left blank.
- Use `wrapper.width` to put short fields side by side (25/75, 40/30/30).
- Use `conditional_logic` to hide fields that only apply to one option (e.g. Microsoft 365 fields only when the mail method is Microsoft).
- Use `default_value` that matches the code fallback, so the admin and the front end agree.
- Hide the ACF admin from everyone except the developers (`acf/settings/show_admin` filter with an allow-list).

---

## 8. Menus

```php
register_nav_menus( array(
	'primary'          => 'Primary Navigation (horizontal bar)',
	'sidebar'          => 'Sidebar Navigation (side menu)',
	'footer_explore'   => 'Footer - Explore Links',
	'footer_resources' => 'Footer - Resources Links',
	'footer_progress'  => 'Footer - Progress Page Quick Links',
) );
```

- One location per place a menu is shown, with descriptive names, so editors know which is which.
- Every `wp_nav_menu()` sets `'container' => false`, its own `menu_class`, `'depth' => 1` and a `fallback_cb`.
- **Fallbacks** print the same links the design shipped with, built through `roha_page_url( $slug )`, so the site works before menus are assigned.
- **Flat menus enforced:** the theme doesn't render dropdowns, so nested items are reset to top level on save (`wp_update_nav_menu_item` → `_menu_item_menu_item_parent = 0`), and the indent styling is hidden on the Menus screen.
- **Footer column headings come from the menu's own name** (`roha_nav_menu_name( 'footer_explore', 'Explore' )`), so renaming the menu renames the column.

---

## 9. Header and footer

### Header (`header.php`)

- `wp_head()`, `body_class()`, `wp_body_open()`.
- Navbar: logo linking to `home_url( '/' )`, `primary` menu, an "expand menu" button and a sidebar toggle.
- Off-canvas sidebar: logo, close button, `sidebar` menu.
- Navbar/sidebar JS is in `footer.php` (toggle, overlay, scroll lock on both `<html>` and `<body>` for iOS, `.scrolled` class after 60px).

### Footer (`footer.php` + `inc/footer-fields.php`)

All footer content is on an ACF options page, **Footer Settings** (`acf_add_options_page`, capability `edit_theme_options`), read with `get_field( '…', 'option' )` and a fallback for each value:

| Field | Type | Notes |
|---|---|---|
| `footer_logo` | image (url) | falls back to the theme logo |
| `footer_brand_title`, `footer_tagline` | text / textarea | |
| `footer_contact_details` | repeater: `type` (address/phone/email) + `value` | phone → `tel:`, email → `mailto:` via `roha_footer_contact_href()` |
| `footer_social_links` | repeater: `icon_class` (Font Awesome), `label`, `url` | editors add any network, `label` becomes `aria-label` |
| `footer_copyright` | text | prints `© {year} {name}. All rights reserved.` |

Link columns are the `footer_*` menu locations (section 8).

---

## 10. Forms

### Flow

```
components/{page}/form.php
  <form method="POST" action="admin-post.php">
    action=roha_{form}_submit, nonce, honeypot
        │
        ▼
inc/{form}-form.php   add_action( 'admin_post_(nopriv_)roha_{form}_submit', … )
  1. verify nonce             → error "invalid_nonce"
  2. honeypot filled          → pretend success (bot stops retrying)
  3. sanitize + validate      → error "missing_fields"
  4. roha_save_form_entry()   → private roha_form_entry post (never lost)
  5. roha_send_form_notification()
  6. roha_form_redirect( '{form}', 'success' )
        │
        ▼
back to the referring page ?roha_form={form}&roha_form_status=success#{form}-form
  the template shows a notice via roha_form_status( '{form}' ) / roha_form_error_message()
```

### Template side

```php
<?php $status = roha_form_status( 'contact' ); ?>
<section id="contact-form">
	<?php if ( 'success' === $status ) : ?><p class="…--success">Thank you …</p>
	<?php elseif ( 'error' === $status ) : ?><p class="…--error"><?php echo esc_html( roha_form_error_message() ); ?></p><?php endif; ?>
	<form method="POST" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="roha_contact_submit">
		<?php wp_nonce_field( 'roha_contact_form', 'roha_contact_form_nonce' ); ?>
		<div style="position:absolute;left:-9999px" aria-hidden="true">
			<input type="text" name="roha_contact_hp" tabindex="-1" autocomplete="off">
		</div>
		… fields with name="" and required …
	</form>
</section>
```

### Handler side

```php
function roha_handle_contact_form_submit() {
	if ( ! isset( $_POST['roha_contact_form_nonce'] ) || ! wp_verify_nonce( $_POST['roha_contact_form_nonce'], 'roha_contact_form' ) ) {
		roha_form_redirect( 'contact', 'error', 'invalid_nonce' );
	}
	if ( ! empty( $_POST['roha_contact_hp'] ) ) {
		roha_form_redirect( 'contact', 'success' );
	}
	$name  = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	// …
	if ( ! $name || ! is_email( $email ) ) {
		roha_form_redirect( 'contact', 'error', 'missing_fields' );
	}
	$fields = array( 'Name' => $name, 'Email' => $email /* label => sanitized value */ );
	roha_save_form_entry( 'contact', 'Contact — ' . $name, $fields );
	roha_send_form_notification( 'contact', 'New contact form message', $fields, $email ); // $email = Reply-To
	roha_form_redirect( 'contact', 'success' );
}
add_action( 'admin_post_roha_contact_submit', 'roha_handle_contact_form_submit' );
add_action( 'admin_post_nopriv_roha_contact_submit', 'roha_handle_contact_form_submit' );
```

One handler can serve the same form on several pages: the newsletter form is on three pages, and a hidden `source` field records which.

### Shared backend (`inc/form-entries.php`)

- **`roha_form_entry` CPT:** private, `show_ui`, `create_posts => do_not_allow`, `supports => false`. Its edit screen is a read-only view built from meta boxes: Submission Details, Email Notification (sent/failed badge, to, from, transport, error), Submission info, and Submitted By (IP, page, user, browser).
- **List screen:** Form / Email / Notification columns, a filter by form type, "View" instead of "Edit", no Quick Edit, and a **CSV export** (`admin_post_roha_export_form_entries`) with a CSV-injection guard (`roha_csv_safe_cell()` prefixes cells that start with `= + - @`).
- **Meta stored:** `_roha_form_type`, `_roha_form_fields` (label → value), `_roha_form_email`, `_roha_form_visitor`, `_roha_form_delivery`.
- **Form Settings options page:** a notification email per form group (with fallback to the admin email), Debug BCC, a From address for server mail, and **Send Emails Using**: Hosting server / SMTP / Microsoft 365 (Graph API, shared mailbox).
- **Mail transports:** SMTP through `phpmailer_init`; Microsoft Graph through `pre_wp_mail`, so everything still goes through `wp_mail()`. Failures are captured with `wp_mail_failed` and saved on the entry.
- **Secrets** (SMTP password, Graph client secret): encrypted with AES-256-GCM, keyed from `wp_salt( 'auth' )` on save (`acf/update_value`), never shown again (`acf/prepare_field`; a blank field keeps the saved value), and overridable by a `wp-config.php` constant. Because the key comes from the salts, the secret must be re-entered on each site.
- **Debug mode:** a token-keyed transient carries a debug log across the redirect for testing.

### Adding a form on a new project

1. Copy `inc/form-entries.php` as is (rename the prefix).
2. Add `inc/{form}-form.php` with the handler above, and `require_once` it in `functions.php`.
3. Build the template with action, nonce, honeypot, `name` attributes and the status notice, with `id="{form}-form"` on the section.
4. Add a notification-email field to Form Settings if the form goes to a different inbox, and map it in `roha_form_notification_email()`.

Dropdown lists editors maintain (e.g. career departments) can come from a CSV uploaded to an ACF File field, falling back to `assets/data/*.csv`. The reader tolerates Excel's BOM, Windows-1252 encoding and `;` separators (`roha_career_form_csv_rows()`).

---

## 11. Custom post types

All in `inc/post-types.php` (News is still in `functions.php`; move it there next time).

```php
function roha_register_press_release_post_type() {
	register_post_type( 'press_release', array(
		'labels'        => array( /* full label set */ ),
		'public'        => true,
		'show_in_rest'  => true,
		'menu_icon'     => 'dashicons-…',
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		'has_archive'   => false,                       // listing pages are designed Pages instead
		'rewrite'       => array( 'slug' => 'press', 'with_front' => false ),
	) );
	register_taxonomy( 'press_release_category', 'press_release', array( 'hierarchical' => true, 'show_in_rest' => true, /* … */ ) );
}
add_action( 'init', 'roha_register_press_release_post_type' );
```

Habits:

- **Seed default terms** on `init` priority 20 (`if ( ! term_exists() ) wp_insert_term()`).
- **Flush rewrite rules once** per CPT on `init` priority 30, behind an option flag (`roha_{cpt}_rewrite_flushed`), so permalinks work without visiting Settings → Permalinks.
- **Single-term taxonomies** (gallery category, job department) swap the checkbox box for a radio meta box.
- **Listing pages are normal designed Pages** (News & Media, Gallery, Resources …) that query the CPT in a section partial. `has_archive` stays off.
- **`single-{cpt}.php`** is composed from `components/common/` partials (`{type}-header.php`, `-image.php`, `-body.php`, `-more.php`) plus `roha_render_page_builder( 'page_builder_v2' )`.
- **`archive.php`** is a generic fallback that sets eyebrow/heading/subtitle for CPT, taxonomy, author and date archives and reuses `common/archive-hero.php` + `common/archive-loop.php`.
- Roha CPTs: `news`, `press_release`, `media-features`, `gallery_item`, `resource`, `milestone`, `job_vacancy`, plus the private `roha_form_entry`.

---

## 12. Editor and admin rules

- **Classic editor everywhere except article-type CPTs** (news, press_release, media-features, milestone), via `use_block_editor_for_post_type`. Pages are built with ACF, so the block editor would only invite content the theme never shows.
- **Hide the built-in Posts menu** when articles live in a CPT.
- **ACF admin only for developers** (`acf/settings/show_admin` + user ID allow-list).
- **Restricted admins:** hide and URL-block Themes, Widgets, Theme Editor, Plugins, Settings, Tools, Comments and Updates for everyone outside the allow-list; Appearance redirects to Menus. (See section 15: do this with capabilities next time.)
- **mu-plugins** (they travel with All-in-One WP Migration exports, unlike `wp-config.php`):
  - `disable-comments.php`: comments off site-wide.
  - `{client}-lockdown.php`: all auto-updates off, no file editor, no plugin/theme install or update from wp-admin unless `{CLIENT}_ALLOW_FILE_MODS` is defined in `wp-config.php`.
  - One-off migration scripts (e.g. moving old posts into CPTs), removed once done.
- **Maintenance theme:** a minimal theme with no ACF, no CPTs, self-hosted fonts and inline SVG icons, to switch to if the main theme or ACF breaks.

### Plugin set used

ACF Pro (licensed copy, protected by the `wp-plugins` skill), Classic Editor, All in One SEO, Redirection, Simple Custom Post Order, Customizer Export/Import, All-in-One WP Migration, a backup plugin, MalCare, WP 2FA, Akismet, Site Kit, dFlip (PDF flipbooks), WordPress Importer, Copy & Delete Posts.

---

## 13. Workflow that produced it

1. **Static iterations** in `theme/theme-1 … theme-7-wp`. Each folder is a full design pass; by `theme-6` the pages were already split into `components/{page}/`, which made the move to WordPress mechanical.
2. **Static to WordPress:** `site-to-php` → `php-to-wp-theme`.
3. **Componentise and make editable:** `wp-acf-components` (partials, ACF fields with fallbacks, Section Order, builder set, snapshot comparison before and after).
4. **ROADMAP.md as the project memory:** a dated session log (what changed, why, what to deploy) and a "Next steps" checklist. `pick-up` and `handoff` read and write it.
5. **Before a risky change,** copy the affected component into `_backups/{name}-{date}/`.
6. **Deploy** by uploading changed theme files and mu-plugins; content and settings move with All-in-One WP Migration.

---

## 14. New project checklist

- [ ] `wp-scaffold` the project; set the prefix.
- [ ] Copy `.gitignore`; if the repo is public, never commit `wp-config.php` or `.wpress` files.
- [ ] Install ACF Pro + Classic Editor; copy the mu-plugins (comments, lockdown) with the prefix renamed.
- [ ] Theme skeleton: `functions.php` bootstrap, `header.php`, `footer.php`, `page.php`, `page-builder.php`, `components/builder/` (render.php, buttons.php, builder.css, layouts), `inc/footer-fields.php`, `inc/form-entries.php`.
- [ ] Brand tokens in `assets/css/{prefix}-custom.css` `:root`.
- [ ] Menu locations + fallbacks; `{prefix}_page_url()`.
- [ ] For each designed page: `page-{slug}.php` with `Template Name`, `components/{slug}/` partials with fallbacks, `{slug}.css`, an ACF group with Sections tab first, and the select key added to the row-picker list.
- [ ] CPTs in `inc/post-types.php` with term seeding and a one-time flush; `single-{cpt}.php` from `components/common/`.
- [ ] Forms: handler per form, wired template, Form Settings filled in, one test submission per form.
- [ ] Admin rules: classic editor policy, ACF admin allow-list, restricted admins.
- [ ] Maintenance theme and coming-soon page if the launch needs one.
- [ ] `docs/ROADMAP.md` started on day one.

---

## 15. What to do better next time

Problems found on Roha that are worth fixing from the start of the next project:

1. **One source of truth for ACF.** Roha mixes JSON imported into the database (page groups, several `acf-fields*` export folders) with local PHP groups (footer, forms, CPTs). Next time use **ACF Local JSON** (`acf-json/` folder in the theme, loaded via `acf/settings/load_json` / `save_json`), so field groups ship with the theme, are versioned in git, and sync with one click. Keep PHP-registered groups only where code builds the fields (helper functions, conditional defaults).
2. **Keep the user allow-list in one place** (a constant or option), and restrict admins with capabilities (`user_has_cap`) instead of hiding menus. Hidden menus still leave the Customizer and Users reachable, and the hard-coded IDs differ between local and live.
3. **Always add `Template Name:`** to every `page-*.php`, so ACF location rules work (see section 6).
4. **No duplicate headers.** `header-home.php` is identical to `header.php`; only add a `header-{name}.php` when it really differs.
5. **Put every CPT in `inc/post-types.php`** (News is still in `functions.php`).
6. **Watch the `<base href>` tag** in the header (carried over from the static version). It makes relative asset paths work, but it also changes what bare `#anchor` and relative links resolve to. Prefer `ROHA_THEME_URI` for assets and drop `<base>`.
7. **Wire forms completely before launch** (name attributes, action, nonce, honeypot). The career handler existed before its template was wired up.
8. **Consider enqueuing page CSS** with `wp_enqueue_style()` conditionally instead of inlining with `require`. Inlining keeps each page self-contained but the browser can't cache it.
9. **Rate-limit form submissions** (e.g. a per-IP transient). Roha has none yet.
10. **Use separate salts per environment** from day one: they key the encrypted mail secrets.
