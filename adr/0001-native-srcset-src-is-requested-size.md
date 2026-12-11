# 0001. Native srcset; src is the requested size

- Status: accepted
- Date: 2026-12-11

## Context
In 2015 FML set `<img src>` to the small Flickr `_t` thumbnail and let the picturefill polyfill
pick the real size from `srcset`, for browsers without native `srcset`. Every current browser
supports `srcset`, but many readers use only `src`: Jetpack Photon, RSS readers, ActivityPub,
link previews. They all received a 75–100 px image.

## Decision
`src` is always the Flickr URL that `image_downsize()` picks for the requested size. FML still writes
`srcset` and `sizes` itself for `fml_photo` images and suppresses core's srcset calculation for
them (`wp_calculate_image_srcset_meta`). No picturefill.

## Alternatives Considered
- Keep picturefill and the small `src`: rejected; it serves `src`-only readers a thumbnail.
- Let core build `srcset` from emulated metadata: rejected; core builds URLs under uploads/, which
  doesn't fit Flickr URLs.

## Consequences
- Pages are a little heavier for `src`-only readers. They now get the right image.
- Code that relied on `src` being `_t` (none known) would break.
- The `image_use_picturefill` option now only controls whether FML adds `srcset`.
