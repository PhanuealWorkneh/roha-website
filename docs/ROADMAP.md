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
