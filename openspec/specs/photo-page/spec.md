# photo-page Specification

## Purpose
The single fml_photo page renders on the live theme stack (terry2k11-theme, child of Scrawl) on every site with FML active.
## Requirements
### Requirement: photo page renders on the Scrawl child theme
The single `fml_photo` page SHALL render with HTTP 200 on every site that has FML active, using
only functions that exist in the active theme stack.

#### Scenario: terrychay.com photo page (agent: curl + error log)
- **WHEN** http://terrychay.com/flickr_media/flickr-media-library-26753675089 is fetched
- **THEN** HTTP 200, the photo `<img>` is present, and no new fatal appears in `/var/log/nginx/error.log`

#### Scenario: post meta shown (agent: headless Chrome screenshot; user: browser)
- **WHEN** the page is viewed
- **THEN** the footer shows the posted-on line in Scrawl's style and the photo is not the `_t` size

#### Scenario: other FML sites (agent: curl)
- **WHEN** one `fml_photo` page is fetched on blog.tinkerapp.com and on thesimplist.terrychay.com (if either has any)
- **THEN** HTTP 200 or the same status as before the deploy

