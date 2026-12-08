<?php

require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Blogs;
use App\Models\MetaTags;
use App\Models\ServiceSection;
use App\Models\ServiceSectionRevision;
use App\Models\Services;
use Illuminate\Support\Facades\DB;

function failUnless($ok, $message) { if (!$ok) throw new RuntimeException($message); }
function sectionFor($slug, $key) {
    $service = Services::where('slug', $slug)->firstOrFail();
    return [$service, ServiceSection::where('service_id', $service->id)->where('section_key', $key)->first()];
}
function saveSection($slug, $key, $changes) {
    [$service, $row] = sectionFor($slug, $key);
    if (!$row) {
        $row = new ServiceSection(['service_id' => $service->id, 'area' => 'main', 'section_key' => $key, 'type' => 'content', 'sort_order' => 50, 'is_active' => true]);
    } else {
        ServiceSectionRevision::create([
            'section_id' => $row->id, 'service_id' => $service->id, 'action' => 'update',
            'snapshot' => $row->only(['area','section_key','type','title','content','sort_order','is_active']),
        ]);
    }
    foreach ($changes as $field => $value) $row->{$field} = $value;
    $row->save();
    return $row;
}
function replaceOnce($html, $find, $replace, $label) {
    $count = substr_count($html, $find);
    failUnless($count === 1, "$label: expected one matching text, found $count");
    return str_replace($find, $replace, $html);
}
function replaceRegexOnce($html, $pattern, $replace, $label) {
    $html = preg_replace($pattern, $replace, $html, -1, $count);
    failUnless($count === 1, "$label: expected one matching fragment, found $count");
    return $html;
}
function replaceParagraph($html, $needle, $replacement, $label) {
    $count = 0;
    $html = preg_replace_callback('~<p\b([^>]*)>(.*?)</p>~is', function ($m) use ($needle, $replacement, $label, &$count) {
        if (stripos(html_entity_decode(strip_tags($m[2])), $needle) === false) return $m[0];
        $count++;
        return '<p' . $m[1] . '>' . htmlspecialchars($replacement, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
    }, $html);
    failUnless($count === 1, "$label: expected one paragraph, found $count");
    return $html;
}
function changeHeading($html, $old, $tag, $new = null) {
    $count = 0;
    $html = preg_replace_callback('~<(h[1-6])([^>]*)>(.*?)</\1>~is', function ($m) use ($old, $tag, $new, &$count) {
        $plain = html_entity_decode(trim(preg_replace('/\s+/u', ' ', strip_tags($m[3]))), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($plain !== $old) return $m[0];
        $count++;
        $body = $new === null ? $m[3] : htmlspecialchars($new, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        return '<' . $tag . $m[2] . '>' . $body . '</' . $tag . '>';
    }, $html);
    failUnless($count === 1, "Heading '$old': expected one match, found $count");
    return $html;
}
function faqPairs($html) {
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="utf-8"?><div id="faq-root">' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();
    $xpath = new DOMXPath($dom); $out = [];
    foreach ($xpath->query('//*[contains(concat(" ",normalize-space(@class)," ")," card ")]') as $card) {
        $q = $xpath->query('.//*[contains(@class,"faq-title")]', $card)->item(0) ?: $xpath->query('.//h5', $card)->item(0);
        $a = $xpath->query('.//*[contains(@class,"card-body")]', $card)->item(0);
        if (!$q || !$a) continue;
        $answer = ''; foreach ($a->childNodes as $child) $answer .= $dom->saveHTML($child);
        $question = trim(preg_replace('/\s+/u', ' ', html_entity_decode($q->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $answer = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($answer), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        $out[] = [$question, $answer];
    }
    return $out;
}
function setFaqs($slug, $title, $newQuestions, $answerReplacements = [], $titleOnly = false) {
    [, $row] = sectionFor($slug, 'faq');
    failUnless($row, "Missing FAQ row for $slug");
    $pairs = faqPairs($row->content);
    foreach ($pairs as &$pair) {
        foreach ($answerReplacements as $needle => $replacement) if (stripos($pair[1], $needle) !== false) $pair[1] = $replacement;
        $pair[1] = str_replace(['"Over-The-Top"','"Non-Skippable"','"Clickable"','"snackable"','"Cold Drink"','"Impression"','"viewing cone"','"Short-Burst"','"Flash"','Yes!'], ['Over-The-Top','Non-Skippable','Clickable','snackable','Cold Drink','Impression','viewing cone','Short-Burst','Flash','Yes.'], $pair[1]);
    }
    unset($pair);
    if ($newQuestions) {
        $byQuestion = [];
        foreach ($pairs as $pair) $byQuestion[$pair[0]] = $pair[1];
        $ordered = $newQuestions;
        foreach ($pairs as $pair) if (!isset($newQuestions[$pair[0]])) $ordered[$pair[0]] = $byQuestion[$pair[0]];
        $pairs = [];
        foreach ($ordered as $q => $a) $pairs[] = [$q, $a];
    }
    $cards = '';
    foreach ($pairs as $i => [$q, $a]) {
        $n = $i + 1;
        $cards .= '<div class="card"><div class="card-header" id="faqHeading-' . $n . '"><div class="mb-0"><h5 class="faq-title" data-toggle="collapse" data-target="#faqCollapse-' . $n . '" data-aria-expanded="' . ($i === 0 ? 'true' : 'false') . '" data-aria-controls="faqCollapse-' . $n . '"><span class="badge">&nbsp;</span>' . htmlspecialchars($q, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h5></div></div><div id="faqCollapse-' . $n . '" class="collapse ' . ($i === 0 ? 'show' : '') . '" aria-labelledby="faqHeading-' . $n . '" data-parent="#accordion"><div class="card-body"><p>' . htmlspecialchars($a, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p></div></div></div>';
    }
    $content = '<section id="service-cards" class="blog-section section faq-new-section"><div class="container"><div class="row gy-4 first-row"><div class="col-lg-12 vertical-center"><h2 class="text-center">' . htmlspecialchars($title, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h2><div class="faq" id="accordion">' . $cards . '</div></div></div></div></section>';
    saveSection($slug, 'faq', ['title' => $title, 'content' => $content]);
}
function insertServiceSchema($slug, $name, $serviceType, $lowPrice) {
    $path = $slug === 'mall-activations-dubai' ? '/experiential-marketing/mall-activations-dubai' : '/digital-advertising/' . $slug;
    $json = json_encode([
        '@context' => 'https://schema.org', '@type' => 'Service', 'name' => $name, 'serviceType' => $serviceType,
        'url' => "{{ url('$path') }}",
        'areaServed' => [['@type' => 'City', 'name' => 'Dubai'], ['@type' => 'Country', 'name' => 'United Arab Emirates']],
        'provider' => ['@type' => 'Organization', 'name' => 'DataMySite Marketing', 'url' => "{{ url('/') }}"],
        'offers' => ['@type' => 'AggregateOffer', 'priceCurrency' => 'AED', 'lowPrice' => (string) $lowPrice],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    $content = "<script type=\"application/ld+json\">\n" . $json . "\n</script>";
    [$service, $row] = sectionFor($slug, 'service-schema');
    if (!$row) {
        ServiceSection::create(['service_id'=>$service->id,'area'=>'after_main','section_key'=>'service-schema','type'=>'script','title'=>'Service JSON-LD','content'=>$content,'sort_order'=>60,'is_active'=>true]);
    } else saveSection($slug, 'service-schema', ['area'=>'after_main','type'=>'script','title'=>'Service JSON-LD','content'=>$content,'sort_order'=>60,'is_active'=>true]);
}

DB::transaction(function () {
    // Mall Activations
    $hero = sectionFor('mall-activations-dubai', 'hero')[1];
    $h = $hero->content;
    $h = replaceOnce($h, 'Mall Activations in Dubai', 'Mall Activation Services in Dubai', 'Mall H1');
    $h = changeHeading($h, 'Engage, Inspire & Convert', 'h2', 'Mall Activations in Dubai That Engage, Inspire and Convert');
    $h = changeHeading($h, 'with Experiential Marketing', 'p');
    $h = replaceParagraph($h, 'Dubai malls are among the highest-footfall venues', 'Dubai malls are among the highest footfall venues on earth. As a mall activation agency, DataMySite Marketing turns that footfall into engagement. We design and run activations that let thousands of shoppers experience your brand in person, in a controlled space built for conversion.', 'Mall hero');
    saveSection('mall-activations-dubai', 'hero', ['title'=>'Hero: Mall Activation Services in Dubai','content'=>$h]);

    $r = sectionFor('mall-activations-dubai','what-we-deliver')[1]; $c=changeHeading($r->content,'What We Deliver','h2','What Our Mall Activations Include');
    $c=replaceOnce($c,'/experiential-marketing/mall-activations-dubai">12 mall activation ideas for Dubai malls','/dubai-mall-activations-experiential-marketing-guide">Read our guide to running mall activations in Dubai','Mall guide link');
    saveSection('mall-activations-dubai','what-we-deliver',['title'=>'What Our Mall Activations Include','content'=>$c]);

    $r=sectionFor('mall-activations-dubai','datamysite-s-mall-activation-process')[1]; $c=changeHeading($r->content,'DataMySite Marketing’s Mall Activation Process','h2','Our Mall Activation Process');
    foreach(['Concept Development & Strategy','Mall Selection & Permissions','Design & Production','Execution & Engagement','Data Capture & Lead Management','Reporting & Analytics'] as $t) $c=changeHeading($c,$t,'h3');
    $c=replaceParagraph($c,'During the activation, our on-ground team ensures everything runs seamlessly','During the activation, our on ground team keeps everything running, from setup and staff coordination to live interaction with shoppers.','Mall execution copy');
    $c=replaceParagraph($c,'Mall activations aren’t just about awareness','Mall activations are about results as well as awareness.','Mall data copy');
    saveSection('mall-activations-dubai','datamysite-s-mall-activation-process',['title'=>'Our Mall Activation Process','content'=>$c]);

    $r=sectionFor('mall-activations-dubai','why-mall-activations-work-in-dubai')[1]; $c=changeHeading($r->content,'Why Mall Activations Work in Dubai','h2');
    $c=str_replace('alt="Why choose us"','alt="Marketing analytics charts and campaign performance review"',$c);
    saveSection('mall-activations-dubai','why-mall-activations-work-in-dubai',['content'=>$c]);

    $r=sectionFor('mall-activations-dubai','types-of-mall-activations-we-offer')[1]; $c=changeHeading($r->content,'Types of Mall Activations We Offer','h2');
    $c=changeHeading($c,'Benefits of Mall Activations for Your Brand','h2','Benefits of a Mall Activation for Your Brand');
    $c=str_replace(' – ',' : ',$c);
    $c=str_replace('alt="Why choose us"','alt="A team collaborating on a brand strategy"',$c);
    saveSection('mall-activations-dubai','types-of-mall-activations-we-offer',['title'=>'Types of Mall Activations We Offer','content'=>$c]);

    $r=sectionFor('mall-activations-dubai','why-datamysite')[1]; $c=changeHeading($r->content,'Why DataMySite Marketing','h2','Why Choose DataMySite as Your Mall Activation Agency');
    $c=replaceParagraph($c,'End-to-end management','We manage the whole job: concept, design, mall booking, permits, production, staffing and post event reporting on engagement, leads and ROI. We have run activations with our team. See case studies','Mall agency copy');
    $c=preg_replace('~\s*<h4[^>]*>How Much Does a Mall Activation Cost in Dubai\?</h4>\s*<p[^>]*>Cost depends on mall, footprint, duration, and production\.</p>~i','',$c, -1, $removed);
    failUnless($removed === 1, 'Mall embedded cost line not found once');
    saveSection('mall-activations-dubai','why-datamysite',['title'=>'Why Choose DataMySite as Your Mall Activation Agency','content'=>$c]);
    $mallCost='<section class="sv2-tr-prices"><div class="container"><div class="sv2-wrap-head"><h2>How Much Does a Mall Activation Cost in Dubai?</h2><p>Mall activations in Dubai cost from approx AED 15,000 to over AED 400,000. The biggest factors are which mall you choose and where inside that mall your activation sits. A small kiosk in a community mall for a few days sits at the lower end. A large atrium space in a flagship mall such as The Dubai Mall or Mall of the Emirates, with a custom build and a staffed team for several weeks, sits at the top. Production and mall permits are priced on top of the space.</p></div><h3>What Changes the Price</h3><div class="table-responsive"><table class="table"><thead><tr><th>Factor</th><th>How it affects cost</th></tr></thead><tbody><tr><th>The mall</th><td>Flagship malls with the highest footfall charge far more for space than community and neighbourhood malls.</td></tr><tr><th>The spot inside the mall</th><td>A main atrium or centre court costs more than a corridor kiosk, entrance or podium area, even inside the same mall.</td></tr><tr><th>Duration</th><td>Space is booked by the day or week, so a weekend activation and a month long one sit at very different budgets.</td></tr><tr><th>Footprint and build</th><td>A branded kiosk costs less than a custom built booth with screens, VR or gaming stations.</td></tr><tr><th>Staffing</th><td>Promoters, brand ambassadors and hosts are added per day.</td></tr><tr><th>Permits and production</th><td>Mall approvals, printing and fabrication are extra to the space fee.</td></tr></tbody></table></div><p>Send us your mall shortlist, dates and goal, and we will come back with a costed plan for each option.</p></div></section>';
    saveSection('mall-activations-dubai','mall-activation-costs-dubai',['area'=>'main','section_key'=>'mall-activation-costs-dubai','type'=>'content','title'=>'How Much Does a Mall Activation Cost in Dubai?','content'=>$mallCost,'sort_order'=>95,'is_active'=>true]);
    $r=sectionFor('mall-activations-dubai','blogs')[1]; $c=changeHeading($r->content,'Blogs','h2','Mall Activation Guides and Ideas');
    saveSection('mall-activations-dubai','blogs',['title'=>'Mall Activation Guides and Ideas','content'=>$c,'sort_order'=>105]);
    setFaqs('mall-activations-dubai','Mall Activation FAQs',[
        'What is a mall activation?' => 'A mall activation is a short term brand experience set up inside a shopping mall, such as a pop up booth, a sampling stand, a game or a photo zone, where shoppers can try a product or interact with a brand in person.',
        'How much does a mall activation cost in Dubai?' => 'From approx AED 15,000 to over AED 400,000. The price depends mainly on the mall and the spot inside it, then on duration, build and staffing. Production and permits are extra. Share your brief and we will send a costed plan.',
        'Which malls can you activate in?' => 'We plan activations in major malls across Dubai and the UAE, including The Dubai Mall, Mall of the Emirates, City Centre Deira, Ibn Battuta Mall and Dubai Hills Mall, as well as community malls for local campaigns. Availability depends on each mall\'s calendar.',
        'How long does mall approval take?' => 'Book the space and send your designs to the mall at least two week before the start date. Malls review the concept, the booth design and safety details before approving, and busy seasons such as Ramadan, Eid and the Dubai Shopping Festival fill up early.',
        'What’s included in your mall activation package?' => 'Concept design, mall booking, permit applications, booth production and setup, staffing, lead collection and a post event report.',
        'Can mall activations be combined with digital marketing?' => 'Yes. We link activations with social media, influencer appearances and PR so the campaign reaches people who never walked past the booth.',
        'How do you measure campaign success?' => 'We track footfall, engagement rate, leads captured and social reach, and compare them with the goals set at the start.',
        'Is this suitable for small businesses or startups?' => 'Yes. A kiosk in a community mall for a few days is a practical way for a smaller brand to start, and we scale the plan to your budget.',
    ]);
    insertServiceSchema('mall-activations-dubai','Mall Activation Services in Dubai','Mall activation',15000);

    // OTT Advertising
    $r=sectionFor('ott-advertising','hero')[1]; $c=$r->content;
    $c=changeHeading($c,'{{$subservice->name}}','h1','OTT Advertising in Dubai & UAE');
    $c=changeHeading($c,"Turn Your Brand's Digital Presence",'h2','Run OTT Ads in Dubai Where Your Viewers Stream');
    $c=changeHeading($c,'with OTT Advertising at DataMySite Marketing','p');
    saveSection('ott-advertising','hero',['title'=>'Hero: OTT Advertising in Dubai & UAE','content'=>$c]);
    $r=sectionFor('ott-advertising','make-every-view-count-with-us')[1]; $c=changeHeading($r->content,'Make Every View Count with Us','h2','Make Every View Count');
    $c=replaceOnce($c,'UAE streaming subscriptions grew exponentially in the past year. Smart businesses in Dubai are moving their ad spend to OTT platform advertising UAE. OTT platform advertising UAE connects you with viewers during their most engaged moments. At DataMySite Marketing, we don\'t just place ads - we create meaningful connections.  Your brand reaches viewers through their preferred streaming platforms with our OTT Advertising Dubai. Our UAE-based team brings you precise targeting capabilities that put your message in front of the right eye.','Streaming has become how much of the UAE watches TV, and brands in Dubai are moving budget to follow. OTT advertising puts your video in front of viewers while they are settled in and paying attention, on the apps they choose to watch. Our UAE based team plans where your ads run, who sees them and how often, so your message reaches the right people instead of everyone.','OTT main copy');
    $c=replaceOnce($c,'Your OTT Advertising campaign reaches viewers during their most receptive moments.','', 'OTT second copy lead');
    $c=replaceOnce($c,'We place your programmatic OTT campaigns Dubai across leading streaming platforms. Our advertising strategies focus on reaching your ideal customer profile.','We buy across the leading streaming platforms, directly and programmatically, and build each plan around your ideal customer rather than a platform\'s standard package.','OTT second copy');
    $c=preg_replace('~<i\b[^>]*>.*?streaming-side budgets.*?YouTube sits inside a wider streaming plan.*?</i>~is','',$c,-1,$removed);
    failUnless($removed === 1, 'OTT italic notes not found once');
    saveSection('ott-advertising','make-every-view-count-with-us',['title'=>'Make Every View Count','content'=>$c]);
    $platform='<section class="sv2-explain"><div class="container"><h2>OTT Ads Platforms in Dubai We Advertise On</h2><p>Each platform reaches a different audience, so most of our plans use two or three together. These are the main streaming platforms we buy for brands in Dubai and across the UAE.</p><div class="row gy-4"><div class="col-md-6"><article class="h-100"><h3><a href="{{ url(\'/digital-advertising/ott-advertising/starzplay-advertising\') }}">StarzPlay</a></h3><p>A Dubai based streaming service with a large subscriber base across the region, strong with English and Arabic speaking families.</p></article></div><div class="col-md-6"><article class="h-100"><h3><a href="{{ url(\'/digital-advertising/ott-advertising/netflix-advertising\') }}">Netflix</a></h3><p>Video ads around premium series and films, for brands that want to sit next to the biggest titles.</p></article></div><div class="col-md-6"><article class="h-100"><h3><a href="{{ url(\'/digital-advertising/ott-advertising/abudhabitv-advertising\') }}">Abu Dhabi TV (ADtv)</a></h3><p>The streaming platform from Abu Dhabi Media, reaching Arabic speaking viewers with local drama, news and sport.</p></article></div><div class="col-md-6"><article class="h-100"><h3>Shahid</h3><p>MBC Group\'s streaming platform, one of the most watched among Arabic speaking audiences in the GCC.</p></article></div><div class="col-md-6"><article class="h-100"><h3>YouTube on connected TV</h3><p>YouTube watched on smart TVs, bought programmatically alongside the other platforms for extra reach.</p></article></div></div></div></section>';
    saveSection('ott-advertising','ott-advertising-platforms',['area'=>'main','section_key'=>'ott-advertising-platforms','type'=>'content','title'=>'OTT Ads Platforms in Dubai We Advertise On','content'=>$platform,'sort_order'=>35,'is_active'=>true]);
    $r=sectionFor('ott-advertising','beyond-basic-advertising-what-we-do-to-grow-your-brand')[1]; $c=changeHeading($r->content,'Beyond Basic Advertising – What We Do to Grow Your Brand?','h2','What Our OTT Advertising Service Includes');
    foreach(['Real-Time Performance Tracking –','Premium Ad Placements –','Advanced Audience Targeting –','Brand Safety Assurance –','Regular Optimisation –','Transparent Reporting –','Maximum Impact through Smart Targeting –'] as $t) $c=changeHeading($c,$t,'h3',rtrim($t," –"));
    saveSection('ott-advertising','beyond-basic-advertising-what-we-do-to-grow-your-brand',['title'=>'What Our OTT Advertising Service Includes','content'=>$c,'sort_order'=>65]);
    $r=sectionFor('ott-advertising','the-impact-of-ott-advertisement')[1]; $c=changeHeading($r->content,'The impact of OTT Advertisement','h2','The Impact of OTT Advertising');
    $c=replaceOnce($c,'That\'s the kind of impact targeted OTT ads GCC can deliver.','That is the kind of impact well targeted OTT ads deliver across the GCC.','OTT premium placement');
    saveSection('ott-advertising','the-impact-of-ott-advertisement',['title'=>'The Impact of OTT Advertising','content'=>$c,'sort_order'=>75]);
    $r=sectionFor('ott-advertising','why-choose-datamysite-for-ott-advertising')[1]; $c=changeHeading($r->content,'Why choose DataMySite Marketing for OTT Advertising','h2','Why Choose DataMySite as Your OTT Advertising Agency in Dubai');
    $c=replaceOnce($c,'We create engaging video content so you can consult us for video-on-demand advertising UAE.','We also produce the video, so one team handles your ad from script to screen.','OTT production copy');
    $c=replaceOnce($c,'Streaming continues growing in Dubai. Your OTT Advertising Dubai investment positions you for this future.','Streaming keeps growing in Dubai, and the brands that learn it now will buy it better later.','OTT growth copy');
    saveSection('ott-advertising','why-choose-datamysite-for-ott-advertising',['title'=>'Why Choose DataMySite as Your OTT Advertising Agency in Dubai','content'=>$c,'sort_order'=>90]);
    $ottCost='<section class="sv2-explain"><div class="container"><h2>OTT Advertising Cost in the UAE</h2><p>OTT advertising in Dubai starts from AED 15,000 per month on StarzPlay and Shahid. Most platforms charge on a CPM basis, roughly AED 40 to 120 for every thousand views, depending on the platform, how narrow the targeting is and the length of the ad. Video production is priced separately. For platform by platform rates, read our <a href="{{ url(\'/ott-advertising-costs-in-uae-2026-starzplay-netflix-and-more\') }}">OTT advertising costs in the UAE</a>.</p></div></section>';
    saveSection('ott-advertising','ott-advertising-costs-uae',['area'=>'main','section_key'=>'ott-advertising-costs-uae','type'=>'content','title'=>'OTT Advertising Cost in the UAE','content'=>$ottCost,'sort_order'=>85,'is_active'=>true]);
    $r=sectionFor('ott-advertising','blogs')[1]; $c=changeHeading($r->content,'Blogs','h2','OTT Advertising Guides');
    saveSection('ott-advertising','blogs',['title'=>'OTT Advertising Guides','content'=>$c,'sort_order'=>100]);
    setFaqs('ott-advertising','OTT Advertising FAQs',[
        'How much do OTT ads in the UAE cost?' => 'Campaigns start from AED 15,000 per month on StarzPlay and Shahid, with CPMs of roughly AED 40 to 120 depending on the platform, targeting and ad length. Video production is extra.',
        'Which OTT platforms can I advertise on in Dubai?' => 'The main ones are StarzPlay, Netflix, Shahid, Abu Dhabi TV and YouTube on connected TV. We recommend the mix based on your audience, language and budget.',
        'Can I target viewers in one emirate only?' => 'Yes. Streaming ads can be targeted by location, so a campaign can run only in Dubai, only in Abu Dhabi or across the UAE, and can also be narrowed by language, device and the type of content people watch.',
    ]);
    insertServiceSchema('ott-advertising','OTT Advertising in Dubai & UAE','OTT advertising',15000);

    // DOOH Advertising
    $r=sectionFor('dooh-advertising','hero')[1]; $c=changeHeading($r->content,"Improve Your Brand's Visibility",'h2','DOOH Ads in Dubai and the UAE That Get Seen');
    $c=changeHeading($c,'with Our DOOH Advertising Solutions','p');
    $c=replaceParagraph($c,'Digital out-of-home combines the impact of outdoor','Digital out-of-home combines the impact of outdoor with the flexibility of digital. You can rotate creative, run different ads by time of day and update your message in real time. DataMySite Marketing runs DOOH across one of Dubai\'s widest digital screen networks.','DOOH hero');
    saveSection('dooh-advertising','hero',['title'=>'Hero: DOOH Advertising','content'=>$c]);
    $r=sectionFor('dooh-advertising','why-choose-digital-out-of-home-ads-uae')[1]; $c=changeHeading($r->content,'Why Choose Digital Out-of-Home Ads UAE?','h2','Why Choose Digital Out-of-Home Advertising?');
    $c=replaceParagraph($c,'Traditional advertising lacks the flexibility','Printed billboards stay the same for weeks. Digital screens let you change your content in real time to match the hour, the weather or a live event, so your message stays fresh and relevant.','DOOH flexibility copy');
    $c=changeHeading($c,'Our DOOH Network','h2','Our DOOH Screen Network in Dubai');
    $c=replaceRegexOnce($c,'/Hotel digital screens\\s*[^.]*\\./','Hotel digital screens: premium, affluent audiences.','DOOH hotel network copy');
    $c=replaceRegexOnce($c,'/Elevator screens\\s*[^.]*\\./','Elevator screens: a captive audience with high recall.','DOOH elevator network copy');
    saveSection('dooh-advertising','why-choose-digital-out-of-home-ads-uae',['title'=>'Why Choose Digital Out-of-Home Advertising?','content'=>$c]);
    $r=sectionFor('dooh-advertising','our-digital-out-of-home-ads-services')[1]; $c=changeHeading($r->content,'Our Digital out of home ads Services','h2','Our DOOH Advertising Services');
    foreach(['Premium Locations across Dubai','Data-Driven Success','Smart Technology Integration','Maximum Impact, Minimum Waste','Beyond Static Displays','Measurable Returns','Environmental Responsibility','Expert Campaign Management'] as $t) $c=changeHeading($c,$t,'h3');
    $c=replaceOnce($c,'We place your Innovative DOOH campaigns GCC at the forefront of advertising technology.','This keeps your campaign current without new artwork for every update.','DOOH tech copy');
    $c=replaceOnce($c,'DOOH Advertising Dubai targets specific locations and times for optimal audience reach.','We choose the screens and the hours when your audience is actually there.','DOOH targeting copy');
    $c=replaceOnce($c,'Digital out-of-home ads UAE command attention through motion and interactivity.','Moving images and interactive content pull the eye in a way printed boards cannot.','DOOH static-display copy');
    saveSection('dooh-advertising','our-digital-out-of-home-ads-services',['title'=>'Our DOOH Advertising Services','content'=>$c,'sort_order'=>60]);
    $r=sectionFor('dooh-advertising','why-dooh-works')[1]; $c=changeHeading($r->content,'Why DOOH Works','h2');
    $c=replaceParagraph($c,'Real-time updates, dayparting','Real time updates, scheduling by time of day and audience targeting give you campaigns that fit the moment, something static billboards can\'t match.','DOOH works copy');
    $c=preg_replace('~\s*<h4[^>]*>How Much Does DOOH Advertising Cost in Dubai\?</h4>\s*<p[^>]*>Cost depends on the screen network, slots, and duration\.</p>~i','',$c, -1, $removed);
    failUnless($removed === 1, 'DOOH embedded cost line not found once');
    saveSection('dooh-advertising','why-dooh-works',['content'=>$c,'sort_order'=>70]);
    $choose='<section class="sv2-explain"><div class="container"><h2>How to Choose Between Digital Out-of-Home Advertising Companies</h2><p>Many digital out-of-home advertising companies in Dubai resell the same screens, so the difference is in what they do around them. Before you book, ask these questions:</p><ul><li><strong>Network spread:</strong> do they cover malls, roads, metro and buildings, or only one type of screen?</li><li><strong>Audience data:</strong> can they show who passes each screen and when?</li><li><strong>Proof of play:</strong> will you get a report showing every time your ad ran?</li><li><strong>Creative support:</strong> can they adapt your video to each screen size and length?</li><li><strong>Clear pricing:</strong> do they quote by screen, slot and week, with production listed separately?</li></ul><p>A good partner answers all five before you sign.</p></div></section>';
    saveSection('dooh-advertising','how-to-choose-a-dooh-advertising-company',['area'=>'main','section_key'=>'how-to-choose-a-dooh-advertising-company','type'=>'content','title'=>'How to Choose Between Digital Out-of-Home Advertising Companies','content'=>$choose,'sort_order'=>80,'is_active'=>true]);
    $doohCost='<section class="sv2-explain"><div class="container"><h2>How Much Does DOOH Advertising Cost in Dubai?</h2><p>DOOH advertising in Dubai starts from approx AED 10,000 a month on a single screen network and can reach around AED 350,000 a month for premium road, airport or mall packages. The price depends on the network, the number of screens, the slot length and how often your ad plays in the loop, and how long the campaign runs. Video production is priced separately. See our <a href="{{ url(\'/dooh-advertising-dubai-complete-guide-2026\') }}">full DOOH rates by network</a> for a detailed breakdown.</p></div></section>';
    saveSection('dooh-advertising','dooh-advertising-costs-dubai',['area'=>'main','section_key'=>'dooh-advertising-costs-dubai','type'=>'content','title'=>'How Much Does DOOH Advertising Cost in Dubai?','content'=>$doohCost,'sort_order'=>85,'is_active'=>true]);
    $r=sectionFor('dooh-advertising','blogs')[1]; $c=changeHeading($r->content,'Blogs','h2','DOOH Advertising Guides');
    saveSection('dooh-advertising','blogs',['title'=>'DOOH Advertising Guides','content'=>$c,'sort_order'=>90]);
    setFaqs('dooh-advertising','DOOH Advertising FAQs',[
        'How much does DOOH advertising cost in Dubai?' => 'From approx AED 10,000 a month on a single network to around AED 350,000 a month for premium road, airport or mall packages, depending on screens, slot length and duration. Video production is extra.',
        'Do you run DOOH advertising across the UAE or only in Dubai?' => 'Across the UAE. Most campaigns start in Dubai, and we can add screens in Abu Dhabi and Sharjah in the same booking.',
        'Which DOOH screens can I book in Dubai?' => 'Digital unipoles on main roads, petrol station screens, hotel screens, elevator screens, metro screens and mall screens. We recommend the mix based on your audience and budget.',
    ],[
        'DOOH is' => 'DOOH stands for digital out-of-home: large digital screens in malls, on roads and in buildings. It combines the impact of OOH with the flexibility of digital (video, animation, real-time updates).',
        'per-slot' => 'Not always. You share a digital screen with other advertisers, so each slot costs less than renting a whole billboard, and there are no printing or installation fees.',
    ]);
    insertServiceSchema('dooh-advertising','DOOH Advertising in Dubai & UAE','Digital out-of-home advertising',10000);

    // Update only these three metadata records; blank keywords omit the tag from the shared template.
    $meta = [
        'https://datamysite.com/experiential-marketing/mall-activations-dubai' => ['Mall Activation Services in Dubai | Costs & Malls 2027','Plan mall activations in Dubai with one agency: concept, mall booking, permits, booths, staffing and reporting, from approx AED 15,000.'],
        'https://datamysite.com/digital-advertising/ott-advertising' => ['OTT Advertising Dubai & UAE: StarzPlay, Netflix & Shahid','OTT advertising in Dubai starts from AED 15,000 per month on StarzPlay and Shahid, with CPMs of AED 40 to 120 across the UAE\'s most watched streaming platforms.'],
        'https://datamysite.com/digital-advertising/dooh-advertising' => ['DOOH Advertising Dubai & UAE: Screens, Rates & Reach','DOOH advertising in Dubai and across the UAE from AED 10,000 a month: mall, roadside, metro and tower screens, with rates by network and audience data.'],
    ];
    foreach ($meta as $url => [$title, $description]) {
        $record = MetaTags::where('url', $url)->firstOrFail();
        $record->title = $title; $record->description = $description; $record->keywords = null; $record->save();
    }
    // The two live-only snippets previously supplied Service JSON-LD. Keep their records, but let the canonical section rows own that type.
    foreach ([26, 33] as $id) DB::table('snippet_code')->where('id', $id)->update(['snippet_code' => '<!-- Service JSON-LD moved to the page service-schema section. -->', 'updated_at' => now()]);
});

echo "Updated local Mall Activations, OTT Advertising, and DOOH Advertising rows and metadata." . PHP_EOL;
