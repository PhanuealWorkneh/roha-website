# Hero slider fixes — 2026-09-29

Backups of the three files **as they were right before these edits** are in this folder
(`*.bak`). Note: footer.php and roha-custom.css already had other uncommitted changes at
that time, so restore from these backups, NOT with `git checkout` (that would lose those too).

Theme path: `wp/wp-content/themes/roha-health-child/`

## How to revert

Revert everything — copy the backups back over the live files:

```
cp _backups/hero-slider-2026-09-29/footer.php.bak      wp/wp-content/themes/roha-health-child/footer.php
cp _backups/hero-slider-2026-09-29/hero.php.bak        wp/wp-content/themes/roha-health-child/components/home/hero.php
cp _backups/hero-slider-2026-09-29/roha-custom.css.bak wp/wp-content/themes/roha-health-child/assets/css/roha-custom.css
```

(Only do this if nothing else has been edited in those files since; otherwise undo the
individual changes below by hand.)

## Changes

### 1. Scrolling continues to the next section after the last slide — `footer.php` (wheel handler)
- **Before:** `e.preventDefault()` ran on every wheel event over the hero, so on the last
  slide the mouse wheel did nothing, and the user was stuck unless they clicked Discover More.
- **After:** On the last slide + scroll down (or first slide + scroll up), the event isn't
  blocked, so the page scrolls normally. It is still blocked while the last slide is
  animating in (`isAnimating`), so one hard swipe can't skip past the last slide.
- Removed the unused `wheelActive` variable (it was always `true`).

### 2. Slide count is no longer hardcoded to 4 — `footer.php`
- **Before:** `H_SLIDES = 4`, `translateX(-index * 25%)`; CSS `.h-hero-track {width:400%}`,
  `.h-hero-slide {width:25%}`. Adding or removing a slide in ACF broke the slider.
- **After:** `H_SLIDES` = the number of `.h-hero-slide` elements. The JS sets the track width
  (`count × 100%`), each slide's width (`100 / count %`) and the shift (`index × 100/count %`)
  as inline styles. The CSS rules are left as they were; the inline styles override them.
- Note: slide background gradients are only defined for `.slide-bg-0` to `.slide-bg-3` in
  roha-custom.css. A 5th+ slide falls back to the wrapper background colour.

### 3. Timeline dot labels come from the slides — `hero.php` + `footer.php`
- **Before:** fixed JS array `['Intro', 'World-Class', 'Green', 'Education']`, which didn't
  match the slides.
- **After:** `hero.php` adds `data-label="<chapter_label>"` to each slide; the JS builds one
  dot per slide using that label (set with `textContent`, so it can't inject HTML).

### 4. First dot is highlighted on page load — `footer.php`
- **Before:** `goToSlide(0)` returned early because `currentIndex` was already 0, so dot 1
  had no active/reached state until the first slide change 6 seconds later.
- **After:** `goToSlide(index, force)` takes a `force` flag; the page-load call is
  `goToSlide(0, true)`.

### 5. Edge labels stay on screen — `roha-custom.css` (after `.hero-tl-dot:hover .dot-label`)
- The real chapter labels are longer than the old ones, and the first/last dots sit at the
  track edges, so their centred labels would spill off screen. Added:
  ```css
  .hero-tl-dot:first-child .dot-label { left:0; transform:none; }
  .hero-tl-dot:last-child .dot-label { left:auto; right:0; transform:none; }
  ```

### 6. Active timeline label is easier to see — `roha-custom.css` (same spot as #5)
- **Before:** every label used `var(--muted)` (`rgba(86,107,117,0.5)`), which was almost
  invisible on the teal timeline.
- **After:** the active label uses `var(--text-muted)` (`#8A9BA3`) at weight 600. Labels shown
  on hover keep the old colour. Added:
  ```css
  .hero-tl-dot.active .dot-label { color:var(--text-muted); font-weight:600; }
  ```
