# image-rendering Specification

## Purpose
How an [fmlmedia] image is emitted: src is the requested Flickr size, FML writes srcset/sizes natively (no picturefill), core srcset code never reads FML metadata, and attributes survive multi-line values (ADR-0001).
## Requirements
### Requirement: src is the requested size
An `[fmlmedia]` image SHALL put the Flickr URL returned by `image_downsize(id, size)` in `src`,
never a smaller size, and SHALL keep a `srcset` of the photo's non-square Flickr sizes.

#### Scenario: Medium 640 on light-l16 (agent: wp eval with --skip-plugins=jetpack)
- **WHEN** `[fmlmedia id="7243" size="Medium 640"]` is rendered
- **THEN** `src` ends in `_z.jpg` (480×640), `width="480" height="640"`, and `srcset` contains the `_z.jpg 480w` entry

#### Scenario: Photon keeps the right size (agent: curl the live page)
- **WHEN** http://terrychay.com/article/light-l16.shtml is fetched with Jetpack active
- **THEN** no `<img>` `src` contains `_t.jpg`

### Requirement: no picturefill
FML SHALL NOT register or enqueue the picturefill script.

#### Scenario: page has no picturefill (agent: curl)
- **WHEN** a post with `[fmlmedia]` is fetched
- **THEN** the HTML does not contain `picturefill`

### Requirement: core srcset code does not read FML metadata
Rendering an FML image SHALL NOT emit PHP warnings from WordPress core media functions.

#### Scenario: no "file" warnings (agent: wp eval, error log)
- **WHEN** `[fmlmedia id="7243" size="Medium 640"]` is rendered through `the_content`
- **THEN** no `Undefined array key "file"` warning is printed or logged

### Requirement: attributes survive multi-line values
Rebuilding an image tag SHALL keep each attribute intact when its value contains newlines,
and SHALL NOT add attributes that were not in the tag.

#### Scenario: multi-line description (agent: curl light-l16; unit check via php -r)
- **WHEN** photo 7234 (multi-line Flickr description) is rendered
- **THEN** the `<img>` has no attribute named `Marie`, `is` or `amused`, and `data-image-description` holds the full text

### Requirement: old posts unchanged apart from the fixes
Every published post using `[fmlmedia]` SHALL still render its images.

#### Scenario: all 57 posts (agent: curl each permalink)
- **WHEN** each published post containing `[fmlmedia` is fetched on its site
- **THEN** HTTP 200, the count of staticflickr `<img>` tags is unchanged from the pre-deploy baseline, and none has `_t.jpg` as `src`

#### Scenario: Terry's eyes (user: browser)
- **WHEN** Terry opens light-l16 and one older post in a browser
- **THEN** images look sharp and the layout matches before

