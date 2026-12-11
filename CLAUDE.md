# CLAUDE.md

## What this is
Flickr Media Library (FML): a WordPress plugin that serves images from Flickr through WordPress's
media library (custom post type `fml_photo`, shortcodes `[fmlmedia]` and `[fmldata]`).
Written 2015 (v0.1); revived for WordPress 7.x / PHP 8.5 in 2026.

## Hard rules
- No local WordPress. Develop here; deploy to the terrychay.com droplet; test live.
- Live install is a git checkout: `/home/ubuntu/wordpress/wp-content/plugins/flickr-media-library`
  (owner ubuntu, group www-data; run git there as `sudo -u ubuntu`). Roll back with git there.
- Multisite: FML is active on terrychay.com, blog.tinkerapp.com and thesimplist.terrychay.com.
  Re-check all three after every deploy.
- Jetpack is network-active; Photon (image CDN) rewrites `<img src>`. Account for it.
- The `single-fml_photo.php` template lives in the theme repo `tychay/terry2k11-theme`
  (child of Scrawl), not here.
- Respect ADRs in `adr/` (immutable once accepted; supersede, don't edit).

## Checking
- WP-CLI on the droplet: `cd /home/ubuntu/wordpress && sudo -u www-data wp ...`
  (`wp eval-file`, `--url=` per site, `--skip-plugins=jetpack` to see FML output before Photon).
- Error log: PHP warnings/fatals land in the web server error log on the droplet.
- Browser check: headless Chrome needs `--disable-features=HttpsUpgrades` (the site is http only).
