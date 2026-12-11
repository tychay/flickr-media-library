## Why

FML (v0.1, 2015) still runs on terrychay.com, now WordPress 7.1.5 / PHP 8.5.4 with Jetpack and a
Scrawl-based child theme. Four things are broken. They have to be fixed before new posts use FML
(the slot-superchis post is next), without breaking the 57 published posts that already use
`[fmlmedia]`.

## What Changes

- **Image `src` is the right size.** FML sets `src` to the 75–100 px `_t` thumbnail and relies on a
  picturefill polyfill plus `srcset`. Browsers pick from `srcset`, so pages look fine, but anything
  that reads only `src` shows the thumbnail. That includes Jetpack Photon (it proxies `_t` and
  upscales it to 480×640), RSS readers, ActivityPub/fediverse copies and link previews. The fix:
  `src` = the `image_downsize()` result for the requested size; `srcset` is kept; picturefill is removed.
- **Photo pages stop crashing.** `/flickr_media/<slug>` returns HTTP 500
  (`Call to undefined function twentyfifteen_entry_meta()` in `terry2k11-theme/single-fml_photo.php:69`)
  because the theme's parent changed from Twenty Fifteen to Scrawl. Fixed in the theme repo.
- **No PHP warnings on render.** Each FML image logs `Undefined array key "file"` from
  `wp-includes/media.php` (lines 1570, 1592): core's srcset code reads FML's emulated metadata.
- **No junk attributes.** An image whose Flickr description has more than one line gets every
  word of it added as a bogus HTML attribute (`Marie="Marie" is="is" …`). The cause is the
  attribute-parsing regex in `extract_html_attributes()`, which has no `s` flag.
- Live checkout brought up to GitHub `master` (picks up 4c1509e map-template tweaks, f8fe0d1 license).
- Version 0.1 → 0.2; readme "Tested up to" updated.

Deferred (change 2, `featured-image-and-captions`): featured image from a Flickr photo; captions
built from the Flickr title/lens plus post text. Also deferred, unused today: mouseover, unedited image.

## Capabilities

### New Capabilities
- `image-rendering`: how an `[fmlmedia]` image is emitted: `src`, `srcset`, `sizes`, attributes, metadata seen by core.
- `photo-page`: the single `fml_photo` page renders on the live theme.

### Modified Capabilities
- None (no existing specs).

## Impact

- `include/class.fml.php`: `attachment_inject_srcset_srcs()`, picturefill registration,
  `extract_html_attributes()`, a new `wp_calculate_image_srcset_meta` filter.
- `flickr-media-library.php`, `readme.txt`: version.
- Theme repo `tychay/terry2k11-theme`: `single-fml_photo.php`.
- Sites: terrychay.com (57 posts, all `/flickr_media/` pages), blog.tinkerapp.com, thesimplist.terrychay.com.
