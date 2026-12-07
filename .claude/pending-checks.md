# Pending checks (run when the weekly token limit allows)

Paused on request: no PHPUnit, PageSpeed or other heavy checks until the user says to run them again.

## Home split loader (home-v2, branch staging)

Changed files: `resources/views/web/home-v2.blade.php`, `public/assets/css/home-v2.css`, `public/assets/js/home-v2.js`, `tests/Feature/Seo/AssetPipelineTest.php` (new test `test_home_split_loader_is_home_only_css_timed_and_removed_by_js`), `.claude/project-map.md`. Minified files rebuilt.

Current behaviour: seam grows 0-550 ms, holds 4 s, panels open 4.0-4.9 s, node removed at 4.9 s, head fallback at 5.5 s.

### Blocked first
- [ ] `.env` line 1 `APP_NAME=DataMySite Marketing` is unquoted and breaks Laravel's loader (PHPUnit and the local site both fail). Fix: `APP_NAME="DataMySite Marketing"`.

### Tests (run after the .env fix)
- [ ] `D:\xampp\php\php.exe vendor/bin/phpunit tests/Feature/Seo/AssetPipelineTest.php`
- [ ] Full `tests/Feature/Seo` suite, to confirm the hero test and the critical-CSS test still pass.

### Browser check (no token-heavy tools needed; use /browse)
- [ ] `http://localhost/datamysite`: green seam with coral line, holds about 4 s, panels slide off, hero rises, overlay gone after about 4.9 s, and a click on the hero works straight after.
- [ ] `http://localhost/datamysite/about` (or any other V2 page): still shows the green percentage curtain.
- [ ] Reduced motion: no overlay.

### PageSpeed (staging only, after deploy)
- [ ] `php artisan seo:pagespeed --base=staging --strategy=both --path=/ --fresh`, 3 runs about 70 s apart.
- [ ] Expect Speed Index and perceived load to score worse, because the first screen is under the curtain for 4 s. Decide whether the 4 s hold stays before production.

### Decisions still open
- [ ] Keep the 4 s hold for UX review only, or for production too?
- [ ] Critical CSS mode is off, so `home.critical.css` was not regenerated. If `V2_CRITICAL_CSS` is switched on, regenerate it first (`tools/make-critical.ps1 -Name home -Url <home url>`).
