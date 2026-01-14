UI Sync & Cleanup — CHANGELOG

Date: 2026-01-09

Summary:

- Standardized layout and asset paths to `/webphim/...` across project.
- Moved inline `<style>` blocks from 26 files into `css/style.css`.
- Created and populated `css/ve.css` for ticket-related pages.
- Added Bootstrap Icons references and defensive image `onerror` fallbacks on many pages.
- Ensured `includes/nav.php` includes DB connector when needed.
- Unified `.movie-card` styles in `css/style.css`.
- Performed project-wide PHP syntax checks (`php -l`) — no syntax errors reported for scanned files.
- Generated `moved_files.json` listing files from which styles were moved.

Files changed (high-level):

- includes/layout.php, includes/nav.php, includes/footer.php, includes/slider.php
- includes/featured_movies.php, includes/genres.php, includes/phimdangchieu.php
- allmovie.php, index.php, movie_detail.php, search.php, phimtheotheloai.php
- recommend/recommend_movie.php, ve/vecuatoi.php, ve/chitietve.php
- css/style.css (many inline styles appended), css/ve.css (new)
- admin/\* (css links normalized)

Moved inline styles (26 files): see `moved_files.json`.

Missing assets (found earlier scan):

- images/background.png, images/twitter.png, images/facebook.png (these may have been referenced earlier and are not currently used; if needed, create appropriate assets or adjust references to `images/placeholder.png`).

Recommendations / Next steps:

1. Run local browser QA and inspect pages: home, movie detail, booking flow, admin pages.
2. Manually verify social links and favicons; create any missing brand assets (background/twitter/facebook) if desired.
3. Run automated asset 404-check (I can produce a per-line report of missing refs) and then optionally replace missing refs with `images/placeholder.png`.
4. Commit changes to source control and run a staging deploy for visual verification.

If you want, I can now:

- Produce a detailed per-file diff-style change report, or
- Replace any remaining missing references with `images/placeholder.png`, or
- Create simple placeholder images for the three missing assets.

— End of report
