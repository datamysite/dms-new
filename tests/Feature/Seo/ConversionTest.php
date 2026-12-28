<?php

namespace Tests\Feature\Seo;

use App\Http\Requests\EnquiryRequest;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

/** Conversion fixes: lead events for Tag Manager, forms that accept real people, lead source in the team email. */
class ConversionTest extends TestCase
{
    private function asset(string $path): string
    {
        return file_get_contents(public_path($path));
    }

    public function test_real_names_are_accepted_and_junk_is_refused(): void
    {
        $passes = fn (string $n) => Validator::make(['name' => $n], ['name' => EnquiryRequest::NAME_RULES])->passes();
        foreach (['John Smith', 'Ahmed Al-Mansoori', "Sean O'Brien", 'محمد علي', 'Dr. Khan', 'J.K. Rowling', 'José', 'Li'] as $name) {
            $this->assertTrue($passes($name), "should be accepted: $name");
        }
        foreach (['A', '12345', 'John3', 'visit spam.com', 'http://x.ru', '<b>x</b>'] as $name) {
            $this->assertFalse($passes($name), "should be refused: $name");
        }
    }

    public function test_enquiries_about_services_we_sell_are_not_blocked(): void
    {
        $rule = (new EnquiryRequest)->rules()['description'];
        foreach (['We need an AI chatbot for WhatsApp', 'Graphic design and logo design for a girls clothing brand', 'Fix our website issues and grow website traffic', 'Private entertainment event for our credit union'] as $text) {
            $this->assertTrue(Validator::make(['description' => $text], ['description' => $rule])->passes(), "should be accepted: $text");
        }
    }

    public function test_every_form_pushes_a_lead_event_and_clicks_are_tracked(): void
    {
        foreach (['home-v2.js' => "form_type: 'enquiry'", 'service-v2.js' => "form_type: 'quote'", 'enquiry.js' => 'form_type: type'] as $file => $needle) {
            $js = $this->asset("assets/js/$file");
            $this->assertStringContainsString($needle, $js, $file);
            $this->assertStringContainsString('formSubmitEvent', $js, "$file keeps the event Tag Manager already listens to");
        }
        $shell = $this->asset('assets/js/home-v2-shell.js');
        foreach (["event: 'cta_click'", "event: 'form_start'", "event: 'view_service'"] as $event) {
            $this->assertStringContainsString($event, $shell);
        }
    }

    public function test_the_popup_reads_the_phone_at_submit_and_locks_the_button(): void
    {
        $js = $this->asset('assets/js/enquiry.js');
        $this->assertStringContainsString('enquiryPhone(el);', $js);
        $this->assertStringContainsString('btn.disabled = on;', $js);
        $this->assertStringNotContainsString('enquiry-form-exit', $js);
        $this->assertStringNotContainsString("getElementById('cd')", $this->asset('assets/js/main.js'), 'no leftover script for the removed popup');
    }

    public function test_the_team_email_shows_where_the_lead_came_from(): void
    {
        $html = view('web.emails.enquiry', ['name' => 'A', 'phone' => '+971500000000', 'email' => 'a@b.co', 'source_page' => 'https://datamysite.com/outdoor-advertising', 'source_campaign' => 'gclid=abc'])->render();
        $this->assertStringContainsString('Sent from: </strong>https://datamysite.com/outdoor-advertising', $html);
        $this->assertStringContainsString('Campaign: </strong>gclid=abc', $html);
    }

    public function test_forms_show_the_google_rating_and_the_hero_quote_line_is_a_link(): void
    {
        foreach (['/', '/contact-us', '/outdoor-advertising'] as $path) {
            $this->assertStringContainsString('class="hv2-form-proof"', $this->get($path)->getContent(), $path);
        }
        $this->assertStringContainsString('class="sv2-quote-link" href="#hv2-form"', $this->get('/outdoor-advertising')->getContent());
    }

    public function test_longer_popup_labels_and_light_form_heading_stay_readable(): void
    {
        $this->assertStringContainsString('.ctv-form .hv2-form-title { color: #082e23 !important; }', file_get_contents(public_path('assets/css/contact-v2.css')), 'home-v2.css forces white with !important');
        $this->assertStringContainsString('#newsletter-modal-u .form-group:last-of-type .btn { min-width: 0; }', file_get_contents(public_path('assets/css/home-v2-shell.css')));
    }
}
