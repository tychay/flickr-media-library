# 0003. Caption cascade with an opt-in marker

- Status: accepted
- Date: 2026-12-11

## Context
Photo captions on terrychay.com have two parts: a mechanical Flickr part (title, place, camera, exposure)
and words written for the post. The mechanical part is formatted by `tools/flickr-photos` into each
Flickr description, including private-zone place names that only Terry's Mac knows. Old posts (2015–2017)
store the whole caption as static HTML inside `[fmlmedia][caption]…[/caption][/fmlmedia]`.

## Decision
Caption source cascade: (1) text written in the post wins; (2) FML's caption from the Flickr description's
top block; (3) FML's EXIF template. FML inserts its caption into a post only where the caption contains
`<!--fml:caption-->`. Without the marker, FML never adds caption text.

## Alternatives Considered
- Opt-out marker (FML fills by default, a comment suppresses it): rejected; every old post would show the Flickr part twice.
- Only the EXIF template in PHP: rejected; duplicates the TypeScript formatter and can't know private-zone place names.
- Only static captions from blog-sync: rejected; FML-rendered captions should still work for posts written in WordPress.

## Consequences
- blog-sync may write either a full static caption or the marker plus Terry's words.
- Fixes to a Flickr description reach marker captions after a refresh (`wp fml import`), not static ones.
- The Flickr description layout is now an interface between flickr-photos and FML: changing one means checking the other.
