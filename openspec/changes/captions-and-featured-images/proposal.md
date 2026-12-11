## Why

New posts (first: the slot-superchis post) need Flickr photos with captions in Terry's format
and a Flickr photo as the featured (hero) image, without uploading copies to WordPress. FML can
already render an `fml_photo` as a featured image (Scrawl asks for 2000×1500, FML serves Flickr's
2048 size), but creating an `fml_photo` needs the admin UI, and its caption template doesn't match
Terry's format: the place comes out "Montclair, California, United States" instead of
"Montclair, Oakland, California", the lens line repeats the model, and the exposure reads
"0.017 sec (1/60) @ f/2.2, iso320".

## What Changes

- **Caption cascade** (Terry, 2026-12-11): a caption written in the post wins (blog-sync writes
  that, top of the cascade, separate change in tools/blog-sync). Otherwise FML builds the caption from
  the top block of the Flickr description, which `tools/flickr-photos` already writes in Terry's
  format, private-zone place names included. If the description has none, the upgraded
  `terry_photo_format` EXIF template is the last fallback.
- **Caption marker** (Terry's idea, made opt-in): `<!--fml:caption-->` inside a caption wrapped by
  `[fmlmedia]` is replaced at render time with the photo's FML caption (the cascade below). No marker:
  FML leaves the caption alone. Opt-in because the 56 old posts hold static Flickr text without a marker
  and would show it twice under an opt-out rule.
- New template variable `FLICKR_DESCRIPTION_HEAD` and `CAPTION_CASCADE`; new template `caption_cascade`;
  the default `fml_photo` caption (`post_excerpt_default`) uses it.
- `terry_photo_format` upgraded to the 2026 layout: short lens name, `1/60sec @ ƒ2.2, ISO320, 2.2mm (24mm)`.
- **WP-CLI** `wp fml import <flickr-id|url>...`: creates or refreshes the `fml_photo` and prints its
  post ID, so blog-sync can set `featured_image` and write `[fmlmedia id=…]` without the admin UI.
- PHP 8 fixes on import: `session_start()` after headers (CLI), `Undefined array key "clean"`.

Deferred: blog-sync side (vault image syntax, caption HTML, featured image from a Flickr URL);
the featured-image caption (Scrawl's hero is a CSS background, so `post_thumbnail_html` never runs).

## Capabilities

### New Capabilities
- `photo-caption`: how an `fml_photo` caption is chosen and formatted.
- `media-import`: creating/refreshing `fml_photo` posts from Flickr IDs without the admin UI.

### Modified Capabilities
- None.

## Impact

- `include/class.fml.php`: template variables, default templates/settings, `_wp_read_image_metadata` exif keys.
- `include/class.flickr.php`: session start guard.
- New `include/class.fmlcli.php` (loaded only under WP-CLI).
- Live data: the stored `flickr-media-library` option (templates, `post_excerpt_default`) gets the
  new template and setting; existing `fml_photo` captions are not rewritten (old posts hold static caption HTML).
