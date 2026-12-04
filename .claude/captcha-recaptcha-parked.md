# Google reCAPTCHA on forms: built, then rolled back (parked)

**Status (2026-12-01): rolled back. Nothing was committed, pushed or deployed. No captcha is active, so the spam is not yet blocked.**
The owner will bring it back after other priority work. All the code is at the end of this file.

## Why
Bots send spam through the contact and other forms. No form has a captcha; only `/enquiry/planner` is rate limited.
Owner's choice: Google reCAPTCHA **v2 "I'm not a robot" Checkbox** (v3 keys will not work).

## Keys
- Google admin console, "Domains" box: host names only (`localhost`, `datamysite.com`, `staging.datamysite.com`); no `http://`, no path.
- `RECAPTCHA_SITE_KEY` / `RECAPTCHA_SECRET_KEY` were added to the **local** `.env` and left there (unused until the code is back). Not added to staging or production.

## Items done (all removed again)
1. Middleware `VerifyRecaptcha`: checks the token with Google (5 s timeout); rejects with 422 `errors.recaptcha`; off while either key is empty; also rejects if Google cannot be reached.
2. `config/services.php` `recaptcha` block, names in `.env.example`, keys forced empty in `phpunit.xml`.
3. `routes/web.php`: captcha + own `throttle:10,1,<name>` on `/subscribe`, `/enquiry`, `/enquiryHelp`, `/enquiryLite`, `/enquiry/planner`.
4. `ChatWidgetController`: `/api/chat` and `/api/lead` answer 404 while the chatbot is off.
5. `recaptcha-forms.js`: adds the box when a form is touched and loads Google only then, so no database rows or form views change. Included from `web/includes/recaptcha.blade.php` in `home-v2/master` and `includes/ad-master`.
6. `window.dmsCaptcha.reset(form)` after each request in `home-v2.js`, `service-v2.js`, `enquiry.js` (5 handlers), `newsletter.js` (a token works only once).
7. `service-v2.js` `freeze()`: leaves Google's image-puzzle layer clickable over the quote popup.
8. `tools/build-assets.ps1` includes the new script; new test `tests/Feature/RecaptchaTest.php`.

## Test results before the rollback
- Full suite: 288 passed, 1 skipped, 1 failed (a mistake in a new test). After the fix the 20 captcha tests passed; the full suite was not rerun.
- Headless Chrome: box displayed correctly on the contact form, a service page form (compact size on phone), quote popup, "Need a Help?" popup and footer newsletter. Unticked contact submit showed the "please tick" message. A fake token was rejected through Google's real verify service.
- `/seo-services-dubai` loads the new page design and the script; the box itself was not checked there.
- **Not tested:** a successful submit with the box ticked, the image puzzle inside the quote popup, PageSpeed.
- Headless test note: focus events need `Emulation.setFocusEmulationEnabled`; close leftover headless Chrome processes between runs.

## Re-added and rolled back again (2026-12-04)
Restored from this file, then rolled back at the owner's request; nothing was committed or deployed. The full suite passed on the restored code (291 passed, 1 skipped).
The saved code below now also adds the checkbox to the old layout `web.includes.master` (missing before: its forms would have been rejected) with a test for it; the 21 captcha tests passed. The box was not rechecked in a browser.

## How to bring it back
1. Copy the new files below to their paths.
2. Re-apply the diff below. The surrounding code may have changed, so apply by hand where `git apply` fails. The diff was made on commit `fa909a0`.
3. Run `powershell -ExecutionPolicy Bypass -File tools/build-assets.ps1` (rebuilds the `.min` files and manifest), then `D:\xampp\php\php.exe artisan config:clear` and `D:\xampp\php\php.exe artisan test`.
4. Send one real test enquiry (it emails the team) and try the quote popup twice.
5. Staging, then production: deploy, add both keys to `.env`, `php artisan config:clear`, **purge the page cache**.
6. Add the change back to the log in `project-map.md`.

## Found along the way (not changed, still open)
- `/broker-growth-mailer?email=&name=` is public and sends mail to any address (spam risk).
- `/clear-cache`, `/update-sitemap`, `/route-list` are public.
- `/api/chat` is open even with the chatbot hidden (spends Anthropic credit); `/api/lead` writes to HubSpot. Item 4 fixed both and is now rolled back.
- `#seo-ads-form` appears never to fill its phone field, so its submissions probably fail (from reading the code, not tested).

## New files

### `app/Http/Middleware/VerifyRecaptcha.php`

````
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

/**
 * Google reCAPTCHA v2 ("I'm not a robot" checkbox) on the public form routes.
 * Off while either key is empty (config/services.php), so a server without keys keeps its forms working.
 * The checkbox is added to the forms by public/assets/js/recaptcha-forms.js.
 */
class VerifyRecaptcha
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    private const NOT_TICKED = 'Please tick “I\'m not a robot” and try again.';

    private const UNAVAILABLE = 'We could not check the “I\'m not a robot” box. Please try again in a moment.';

    public static function enabled(): bool
    {
        return filled(config('services.recaptcha.site_key')) && filled(config('services.recaptcha.secret_key'));
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! self::enabled()) {
            return $next($request);
        }

        $token = $request->input('g-recaptcha-response');
        if (! is_string($token) || $token === '') {
            return $this->reject(self::NOT_TICKED);
        }

        try {
            $answer = Http::asForm()->timeout(5)->post(self::VERIFY_URL, [
                'secret'   => config('services.recaptcha.secret_key'),
                'response' => $token,
            ]);
        } catch (\Throwable $e) {
            Log::error('recaptcha_unreachable', ['message' => $e->getMessage()]);

            return $this->reject(self::UNAVAILABLE);
        }

        if (! $answer->successful()) {
            Log::error('recaptcha_unreachable', ['status' => $answer->status()]);

            return $this->reject(self::UNAVAILABLE);
        }

        if ($answer->json('success') !== true) {
            /* error codes such as invalid-input-secret mean the keys are wrong, not that the sender is a bot */
            Log::warning('recaptcha_failed', ['errors' => $answer->json('error-codes')]);

            return $this->reject(self::NOT_TICKED);
        }

        return $next($request);
    }

    /** Same shape as a validation error: the form scripts show the first message in `errors`. */
    private function reject(string $message): Response
    {
        return response()->json(['message' => $message, 'errors' => ['recaptcha' => [$message]]], 422);
    }
}

````

### `public/assets/js/recaptcha-forms.js`

````
/* Google reCAPTCHA v2 ("I'm not a robot") on every public form. The server checks it (app/Http/Middleware/VerifyRecaptcha.php).
   - Nothing is loaded from Google at page load: api.js is fetched on the first tap or focus inside one of these forms (speed rules).
   - One checkbox per form, added by this script, so forms stored in database rows need no edits. It appears after the visitor's own
     action, so it does not count as layout shift.
   - A token works only once: every submit handler calls window.dmsCaptcha.reset(form) when its request has finished. */
(function () {
  'use strict';
  var tag = document.currentScript;
  var siteKey = tag && tag.getAttribute('data-sitekey');
  if (!siteKey) return;

  var FORMS = '#hv2-enquiry-form, form[data-sv2-lead], #newsletterForm, #enquiry-help-form, #seo-help-form, #seo-ads-form, #enquiry-form-exit, #enquiry-form';
  var ready = false, loading = false, waiting = [];

  var render = function (box) {
    if (box.hasAttribute('data-widget')) return;
    var width = box.clientWidth;   /* read only after a visitor's action, never at start-up */
    box.setAttribute('data-widget', window.grecaptcha.render(box, { sitekey: siteKey, size: width && width < 304 ? 'compact' : 'normal' }));
  };

  var load = function () {
    if (loading) return; loading = true;
    window.dmsRecaptchaReady = function () { ready = true; waiting.splice(0).forEach(render); };
    var s = document.createElement('script');
    s.src = 'https://www.google.com/recaptcha/api.js?onload=dmsRecaptchaReady&render=explicit';
    s.async = true;
    s.onerror = function () { loading = false; s.remove(); };   /* try again on the next tap */
    document.head.appendChild(s);
  };

  /* above the submit button (above its row when the button sits in a Bootstrap .form-group); the footer newsletter is one input + button row, so there it goes below */
  var place = function (form, box) {
    if (form.id === 'newsletterForm') { form.classList.add('has-captcha'); form.appendChild(box); return; }
    var button = form.querySelector('button[type="submit"], input[type="submit"], button:not([type])');
    if (!button) { form.appendChild(box); return; }
    var anchor = button.parentNode !== form && button.parentNode.classList.contains('form-group') ? button.parentNode : button;
    anchor.parentNode.insertBefore(box, anchor);
  };

  var mount = function (form) {
    var box = form.querySelector('.dms-captcha');
    if (!box) {
      box = document.createElement('div');
      box.className = 'dms-captcha';
      place(form, box);
      if (ready) render(box); else waiting.push(box);
    }
    if (!ready) load();
  };

  var onIntent = function (e) {
    var form = e.target && e.target.closest && e.target.closest(FORMS);
    if (form) mount(form);
  };
  document.addEventListener('focusin', onIntent, true);
  document.addEventListener('pointerdown', onIntent, { capture: true, passive: true });
  /* submitted without any earlier tap (autofill + Enter): show the box so the server's "please tick" message makes sense */
  document.addEventListener('submit', onIntent, true);

  window.dmsCaptcha = {
    reset: function (form) {
      var box = form && form.querySelector('.dms-captcha[data-widget]');
      if (box && window.grecaptcha) window.grecaptcha.reset(Number(box.getAttribute('data-widget')));
    }
  };

  /* a form that already has the cursor (focused before this deferred script ran) */
  if (document.activeElement && document.activeElement !== document.body) onIntent({ target: document.activeElement });
})();

````

### `resources/views/web/includes/recaptcha.blade.php`

````
{{-- Google reCAPTCHA checkbox on the forms. Printed only when both keys are set (RECAPTCHA_SITE_KEY / RECAPTCHA_SECRET_KEY).
     Google's own script is NOT loaded here: recaptcha-forms.js fetches it when the visitor touches a form. --}}
@if(\App\Http\Middleware\VerifyRecaptcha::enabled())
<style>.dms-captcha[data-widget]{margin:0 0 14px;max-width:100%;text-align:left}.hs-news.has-captcha{flex-wrap:wrap}.hs-news .dms-captcha{flex:0 0 100%}.hs-news .dms-captcha[data-widget]{margin:0}</style>
<script src="{{ $src }}" data-sitekey="{{ config('services.recaptcha.site_key') }}" defer></script>
@endif

````

### `tests/Feature/RecaptchaTest.php`

````
<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Google reCAPTCHA on the public forms. Google is always faked; only invalid form data is posted, so nothing is saved or mailed. */
class RecaptchaTest extends TestCase
{
    public static function formRoutes(): array
    {
        return [['/subscribe'], ['/enquiry'], ['/enquiryHelp'], ['/enquiryLite'], ['/enquiry/planner']];
    }

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::preventStrayRequests();
        config(['services.recaptcha.site_key' => 'test-site-key', 'services.recaptcha.secret_key' => 'test-secret']);
    }

    #[DataProvider('formRoutes')]
    public function test_a_post_without_the_ticked_box_is_rejected(string $url): void
    {
        Http::fake();

        $this->postJson($url, [])->assertStatus(422)->assertJsonValidationErrors('recaptcha')->assertJsonMissingValidationErrors('email');

        Http::assertNothingSent();
        Mail::assertNothingSent();
    }

    #[DataProvider('formRoutes')]
    public function test_a_token_google_refuses_is_rejected(string $url): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => false, 'error-codes' => ['invalid-input-response']])]);

        $this->postJson($url, ['g-recaptcha-response' => 'bad'])->assertStatus(422)->assertJsonValidationErrors('recaptcha');

        Mail::assertNothingSent();
    }

    #[DataProvider('formRoutes')]
    public function test_a_token_google_accepts_reaches_the_normal_validation(string $url): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true])]);

        $this->postJson($url, ['g-recaptcha-response' => 'good'])
            ->assertStatus(422)->assertJsonValidationErrors('email')->assertJsonMissingValidationErrors('recaptcha');

        Http::assertSent(fn ($r) => $r['secret'] === 'test-secret' && $r['response'] === 'good');
    }

    public function test_the_post_is_rejected_when_google_cannot_be_reached(): void
    {
        Http::fake(fn () => throw new ConnectionException('timeout'));
        $this->postJson('/enquiry', ['g-recaptcha-response' => 'good'])->assertStatus(422)->assertJsonValidationErrors('recaptcha');
    }

    public function test_the_captcha_is_off_while_a_key_is_missing(): void
    {
        config(['services.recaptcha.secret_key' => '']);
        Http::fake();

        $this->postJson('/enquiry', [])->assertStatus(422)->assertJsonValidationErrors('email')->assertJsonMissingValidationErrors('recaptcha');
        Http::assertNothingSent();   // checked before the page load: the footer may fetch the Google reviews

        $this->get('/contact-us')->assertOk()->assertDontSee('recaptcha-forms', false);
    }

    public function test_pages_load_the_form_script_but_nothing_from_google(): void
    {
        $html = $this->get('/contact-us')->assertOk()->getContent();

        $this->assertMatchesRegularExpression('#<script src="[^"]*recaptcha-forms(\.min)?\.js[^"]*" data-sitekey="test-site-key" defer></script>#', $html);
        $this->assertStringNotContainsString('google.com/recaptcha', $html, 'Google\'s script is fetched only when a form is touched');
        $this->assertStringNotContainsString('test-secret', $html);
    }

    public function test_every_public_layout_includes_the_checkbox(): void
    {
        /* a layout without it would have every enquiry rejected, with no box to tick */
        foreach (['home-v2/master', 'includes/master', 'includes/ad-master'] as $layout) {
            $this->assertStringContainsString("@include('web.includes.recaptcha'", file_get_contents(resource_path("views/web/{$layout}.blade.php")), $layout);
        }
    }

    public function test_every_submit_handler_resets_the_single_use_token(): void
    {
        foreach (['home-v2.js' => 1, 'service-v2.js' => 1, 'enquiry.js' => 5, 'newsletter.js' => 1] as $file => $count) {
            $this->assertSame($count, substr_count(file_get_contents(public_path('assets/js/' . $file)), 'window.dmsCaptcha.reset('), $file);
        }
    }

    public function test_chat_endpoints_are_closed_while_the_chatbot_is_off(): void
    {
        config(['services.chatbot.enabled' => false]);
        Http::fake();

        $this->postJson('/api/lead', ['email' => 'a@b.com'])->assertNotFound();
        $this->postJson('/api/chat', ['messages' => [['role' => 'user', 'content' => 'hi']]])->assertNotFound();

        Http::assertNothingSent();
    }
}

````

## Changes to existing files

````diff
diff --git a/.env.example b/.env.example
index e5850c2..e953bb8 100644
--- a/.env.example
+++ b/.env.example
@@ -75,3 +75,6 @@ GOOGLE_REVIEWS_CACHE_HOURS=12
 PAGESPEED_API_KEY=
 PAGESPEED_BASE_URL=https://staging.datamysite.com
 CHATBOT_ENABLED=false
+# Google reCAPTCHA v2 checkbox on the public forms; off while either is empty
+RECAPTCHA_SITE_KEY=
+RECAPTCHA_SECRET_KEY=
diff --git a/app/Http/Controllers/ChatWidgetController.php b/app/Http/Controllers/ChatWidgetController.php
index b1ad634..f7c87ea 100644
--- a/app/Http/Controllers/ChatWidgetController.php
+++ b/app/Http/Controllers/ChatWidgetController.php
@@ -14,6 +14,8 @@ class ChatWidgetController extends Controller
      */
     public function chat(Request $request)
     {
+        abort_unless(config('services.chatbot.enabled'), 404);   // the widget is hidden while off: bots must not reach this either
+
         $data = $request->validate([
             'system'   => 'nullable|string',
             'messages' => 'required|array',
@@ -78,6 +80,8 @@ public function track(Request $request)
      */
     public function lead(Request $request)
     {
+        abort_unless(config('services.chatbot.enabled'), 404);
+
         $lead = $request->validate([
             'name'      => 'nullable|string',
             'email'     => 'required|email',
diff --git a/config/services.php b/config/services.php
index 767e8b6..69125d1 100644
--- a/config/services.php
+++ b/config/services.php
@@ -63,6 +63,12 @@
         'enabled' => (bool) env('CHATBOT_ENABLED', false),
     ],
 
+    /* Google reCAPTCHA v2 "I'm not a robot" checkbox on the public forms. Off while either key is empty. */
+    'recaptcha' => [
+        'site_key'   => env('RECAPTCHA_SITE_KEY'),
+        'secret_key' => env('RECAPTCHA_SECRET_KEY'),
+    ],
+
     'blog_api' => [
         'token'     => env('BLOG_API_TOKEN'),
         'author_id' => env('BLOG_API_AUTHOR_ID'),
diff --git a/phpunit.xml b/phpunit.xml
index 39ffb38..6fa7bcc 100644
--- a/phpunit.xml
+++ b/phpunit.xml
@@ -35,6 +35,9 @@
         <env name="MAIL_MAILER" value="array"/>
         <env name="PULSE_ENABLED" value="false"/>
         <env name="QUEUE_CONNECTION" value="sync"/>
+        <!-- a developer's real reCAPTCHA keys must not switch the captcha on in tests; RecaptchaTest sets config() itself -->
+        <env name="RECAPTCHA_SITE_KEY" value="" force="true"/>
+        <env name="RECAPTCHA_SECRET_KEY" value="" force="true"/>
         <env name="SESSION_DRIVER" value="array"/>
         <env name="TELESCOPE_ENABLED" value="false"/>
     </php>
diff --git a/public/assets/js/enquiry.js b/public/assets/js/enquiry.js
index 22b50ca..5cdf208 100644
--- a/public/assets/js/enquiry.js
+++ b/public/assets/js/enquiry.js
@@ -39,6 +39,7 @@ $(document).on("submit", "#enquiry-form", function (event) {
             processData: false,
             contentType: false,
         })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
@@ -106,6 +107,7 @@ $(document).on("submit", "#enquiry-form-exit", function (event) {
             processData: false,
             contentType: false,
         })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
@@ -173,6 +175,7 @@ $(document).on("submit", "#enquiry-help-form", function (event) {
             processData: false,
             contentType: false,
         })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
@@ -241,6 +244,7 @@ $(document).on("submit", "#seo-help-form", function (event) {
             processData: false,
             contentType: false,
         })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
@@ -309,6 +313,7 @@ $(document).on("submit", "#seo-ads-form", function (event) {
             processData: false,
             contentType: false,
         })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
diff --git a/public/assets/js/home-v2.js b/public/assets/js/home-v2.js
index 2ff8ff3..4b2f827 100644
--- a/public/assets/js/home-v2.js
+++ b/public/assets/js/home-v2.js
@@ -873,7 +873,8 @@
             toast('warning', msg || 'Something went wrong! Try again later.');
           }
         })
-        .catch(function () { loader.classList.remove('is-on'); toast('warning', 'Something went wrong! Try again later.'); });
+        .catch(function () { loader.classList.remove('is-on'); toast('warning', 'Something went wrong! Try again later.'); })
+        .then(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form); });   /* a captcha token works only once */
     });
   }
 
diff --git a/public/assets/js/newsletter.js b/public/assets/js/newsletter.js
index cf9f5c5..7172683 100644
--- a/public/assets/js/newsletter.js
+++ b/public/assets/js/newsletter.js
@@ -21,6 +21,7 @@ $(document).on("submit", "#newsletterForm", function (event) {
         processData: false,
         contentType: false,
     })
+        .always(function () { if (window.dmsCaptcha) window.dmsCaptcha.reset(form[0]); })   /* a captcha token works only once */
         .done(function (data) {
             if (data.success == "success") {
                 Toast.fire({
diff --git a/public/assets/js/service-v2.js b/public/assets/js/service-v2.js
index 025e6f2..93aab22 100644
--- a/public/assets/js/service-v2.js
+++ b/public/assets/js/service-v2.js
@@ -649,7 +649,7 @@
           }
         })
         .catch(function () { say('is-err', 'Something went wrong. Please try again.'); })
-        .then(function () { if (btn) btn.disabled = false; });
+        .then(function () { if (btn) btn.disabled = false; if (window.dmsCaptcha) window.dmsCaptcha.reset(form); });   /* a captcha token works only once */
     });
   });
 })();
@@ -671,6 +671,7 @@
     frozen = [];
     for (var node = m; node && node !== document.documentElement; node = node.parentNode) {
       Array.prototype.forEach.call(node.parentNode.children, function (sib) {
+        if (sib !== node && sib.querySelector('iframe[src*="recaptcha"][src*="/bframe"]')) return;   /* Google's image puzzle opens over the modal: it must stay clickable */
         if (sib !== node && sib.nodeName !== 'SCRIPT' && sib.nodeName !== 'STYLE' && !sib.inert) { sib.inert = true; frozen.push(sib); }
       });
     }
diff --git a/resources/views/web/home-v2/master.blade.php b/resources/views/web/home-v2/master.blade.php
index 0c9df69..28b12f6 100644
--- a/resources/views/web/home-v2/master.blade.php
+++ b/resources/views/web/home-v2/master.blade.php
@@ -207,6 +207,8 @@
   @include('web.includes.scripts')
   @endif
   <script src="{{ v2_asset('assets/js/home-v2-shell.js', $v2Lite) }}" defer></script>
+  {{-- not in the delayed-script queue: it must be listening at the first tap on a form --}}
+  @include('web.includes.recaptcha', ['src' => v2_asset('assets/js/recaptcha-forms.js', $v2Lite)])
   @yield('addScript')
   
   
diff --git a/resources/views/web/includes/ad-master.blade.php b/resources/views/web/includes/ad-master.blade.php
index 7c38ef6..3886497 100644
--- a/resources/views/web/includes/ad-master.blade.php
+++ b/resources/views/web/includes/ad-master.blade.php
@@ -364,6 +364,7 @@
   </script>
 
   <script src="{{URL::to('/public')}}/assets/js/enquiry.js" defer></script>
+  @include('web.includes.recaptcha', ['src' => URL::to('/public') . '/assets/js/recaptcha-forms.js?v=' . filemtime(public_path('assets/js/recaptcha-forms.js'))])
   @yield('addScript')
 </body>
 
diff --git a/resources/views/web/includes/master.blade.php b/resources/views/web/includes/master.blade.php
index 5ed81b0..da1140a 100644
--- a/resources/views/web/includes/master.blade.php
+++ b/resources/views/web/includes/master.blade.php
@@ -458,6 +458,7 @@
   @endforeach
   
   @include('web.includes.scripts')
+  @include('web.includes.recaptcha', ['src' => URL::to('/public') . '/assets/js/recaptcha-forms.js?v=' . filemtime(public_path('assets/js/recaptcha-forms.js'))])
   @yield('addScript')
   
   
diff --git a/routes/web.php b/routes/web.php
index 3221a87..e2ff1fa 100644
--- a/routes/web.php
+++ b/routes/web.php
@@ -320,14 +320,15 @@
 
 
     //Newsletter
-    Route::post('/subscribe', 'NewsletterController@subscribe')->name('newsletter.subscribe');
+    Route::post('/subscribe', 'NewsletterController@subscribe')->middleware(['throttle:10,1,subscribe', \App\Http\Middleware\VerifyRecaptcha::class])->name('newsletter.subscribe');
     Route::get('/unsubscribe', 'NewsletterController@unsubscribe')->name('newsletter.unsubscribe');
 
     //Enquiry
-    Route::post('/enquiry', 'EnquiryController@enquiry')->name('enquiry.submit');
-    Route::post('/enquiryHelp', 'EnquiryController@enquiryHelp')->name('enquiry.help.submit');
-    Route::post('/enquiryLite', 'EnquiryController@enquiryLite')->name('enquiry.lite.submit');
-    Route::post('/enquiry/planner', 'EnquiryController@planner')->middleware('throttle:10,1')->name('enquiry.planner.submit');
+    /* each form: Google reCAPTCHA checkbox + its own rate limit counter */
+    Route::post('/enquiry', 'EnquiryController@enquiry')->middleware(['throttle:10,1,enquiry', \App\Http\Middleware\VerifyRecaptcha::class])->name('enquiry.submit');
+    Route::post('/enquiryHelp', 'EnquiryController@enquiryHelp')->middleware(['throttle:10,1,enquiry-help', \App\Http\Middleware\VerifyRecaptcha::class])->name('enquiry.help.submit');
+    Route::post('/enquiryLite', 'EnquiryController@enquiryLite')->middleware(['throttle:10,1,enquiry-lite', \App\Http\Middleware\VerifyRecaptcha::class])->name('enquiry.lite.submit');
+    Route::post('/enquiry/planner', 'EnquiryController@planner')->middleware(['throttle:10,1,enquiry-planner', \App\Http\Middleware\VerifyRecaptcha::class])->name('enquiry.planner.submit');
 
     //Aside
     Route::get('/get-aside', 'WebController@getAside');
diff --git a/tools/build-assets.ps1 b/tools/build-assets.ps1
index cf540f5..2c4528a 100644
--- a/tools/build-assets.ps1
+++ b/tools/build-assets.ps1
@@ -13,7 +13,7 @@ $sources = @()
 $sources += Get-ChildItem $css -Filter '*-v2*.css' | Where-Object { $_.Name -notlike '*.min.css' -and $_.Name -notlike '*.critical.css' }
 $sources += Get-ChildItem $js -Filter '*-v2*.js' | Where-Object { $_.Name -notlike '*.min.js' }
 foreach ($n in 'custom.css', 'main.css', 'responsive.css') { $p = Join-Path $css $n; if (Test-Path $p) { $sources += Get-Item $p } }
-foreach ($n in 'main.js', 'enquiry.js', 'newsletter.js', 'input.js', 'aside.js') { $p = Join-Path $js $n; if (Test-Path $p) { $sources += Get-Item $p } }
+foreach ($n in 'main.js', 'enquiry.js', 'newsletter.js', 'input.js', 'aside.js', 'recaptcha-forms.js') { $p = Join-Path $js $n; if (Test-Path $p) { $sources += Get-Item $p } }
 
 $totalIn = 0; $totalOut = 0; $manifest = [ordered]@{}
 foreach ($s in $sources) {
````
