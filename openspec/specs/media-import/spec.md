# media-import Specification

## Purpose
Creating and refreshing fml_photo posts from Flickr photo IDs or URLs without the admin UI (wp fml import), and using them as featured images.
## Requirements
### Requirement: import from the command line
`wp fml import <flickr-id|flickr-photo-url>...` SHALL create the `fml_photo` for each photo, or rebuild its
caption from FML's cached Flickr data if it exists, and print one post ID per line in input order. It SHALL exit non-zero
if any photo fails. With `--refresh` it SHALL fetch each photo's data (title, description, EXIF) from Flickr again first;
with `--reset-caption` it SHALL replace the photo's caption template with the current default.

#### Scenario: refresh after a Flickr edit (agent: WP-CLI on the droplet)
- **WHEN** a photo's Flickr description changed and `wp fml import <id> --refresh --reset-caption` runs
- **THEN** its caption shows the new description

#### Scenario: new and existing (agent: WP-CLI on the droplet)
- **WHEN** `wp fml import 55691773421 https://www.flickr.com/photos/tychay/55703048619/` runs
- **THEN** it prints two post IDs (7855 for the first, already imported), creates nothing twice, and prints no PHP warnings

#### Scenario: bad id (agent: WP-CLI)
- **WHEN** `wp fml import 1` runs
- **THEN** it prints an error naming the id and exits non-zero

### Requirement: featured image from an imported photo
An imported `fml_photo` ID SHALL work as a post's featured image on the Scrawl child theme.

#### Scenario: hero size (agent: wp eval)
- **WHEN** `wp_get_attachment_image_src(<id>, 'scrawl-featured-header')` is called for a 4032×3024 photo
- **THEN** it returns Flickr's 2048 (`_k`) URL

#### Scenario: on a draft (user: browser, with the slot-superchis WordPress draft)
- **WHEN** the draft's featured image is the imported IMG_1633
- **THEN** the hero shows the diagnostic-squares photo

