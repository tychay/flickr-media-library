## 1. Plugin code

- [x] 1.1 `FLICKR_DESCRIPTION_HEAD`, `CAPTION_CASCADE` variables; `caption_cascade` default template; `post_excerpt_default` default. Check: `php -l`.
- [x] 1.2 New image_meta keys (`exposure_raw`, `aperture_raw`, `focal_length_raw`, `focal_length_35_raw`, `camera_short`, `lens_short`); `clean` warning fixed; new `terry_photo_format` default. Check: `php -l`.
- [x] 1.3 Settings load adds missing template keys from defaults. Check: `php -l`.
- [x] 1.4 Marker replacement in `_shortcode_return()`. Check: `php -l`.
- [x] 1.5 Session guard in `class.flickr.php`. Check: `php -l`.
- [x] 1.6 `include/class.fmlcli.php` + registration. Check: `php -l`.

## 2. Deploy + verify

- [x] 2.1 Save the live option on the droplet. Check: file non-empty. Result: /root/fml-option-before-2026-12-11.json (3015 bytes, mode 600; holds API secrets, so no copy off the server).
- [x] 2.2 rsync plugin (ADR-0002). Check: droplet `git status` lists only intended files.
- [x] 2.3 Update stored option: `terry_photo_format`, `caption_cascade`, `post_excerpt_default`. Check: `wp eval` prints them.
- [x] 2.4 `wp fml import 55691773421 55703048619 55702973783 55697414073` prints 4 IDs, no warnings; 7855 reused. Check: output. Result: 7855 7856 7857 7858 (run with --reset-caption); `wp fml import 1` exits 1.
- [x] 2.5 Spec checks: description-head caption, Blogged-in/rule stripping, EXIF fallback, short lens, marker filled once, no-marker unchanged, hero `_k`. Check: wp eval outputs.
- [x] 2.6 56-post sweep matches change-1 results. Check: diff.

## 3. Land

- [ ] 3.1 Commit + push; droplet `git reset --hard origin/master` after verifying no drift. Check: clean.
- [ ] 3.2 Archive change. Check: `openspec/specs/photo-caption`, `media-import` exist.
