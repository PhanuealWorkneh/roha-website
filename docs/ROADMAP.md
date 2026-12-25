# Roha Health website: roadmap

Local site: `http://services/roha-website/wp` · DB `roha_wp2026` · WordPress 7.1.5 · theme `roha-health-child`
Branch at time of writing: `merge-july26-page-update`

---

## Session log

### 2026-12-03: Auto-updates, plugin write lock, SEO audit, admin rules review

**Asked:** Can we turn off auto-updates and restrict who can write plugins? Do we have an SEO page or plugin? What rules are already in `functions.php`?

**Done**
- Added the must-use plugin `wp/wp-content/mu-plugins/roha-lockdown.php`:
  - Turns off **all automatic updates**: core (major, minor, dev), plugins, themes and translations. It also hides the "Enable auto-updates" links.
  - Turns off the **Theme/Plugin File Editor** for everyone (`DISALLOW_FILE_EDIT`).
  - **Blocks installing, updating, uploading and deleting plugins and themes**, plus core updates, from wp-admin, for every user. It works through the `file_mod_allowed` filter, so it also covers AJAX and the REST API. Activating and deactivating installed plugins still works.
  - **To run updates:** add `define( 'ROHA_ALLOW_FILE_MODS', true );` to `wp-config.php`, update, then remove the line.
  - It's a mu-plugin rather than a `wp-config.php` constant because All-in-One WP Migration exports `wp-content` (mu-plugins included) but **not** `wp-config.php`. Don't uncomment the old `// define( 'DISALLOW_FILE_MODS', true );` line in `wp-config.php`. It would override the `ROHA_ALLOW_FILE_MODS` switch.
  - Checked by loading WordPress as an admin. The automatic updater reports as disabled. `edit_plugins`, `edit_themes`, `install_plugins`, `update_plugins`, `delete_plugins` and `upload_plugins` are all false. `activate_plugins` is still true.

**SEO audit (local copy)**
- **All in One SEO 5.0.0.1 is installed but not active**, and it has never been configured (no `aioseo*` options in the database).
- The theme has **no SEO settings page and no meta tags**. It outputs `<title>` through `title-tag` support, but no meta description and no Open Graph or Twitter tags.
- Google Site Kit and Redirection are installed but not active.
- "Discourage search engines" (`blog_public = 0`) is **on locally**. It **must be off on the live site** (Settings → Reading).
- Active plugins (7): ACF Pro 5.8.8, All-in-One WP Migration, Classic Editor, Copy-Delete-Posts, Customizer Export/Import, Simple Custom Post Order, WordPress Importer.

**Existing admin rules in `functions.php` (lines ~360–531)**
- An allow-list of user IDs `[1, 3]` controls three things:
  - Whether the ACF admin menu is shown.
  - Which users get the full admin menu. Everyone else loses Themes, Widgets, the editors, Plugins, Settings, Tools, Comments and Updates.
  - Redirects that stop everyone else opening those pages by URL.
- Findings:
  1. **The comments say "User IDs 1 and 5" but the code says `[1, 3]`.** The list is also duplicated in two places.
  2. **In the local DB, user 3 is a *subscriber*.** That leaves only user 1 (`roha_health`) unrestricted. User 2 (`Communication`, an administrator) is restricted. User IDs on the live site may differ, so check them there.
  3. **These rules hide pages; they don't remove capabilities.** A restricted administrator can still:
     - change theme from the **Customizer** (`customize.php` is allowed);
     - edit **Users**, which means changing user 1's email or password, or creating new admins (`users.php` and `user-new.php` aren't blocked);
     - install or update plugins through AJAX or the REST API. `roha-lockdown.php` now closes this gap.
  4. The comment at line ~353 says "Temporarily disabled" above `roha_hide_default_posts_menu`, but the hook is active.
- `roha-lockdown.php` doesn't conflict with these rules. Note that it blocks plugin updates for users 1 and 3 too, until `ROHA_ALLOW_FILE_MODS` is set.

### 2026-12-03: Microsoft 365 mailer, secret hardening, security test, git clean-up

**Asked:** Send form emails from the Microsoft 365 shared mailbox Roha IT set up (they supplied the app registration's IDs). Test it locally before going live, hide the client secret in the admin panel, run a final security test, and remove `wp-config.php` and the site backup from git.

**Context**
- Microsoft has switched off username/password SMTP for Microsoft 365, so the site sends through the **Microsoft Graph API** instead: Entra app registration → client ID and secret (client-credentials flow) → `/users/{mailbox}/sendMail`.
- Roha's IT provider, Optimum ICT (ticket #M2612 0053), granted `Mail.Send` and **restricted the app to the shared mailbox comms@rohamedicalcampus.com only**. Other mailboxes are out of scope.
- **The client secret expires on 1 December 2028.** After that, form emails stop until IT issues a new secret and it's entered in Form Settings.
- Communication goes through Welela at Roha, not directly to Optimum ICT.

**Done** (all in `inc/form-entries.php`)
- **Form Settings → "Send Emails Using"**: hosting server, SMTP, or **Microsoft 365 shared mailbox**. It replaces the old "Use SMTP" switch, and sites that had SMTP on stay on SMTP. The Microsoft option has four fields: Directory (tenant) ID, Application (client) ID, Client Secret, and Shared Mailbox Address. The Object ID isn't needed.
- **Graph sender** hooked on `pre_wp_mail`, so every `wp_mail()` on the site uses it while Microsoft is selected. It supports To, Cc, Bcc, Reply-To, HTML or plain text, and attachments. The access token is cached for about 55 minutes and retried once on a 401. Failures fire `wp_mail_failed` and are saved on the Form Submission, with hints for 403 (permission) and 404 (mailbox not found).
- **Secrets hardened** (Microsoft client secret and SMTP password):
  - Never sent back to the browser. The field always renders empty with "saved (hidden)", and leaving it blank keeps the saved value.
  - Encrypted at rest with AES-256-GCM. The key is derived from the WordPress salts in `wp-config.php`. If the salts change, the secret has to be entered again.
  - Can live in `wp-config.php` instead (`ROHA_MS_CLIENT_SECRET` / `ROHA_SMTP_PASSWORD`), which locks the field.
- **CSV export:** formula injection fixed (`=`, `+`, `-`, `@` cells get a leading `'`; phone numbers are left alone).
- The sender name recipients see ("RMC Comms") is the **mailbox display name in Microsoft 365**. The website can't change it.

**Tested on local**
- A careers form test was delivered via Graph from comms@ to join@rohamedicalcampus.com. Gmail shows it signed by rohamedicalcampus.com over TLS.
- **Security tests passed:** direct access to theme files, Form Settings and CSV export when logged out, wrong or missing nonces on all three forms, the honeypot, missing fields, Bcc header injection (stripped, so recipients can't be changed), and script/HTML in fields (removed, sent as plain text). The secret never appears in the page or the request body.
- One junk test email ("New career interest: A B", entry #3452) reached join@ during testing and can be deleted.

**Git clean-up**
- **The GitHub repo `PhanuealWorkneh/roha-website` is public.**
- `wp/wp-config.php` and the 347 MB All-in-One WP Migration backup are untracked and in `.gitignore`. Both are kept on disk locally.
- The backup had never been pushed. It was removed from the two unpushed commits (Sept 29, Oct 04) before pushing, so it isn't on GitHub.
- `wp-config.php` (local DB `root` with no password, plus the **local** salts) is still in older public history and on `origin/july-24`. Make sure the live site's salts aren't the same as the local ones.
- Pulling this branch with git on another machine will delete that machine's `wp-config.php`, so back it up first.

**Archived draft (not sent):** [correspondence/2026-12-03-welela-mailbox-name-and-domain.md](correspondence/2026-12-03-welela-mailbox-name-and-domain.md). It asks Roha to rename the mailbox display name to "Roha Health Comms" and covers optionally moving to comms@roha.health.

### 2026-12-03: Mobile responsiveness audit and fixes (whole `roha-health-child` theme)

**Asked:** Do a mobile responsiveness check on each section of each page in the theme, and fix what's broken.

**How it was checked**
- A headless Chrome script (puppeteer-core) loaded all 22 front-end URLs: every page template, one single post of each type, the archive and the 404 page. It ran at **360, 390 and 768 px**.
- For each URL it listed elements that run past the viewport, text that overflows its box, tap targets under 44 px, and how close the first section's heading sits to the fixed navbar. It also took full-page screenshots.
- `html` and `body` both have `overflow-x: hidden`. That hides horizontal scroll but **clips** content, so the check measured elements rather than page width. Leave that global rule in place: removing it affects the sticky and GSAP-pinned sections.
- **Result after the fixes:** 0 overflowing elements on all 22 URLs at all three widths, and no header hidden under the navbar.

**Done** (committed in `11d40280` with the Media Features work; all files under `wp/wp-content/themes/roha-health-child/`)
- **Global (`assets/css/roha-custom.css`, new "MOBILE / TABLET RESPONSIVENESS" block at the end):**
  - Desktop nav links are hidden below 992 px, where the burger takes over.
  - The burger and close buttons are at least 44 px.
  - The sidebar is `min(340px, 86vw)` wide.
  - Home: the hero, stats bar, mission card and ESG pillars stack, and the news and preview cards get mobile padding.
  - The "Read more" link on news cards was cream on white. It's now teal.
  - The newsletter input no longer forces overflow, and the form stacks at 480 px or less.
  - The footer has 2 columns at 560 px or less, with the brand block spanning both.
- **Heroes cleared the fixed navbar** (72 px; 62 px once scrolled):
  - They now have 104 px top padding on mobile.
  - This covers Career, Contact, Gallery, News & Media, Press Release, Progress, Resources, ESG, Services, About and page-builder pages, plus the single Gallery, Milestone and Press headers and `page.php`/`index.php`.
  - On single press releases, the header also overlapped the navbar by 8 px on desktop; that's fixed too.
- **The Hospital:** the green-features grid now uses `minmax(0,1fr)` columns, with 2 columns at 980 px or less and 1 column at 560 px or less. Its inline grid style needs `!important` to override. There are also spacing fixes.
- **ESG:** long download-button labels now wrap instead of running off screen. The carousel dots have a larger tap area.
- **Progress:** the sticky image panel is hidden on mobile, so the timeline showed text only.
  - Each step now carries its own image below 861 px (`scrollytelling.php` and `progress.css`, class `.progress-step-media`).
  - Steps are fully visible on mobile instead of faded.
- **Contact:** the map is a fixed 300 px tall on mobile instead of a squashed aspect ratio.
- **Gallery:** 2 columns at 560 px or less, and category labels wrap.
- **Smaller fixes:**
  - **Career:** the grid uses `dense` packing so it doesn't leave gaps.
  - **About:** mobile spacing and larger dot tap areas.
  - **404:** buttons stack.
  - **Page builder:** news archive items, mosaic, documents, team and tabs all stack properly.

**Content issues found (not changed: they need copy or content decisions)**
- The Progress hero copy says "visual on the right". On mobile the visual is below.
- The address says "1st Floor" on Contact but "6th Floor" in the footer.
- All five footer social icons are LinkedIn icons.
- The Resources hero text starts mid-sentence.
- The Hospital's green-feature cards have no icons set.
- Home's "All News" link shows a double arrow (`→` in the ACF text plus the one the template adds).

---

## Next steps

- [ ] **Decide on the user allow-list:** which users should be unrestricted (the live site's IDs, not local)? Then fix the `[1, 3]` list and its comments, and keep it in one place.
- [ ] **Turn the admin rules from hiding menus into removing capabilities** for restricted users, through a `user_has_cap` filter: `switch_themes`, `edit_users`, `create_users`, `promote_users`, `delete_users`, `install_*`, `update_*`, `delete_plugins`. This closes the Customizer and Users gaps.
- [ ] Optionally make the file-write lock per-user: allow-listed users can update and everyone else can't. (Today it applies to everyone.)
- [ ] **SEO:** activate All in One SEO and run basic setup: title format, a meta description for each page, the XML sitemap, and Open Graph tags with the Roha logo. Consider Site Kit for Search Console.
- [ ] **Live site:** confirm "Discourage search engines" is off.
- [ ] Deploy `roha-lockdown.php` with the next migration and confirm it's listed under Plugins → Must-Use on the live site.
- [ ] Clean up the stale "Temporarily disabled" comment in `functions.php`.
- [x] Microsoft 365 Graph mailer: client secret received, and tested and working on local.
- [ ] **Deploy the mailer live:** upload `wp-content/themes/roha-health-child/inc/form-entries.php`. Then in live Form Settings, set "Send Emails Using" to Microsoft 365, enter the IDs and mailbox, and **type the secret again** (it's encrypted with each site's own keys). Submit one live test form.
- [ ] Live: decide whether to keep **Debug BCC** (it currently copies every submission to personal inboxes on local).
- [ ] Live: confirm the live `wp-config.php` salts differ from the local ones, which are public in git history. If they're the same, regenerate them and re-enter the secret.
- [ ] Send the archived email to Welela when ready: display name "Roha Health Comms", and optionally comms@roha.health.
- [ ] If the mailbox moves to comms@roha.health, update "Shared Mailbox Address" (and join@ if it moves too).
- [ ] Consider making the GitHub repo **private**, or purging `wp-config.php` from history (needs a force push).
- [ ] Optional: rate-limit form submissions (there's no flood protection; recipients are fixed, so it can't be used as an open relay).
- [ ] **Reminder for Nov 2028:** the Microsoft client secret expires on 1 December 2028.
- [ ] **Content fixes from the mobile audit** (ask Welela or Roha comms where needed):
  - [ ] Confirm the correct floor (1st or 6th) and make Contact and the footer agree.
  - [ ] Set the real social links and icons in the footer. All five are LinkedIn today.
  - [ ] Reword the Progress hero ("visual on the right") so it reads on mobile too.
  - [ ] Fix the Resources hero text, which starts mid-sentence.
  - [ ] Add icons to The Hospital's green-feature cards.
  - [ ] Remove the `→` from Home's "All News" ACF text, so only the template's arrow shows.
- [ ] **Check the mobile fixes on a real phone** (iOS Safari and Android Chrome): the sidebar scroll lock, the hero and slider swipes, and the Progress timeline images.
- [ ] Deploy the mobile CSS with the next theme upload: `roha-custom.css`, the page CSS files under `components/` and `components/progress/scrollytelling.php`.
- [ ] **Thank-you email to the person who filled in a form** (added 2026-12-25, to do later). Today the website only emails Roha (`roha_send_form_notification()` in `inc/form-entries.php`); the visitor's address is used only as Reply-To, so the visitor gets no email. Send it from the same mailer (comms@ via Microsoft 365), make the wording editable in Form Settings, and record it on the form entry alongside the Roha notification.
  - [ ] **Contact** (`inc/contact-form.php`): "Thank you, we have received your message", with the subject they wrote.
  - [ ] **Newsletter** (`inc/newsletter-form.php`, used by all three newsletter forms): "Thank you for subscribing".
  - [ ] **Careers, register your interest** (`inc/career-form.php`): the portal already sends the "Registration Confirmation" (HR brief wording, with the REG ID) for website registrations, so the website must not send a second email. Send one from the website only when the portal link is off or the hand-over to the portal fails.
  - [ ] **Home page call-to-action** (`components/home/cta-home.php`): this is not a form. The email box has no name and no `<form>`, so typing in it does nothing. Either make it a newsletter form (so it gets the thank-you email too) or remove it.
  - [ ] **Builder Newsletter block** (`components/builder/newsletter.php`): it posts to an "action URL" the editor types in, or to `#` when that's empty. Point it at the theme's newsletter handler so it's stored, emailed and thanked like the others.
  - [ ] Portal side, for reference: job applications ("Your application for {role}") and talent-pool registrations already send a confirmation to the person. The portal's "We received your message" template only runs for enquiries posted to the portal, and the website's Contact form doesn't post there.
