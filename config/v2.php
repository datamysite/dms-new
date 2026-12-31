<?php

return [
    /* open-book / notepad styling of the "process" sections (App\Support\ProcessBook). Off unless the server's .env says so */
    'process_book' => (bool) env('V2_PROCESS_BOOK', false),

    /*
     * Inline "critical" first-screen CSS + non-blocking stylesheets (pages declare @section('v2crit', ...), files made by tools/make-critical-all.ps1).
     * OFF by default: in PageSpeed the plain blocking-CSS pages scored 98/98 (TBT 0 ms) while the critical + async mode scored 76-85 (TBT 460-800 ms),
     * because every late stylesheet forces a full style/layout pass inside the measured window. Without this switch the mode was chosen by file
     * timestamps, so an ordinary deploy could flip staging/production into the slower mode by accident.
     * Turn on only to experiment: V2_CRITICAL_CSS=true in .env, and re-measure with PageSpeed before keeping it.
     */
    'critical_css' => (bool) env('V2_CRITICAL_CSS', false),

    /*
     * Service pages (by slug) that use the bootstrap-icons SUBSET and non-blocking custom.css/responsive.css (see @section v2icons / v2cssasync in master).
     * Only add a page after checking its icons against assets/vendor/bootstrap-icons/bi-v2.css: tests/Feature/Seo/AssetPipelineTest does it for every page listed here.
     */
    'fast_pages' => ['boat-advertising', 'taxi-advertising', 'red-taxi', 'red-airport-taxi', 'abu-dhabi-taxi', 'blue-taxi', 'pink-taxi', 'residential-lift', 'commercial-lift', 'dooh-in-metro', 'outdoor-advertising', 'billboards-advertising', 'billboards-abu-dhabi', 'building-wraps', 'hoarding', 'wallscapes', 'bridge-banners', 'flyers-distribution', 'flyers-abu-dhabi', 'flyers-sharjah', 'human-billboards', 'lamp-post', 'unipoles', 'celebrity-marketing', 'bollywood-celebrities', 'sport-personalities', 'public-relations-pr-coverage', 'transit-media', 'airline-advertising', 'airport-advertising', 'dubai-airport', 'sharjah-airport', 'indian-airport', 'seo-services', 'mall-activations-dubai', 'ott-advertising', 'dooh-advertising', 'elevator-advertising', 'influencer-marketing', 'cost-per-lead', 'digital-advertising', 'seo-audit', 'local-seo', 'whatsapp-marketing', 'creative-and-cgi-advertising', 'creative', 'whatsapp-business-api', 'whatsapp-chatbot', 'outdoor-abu-dhabi', 'outdoor-sharjah', 'outdoor-ajman', 'gulf-news', 'khaleej-time', 'forbes', 'arabian-news', 'press-release-distribution', 'digital-pr', 'pr-abu-dhabi', 'real-estate-pr', 'healthcare-pr', 'finance-fintech-pr', 'hospitality-pr'],

    /*
     * Rebuilt service pages without 3D / space-filling pieces, by MAIN service slug (covers the page and every page under it):
     * no 3D pieces in the hero, no 3D objects, glows or dots beside the sections (the large page-name text stays), no globe or
     * process rings. Add each newly rebuilt service group here.
     */
    'clean_groups' => ['outdoor-advertising', 'celebrity-marketing', 'public-relations-pr-coverage', 'transit-media', 'airline-advertising', 'airport-advertising', 'dubai-airport', 'sharjah-airport', 'indian-airport', 'seo-services', 'experiential-marketing', 'digital-advertising', 'influencer-marketing', 'lead-generation', 'whatsapp-marketing', 'creative-and-cgi-advertising', 'press-release-distribution', 'digital-pr', 'pr-abu-dhabi', 'real-estate-pr', 'healthcare-pr', 'finance-fintech-pr', 'hospitality-pr'],

    /*
     * Service pages (by page slug) whose client logo marquee sits right after the hero: the marquee stays still and its logos stay lazy
     * until the page goes "live" (first scroll / touch / click / key, or 8 s; service-v2.js), so it does not run inside the first-load
     * window that PageSpeed measures. The template adds .sv2-quiet-mq to <main>.
     */
    'quiet_marquee' => ['boat-advertising', 'taxi-advertising', 'red-taxi', 'red-airport-taxi', 'abu-dhabi-taxi', 'blue-taxi', 'pink-taxi', 'residential-lift', 'commercial-lift', 'dooh-in-metro', 'billboards-abu-dhabi', 'flyers-abu-dhabi', 'flyers-sharjah', 'whatsapp-marketing', 'transit-media', 'airline-advertising', 'airport-advertising', 'dubai-airport', 'sharjah-airport', 'indian-airport', 'seo-services', 'mall-activations-dubai', 'ott-advertising', 'dooh-advertising', 'elevator-advertising', 'influencer-marketing', 'cost-per-lead', 'digital-advertising', 'seo-audit', 'local-seo', 'creative-and-cgi-advertising', 'creative', 'whatsapp-business-api', 'whatsapp-chatbot', 'outdoor-abu-dhabi', 'outdoor-sharjah', 'outdoor-ajman', 'gulf-news', 'khaleej-time', 'forbes', 'arabian-news', 'bollywood-celebrities', 'press-release-distribution', 'digital-pr', 'pr-abu-dhabi', 'real-estate-pr', 'healthcare-pr', 'finance-fintech-pr', 'hospitality-pr'],
];
