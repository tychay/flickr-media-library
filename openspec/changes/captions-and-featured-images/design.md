## Context

- `fml_photo` caption = `post_excerpt`, built at import from `post_excerpt_default`
  (live: `[fmldata template="terry_photo_format"]`) and refreshed by `caption_update()`.
- Old posts (2015–2017) wrap core captions: `[fmlmedia id=N …][caption …]<a><img></a> STATIC TEXT[/caption][/fmlmedia]`.
  The static text was the photo's excerpt when inserted. FML rewrites only the `<a>`/`<img>`.
- The Flickr description is stored in the photo's `post_content`. `tools/flickr-photos` writes it in Terry's
  layout: optional `Blogged in …` line, `<b>title</b>`, place, `<i>camera, lens</i>`, exposure, then a rule of
  52 underscores and Terry's words.
- Template engine: `{{?VAR}}…{{/?VAR}}` uses a greedy `(.+)`, so two conditions on one variable swallow
  each other. A cascade can't be written in template syntax; it goes in PHP.
- Templates and settings are stored in the `flickr-media-library` option; code defaults apply only to missing keys.
- Import from WP-CLI works (`FML::create_media_from_flickr_id`, post 7855) but warns: `session_start()` in
  `class.flickr.php:124` (headers already sent under CLI) and `Undefined array key "clean"` (`class.fml.php:2344`,
  Focal Length has no `clean`).

## Goals / Non-Goals

**Goals:** caption cascade; opt-in marker; EXIF template in the 2026 layout; `wp fml import`; no import warnings.

**Non-Goals:** blog-sync syntax and writer (tools/blog-sync change); featured-image caption (Scrawl hero is a CSS
background); rewriting captions of existing `fml_photo` posts or old posts; template-engine rewrite.

## Decisions

1. **Cascade in PHP.** `FLICKR_DESCRIPTION_HEAD` = description lines before the first line of ≥10 underscores,
   minus a leading `Blogged in` line, trimmed, joined with `<br />` (no newlines, so `wpautop` leaves it alone).
   `CAPTION_CASCADE` = head if non-empty, else `template_parse('terry_photo_format')`. Template
   `caption_cascade` = `{{CAPTION_CASCADE}}`; `post_excerpt_default` = `[fmldata template="caption_cascade"]`.
   Rejected: template-syntax cascade (greedy regex); a PHP port of flickr-photos' formatter as the main path
   (two formatters, and private-zone place names live only on Terry's Mac).
2. **Marker is opt-in** `<!--fml:caption-->`, replaced in `_shortcode_return()` with the photo's `post_excerpt`.
   Rejected: opt-out comment (Terry's first idea): 56 old posts would double up unless all were edited first. ADR-0003.
3. **EXIF fallback** gets new image_meta keys from Flickr's raw EXIF: `exposure_raw` ("1/60"), `aperture_raw` ("2.2"),
   `focal_length_raw` ("2.2", without " mm"), `focal_length_35_raw` ("24"), `camera_short` (camera_clean minus "Apple "),
   `lens_short` (lens minus the repeated model). `terry_photo_format` becomes:
   `<b>title</b><br />place<br /><i>camera_short, lens_short</i><br />{exposure_raw}sec @ ƒ{aperture_raw}, ISO{iso}, {fl}mm ({fl35}mm)`
   with place = locality, region (no country), as Flickr writes it. Only photos imported or refreshed after the change have
   the new keys; the template degrades (lines drop out via conditions) for older metadata.
4. **Stored option migration.** On settings load, add missing template keys from code defaults (non-destructive). The
   deploy task replaces the stored `terry_photo_format` and sets `post_excerpt_default` with `wp eval`, after saving the old
   option to a file for rollback.
5. **WP-CLI** `wp fml import <id|url>...` in `include/class.fmlcli.php`, registered only `if ( defined('WP_CLI') && WP_CLI )`.
   URL → ID via the existing `extract_flickr_id()` / photo-URL regex. Prints post IDs; `WP_CLI::error` on failure.
6. **Warnings:** start the session only if `PHP_SAPI !== 'cli' && !headers_sent()`; read `clean` with `?? raw`.

## Risks / Trade-offs

- [Description edited on Flickr after import] → caption is stale until refresh (`wp fml import` again refreshes). Same as
  title/size data today.
- [Marker text in a non-FML caption] → left as an invisible HTML comment; harmless.
- [Option migration overwrites Terry's stored `terry_photo_format`] → old value saved to a file first; rollback = `wp option update`.
- Rollback for code: same as ADR-0002.
