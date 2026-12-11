# 0002. Test live on the droplet; roll back with git

- Status: accepted
- Date: 2026-12-11

## Context
FML has one real install: a multisite WordPress on the terrychay.com droplet (three sites use
FML). There is no local WordPress, and building one that matches it (WordPress 7.1, PHP 8.5,
network-active Jetpack, Scrawl child theme, 2015 content) costs more than the plugin's changes.

## Decision
Develop in this repo, copy the plugin files into the live git checkout, test there (WP-CLI,
curl, headless Chrome, error log), then commit and push to GitHub and `git pull` on the
droplet. The live checkout is the rollback point: `git checkout -- .` before commit, `git checkout <sha>` after.

## Alternatives Considered
- Local WordPress (Docker/wp-env): rejected for now; poor match with production and a large setup cost.
- Staging site on the droplet: rejected for now; would still share the database and network plugins.

## Consequences
- Every deploy has a short live window; take a baseline first and keep changes small.
- Every deploy must re-check all three FML sites.
- If changes grow, revisit with a wp-env setup (supersede this ADR).
