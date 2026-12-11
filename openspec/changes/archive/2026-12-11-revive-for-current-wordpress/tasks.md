## 1. Baseline (before any deploy)

- [x] 1.1 List every published post containing `[fmlmedia` on all three FML sites; save permalink, HTTP status, staticflickr `<img>` count, `_t.jpg`-as-src count → `baseline.tsv` (scratch, not committed). Check: file has one row per post. Result: 56 posts, all on terrychay.com; 53×200, 3×502 (top-gun, my-south-bay-uniform, sake: nginx "upstream sent too big header" from the warning flood); 116 imgs, all `_t` src.
- [x] 1.2 Record current error-log line counts for `Undefined array key "file"` and `twentyfifteen_entry_meta`. Check: numbers noted in this task. Result: 1903 "file" warnings, 57 fatals in /var/log/nginx/error.log.
- [x] 1.3 Headless Chrome screenshot of light-l16 and of one `/flickr_media/` page (expect 500). Check: PNGs saved.

## 2. Plugin fixes (this repo)

- [x] 2.1 `attachment_inject_srcset_srcs()`: remove src replacement and picturefill enqueue; stop calling `register_picturefill_script()`. Check: `php -l`; grep shows no `wp_enqueue_script( 'picturefill' )`.
- [x] 2.2 Add `wp_calculate_image_srcset_meta` filter dropping `sizes` for `fml_photo`. Check: `php -l`.
- [x] 2.3 `extract_html_attributes()`: add `s` flag to the attribute regex. Check: `php -r` on a tag with a multi-line `data-image-description` returns exactly the original attributes.
- [x] 2.4 Version 0.2 in `flickr-media-library.php` (and `VERSION` constant), `readme.txt` "Tested up to: 7.1". Check: grep.

## 3. Theme fix (~/Developer/terry2k11-theme)

- [x] 3.1 `single-fml_photo.php`: `twentyfifteen_entry_meta()` → `function_exists('scrawl_posted_on')` guard. Check: `php -l`.

## 4. Deploy + verify

- [x] 4.1 rsync plugin files into the live checkout (exclusions per design); rsync theme file. Check: `git status` on the droplet shows only the intended files changed.
- [x] 4.2 Spec checks: light-l16 `src` not `_t`; no `picturefill`; no new "file" warnings; photo 7234 has no junk attributes; `/flickr_media/flickr-media-library-26753675089` 200. Check: each command's output.
- [x] 4.3 Re-run the baseline sweep; diff against 1.1. Check: same statuses and img counts, zero `_t` src. Result: 56×200 (the 3 former 502s recovered, +9 imgs → 125), zero `_t` src, zero picturefill; no other count changed. Sweep must flatten newlines: fixed attributes now span lines.
- [x] 4.4 Screenshots of light-l16 and the photo page. Check: images sharp, footer shows posted-on line.
- [x] 4.5 Terry looks at light-l16, one older post, one photo page in a browser. Check: Terry's OK.

## 5. Land

- [x] 5.1 Commit + push plugin to GitHub `master` (with openspec/, adr/, CLAUDE.md); on the droplet `git pull`. Check: droplet `git status` clean at the new commit.
- [x] 5.2 Commit + push theme; on the droplet `git pull` in the theme checkout. Check: clean.
- [x] 5.3 Archive the change (`openspec archive`). Check: `openspec/specs/image-rendering` and `photo-page` exist.
