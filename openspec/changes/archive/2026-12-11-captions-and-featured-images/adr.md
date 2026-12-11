# ADR Review Manifest

## ADR Review Completed

- Date: 2026-12-11
- Reviewer: Claude (Terry to confirm)
- Change: captions-and-featured-images

## In-Force ADR Context Reviewed

- adr/0001-native-srcset-src-is-requested-size.md - unaffected; captions don't touch src/srcset
- adr/0002-test-live-on-droplet-git-rollback.md - deploy/test/rollback follow it; option migration adds a saved-option rollback

## Repository-Level ADRs Created

- adr/0003-caption-cascade-opt-in-marker.md - post caption > Flickr description head > EXIF template; opt-in `<!--fml:caption-->`

## Notes

- WP-CLI import and the warning fixes are implementation: no ADR.
