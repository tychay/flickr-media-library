## Context

Findings from the live site (2026-12-11):

- `image_downsize(7243, 'Medium 640')` is correct (`_z.jpg`, 480×640). The bug is later:
  `attachment_inject_srcset_srcs()` (hooked to `wp_get_attachment_image_attributes` when the
  `image_use_picturefill` setting is on, as it is live) overwrites `src` with the `Thumbnail` (`_t`)
  URL ("3. Replace src with small image") and enqueues picturefill 2.3.1. That was a 2015
  progressive-load trick for browsers without `srcset`.
- Jetpack (network-active) Photon then rewrites `src` to `i0.wp.com/…_t.jpg?resize=480,640`.
  Headless Chrome shows in-post images sharp, because the browser uses `srcset`. Readers that use
  only `src` get the upscaled thumbnail.
- `filter_wp_get_attachment_metadata()` emulates metadata whose `sizes` entries have `src` but no
  `file`. `wp_get_attachment_image()` → `wp_calculate_image_srcset()` reads `$image['file']`
  → warnings at media.php:1570/1592. FML then overwrites the core srcset anyway.
- `extract_html_attributes()` line 1386 parses attributes with `#…(.*?)…#i`; a value with a newline
  doesn't match, so the words of the value become attributes.
- `terry2k11-theme/single-fml_photo.php` is a copy of Twenty Fifteen's `single.php`. It calls
  `twentyfifteen_entry_meta()`; the parent is now Scrawl (`scrawl_posted_on()` in `inc/template-tags.php`).

## Goals / Non-Goals

**Goals:** right-sized `src`; no picturefill; no core warnings; intact attributes; photo pages
render; every old post still renders.

**Non-Goals:** featured image, captions (change 2); settings-page cleanup (the picturefill option
label stays, see Decisions); restyling the photo page beyond what Scrawl gives; PHP 8 deprecation sweep
of the whole plugin (only what these paths hit).

## Decisions

1. **src = `image_downsize()` result; FML keeps writing `srcset`/`sizes`.** Delete step 3 (src
   replacement) and step 5 (`wp_enqueue_script('picturefill')`) in `attachment_inject_srcset_srcs()`;
   stop calling `register_picturefill_script()`. The `image_use_picturefill` setting keeps gating
   the srcset filter, so behaviour with it off is unchanged; its meaning is now "add srcset".
   Rejected: keeping picturefill (no supported browser needs it); letting core build srcset
   (core assumes files under uploads/; Flickr URLs don't fit `_wp_upload_dir()` paths). ADR-0001.
2. **Stop core srcset from reading FML metadata:** add a `wp_calculate_image_srcset_meta` filter
   that returns metadata without `sizes` for `fml_photo` posts, so core returns `false` early.
   Rejected: adding a fake `file` to each size (core would build wrong uploads/ URLs, then FML
   overwrites them: two code paths for one result).
3. **Regex flag:** `#…#is` on the attribute regex at line 1386 (`s` lets `.*?` cross newlines).
4. **Theme:** in `single-fml_photo.php`, replace `twentyfifteen_entry_meta()` with
   `scrawl_posted_on()` guarded by `function_exists`, so a future parent switch degrades instead of
   fatals. Text domain strings left as-is (they fall back to English).
5. **Deploy = copy, test, then commit** (ADR-0002): rsync the plugin files (no `.git`, `openspec/`,
   `adr/`, `.claude/`, `.tokensave/`, `CLAUDE.md`) into the live checkout, test, then commit and push
   to GitHub `master` and `git pull` on the droplet so the checkout is clean at the new commit.
   Rollback before commit: `sudo -u ubuntu git -C <plugin> checkout -- . && git clean -fd`
   (restores a5fb6a9). After: `git checkout a5fb6a9`. Theme rollback: same, in the theme checkout.

## Risks / Trade-offs

- [Photon now proxies a bigger `src`] → more bytes only for `src`-only readers; browsers still pick from `srcset`.
- [Bringing live up to GitHub master adds 4c1509e map-template tweaks] → only affects `[fmldata]` map
  templates; covered by the 57-post sweep.
- [thesimplist-isabelle theme may also have an `fml_photo` template] → check its pages in the sweep.
- [Multisite: one plugin checkout serves three sites] → baseline all three before deploy.
