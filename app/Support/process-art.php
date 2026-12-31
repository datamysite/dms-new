<?php

/**
 * The right-hand picture of every step in the open-book process block (see ProcessBook).
 *
 * section_key => one picture per step, in step order: [kind, title, labels, note]
 *   kind   a drawing in ProcessBook::draw()
 *   title  caption of the drawing
 *   labels words taken from that step's own title and text (OutdoorProcessBookTest checks this)
 *   note   optional line (form) or stamp (permit)
 *
 * A section that is not listed here keeps its step cards. No digits, prices, results or names of real people.
 */
return [
    /* the home page (resources/views/web/home-v2/process.blade.php; not a database row) */
    'home-process' => [
        ['form', 'Brief', ['Reach', 'Budget', 'Call', 'WhatsApp']],
        ['items', 'Media plan', ['Formats', 'Sites', 'Channels', 'Dates'], 'Cost in AED'],
        ['permit', 'Approvals', ['Creative', 'RTA', 'Municipality'], 'Permit'],
        ['chart', 'Reporting', ['Proof of display', 'Leads', 'Clicks', 'Spend']],
    ],

    'wa-process' => [
        ['form', 'Plan', ['Goal', 'Audience', 'Messages']],
        ['permit', 'Templates', ['English', 'Arabic'], 'Approval'],
        ['pitch', 'Launch', ['Replies', 'Chatbot']],
        ['chart', 'Report', ['Deliveries', 'Replies', 'Enquiries', 'Sales']],
    ],
    'api-process' => [
        ['form', 'Discovery call', ['WhatsApp', 'Reply', 'Systems', 'Documents']],
        ['permit', 'Verification', ['Meta Business Portfolio'], 'Submitted'],
        ['items', 'Number and profile', ['Logo', 'Hours', 'Address', 'Website']],
        ['artwork', 'Templates', ['English', 'Arabic', 'Approval']],
        ['pitch', 'Go live', ['Team', 'Inbox', 'Message']],
    ],
    'bot-process' => [
        ['form', 'Your chats', ['Conversations', 'Customers', 'Leads']],
        ['items', 'Flows', ['Path', 'Bot', 'Person', 'Building']],
        ['artwork', 'Replies', ['English', 'Arabic', 'API']],
        ['permit', 'Testing', ['Typos', 'Language', 'Questions'], 'Tested'],
        ['chart', 'After launch', ['Replies', 'Gaps', 'Weeks', 'Chats']],
    ],
    'cgi-process' => [
        ['form', 'Brief', ['Product', 'Goal', 'Concept', 'Storyboard'], 'Costed plan'],
        ['items', 'Model', ['Product', 'Location', 'Textures', 'Lighting']],
        ['shoot', 'Animation', ['Animate', 'Sound', 'Render', 'Draft']],
        ['chart', 'Results', ['Views', 'Reach', 'Engagement', 'Enquiries']],
    ],
    'cgi-creative-process' => [
        ['form', 'Brand', ['Product', 'Audience', 'Message']],
        ['items', 'Twist', ['Product', 'City', 'Scale']],
        ['route', 'Setting', ['Location', 'Look', 'Brand']],
        ['shoot', 'Storyboard', ['Storyboard', 'Shot', 'Idea']],
    ],
    'ad-process' => [
        ['form', 'Brief', ['Goal', 'Areas', 'Budget', 'Reply']],
        ['items', 'Site options', ['Sites', 'Photos', 'Traffic', 'Price']],
        ['permit', 'Approvals', ['Approvals', 'Print', 'Material'], 'Approved'],
        ['proof', 'Report', ['Install', 'Photos', 'Report']],
    ],
    'sh-process' => [
        ['form', 'Brief', ['Goal', 'Areas', 'Budget']],
        ['items', 'Site options', ['Sites', 'Photos', 'Direction', 'Quote']],
        ['permit', 'Approvals', ['Approvals', 'Print', 'Quality'], 'Approved'],
        ['proof', 'Report', ['Proof', 'Photos', 'Report']],
    ],
    'dooh-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates']],
        ['items', 'Screen plan', ['Locations', 'Plays', 'Quote']],
        ['artwork', 'Creative', ['Files', 'Screen', 'Approved']],
        ['pitch', 'Go live', ['Brief', 'Artwork', 'Screen']],
        ['chart', 'Report', ['Proof of play', 'Impressions', 'Photos']],
    ],
    'dm-process' => [
        ['form', 'Brief', ['Audience', 'Dates', 'Budget']],
        ['items', 'Station plan', ['Stations', 'Screens', 'Plays', 'Quote']],
        ['artwork', 'Artwork', ['Screen', 'Design']],
        ['permit', 'RTA approval', ['Artwork', 'Changes'], 'Submitted'],
        ['chart', 'Live and report', ['Proof of play', 'Photos']],
    ],
    'aj-process' => [
        ['form', 'Brief', ['Goal', 'Reply']],
        ['items', 'Site options', ['Sites', 'Photos', 'Quote']],
        ['permit', 'Approvals', ['Permits', 'Print', 'Material'], 'Approved'],
        ['proof', 'Report', ['Photos', 'Check', 'Report']],
    ],
    'how-we-run-your-outdoor-campaign' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Goal'], 'Costed plan'],
        ['calendar', 'Availability', ['Held', 'Booked']],
        ['artwork', 'Artwork', ['Dubai Municipality', 'Mada Media']],
        ['proof', 'Report', []],
    ],
    'how-we-run-your-billboard-campaign' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Roads'], 'Costed plan'],
        ['calendar', 'Availability', ['Live', 'Booked']],
        ['artwork', 'Artwork', ['Mada Media', 'Content rules']],
        ['proof', 'Report', ['Print', 'Install', 'Date stamp']],
    ],
    'how-to-book-a-human-billboard-team' => [
        ['form', 'Brief', ['Place', 'Dates', 'Hours'], 'Tell us'],
        ['items', 'Options', ['Format', 'Promoters', 'Best hours'], 'Price'],
        ['permit', 'Approvals', ['Artwork', 'Outfits', 'Mall approval'], 'Permit'],
        ['calendar', 'The team', ['Agreed day', 'Supervisor']],
        ['proof', 'Report', ['Photos', 'Route logs', 'Shift']],
    ],
    'how-we-run-your-abu-dhabi-billboard' => [
        ['form', 'Brief', ['Area', 'Dates', 'Budget'], 'Planner'],
        ['calendar', 'Availability', ['Option', 'Booked']],
        ['artwork', 'Artwork', ['Permit', 'Exact size']],
        ['proof', 'Report', ['Dated photos', 'First day', 'Report']],
    ],
    'how-we-run-your-building-wrap-campaign' => [
        ['list', 'Shortlist', ['Facades', 'Scaffolding', 'Buildings'], 'Photos, sizes and costs'],
        ['survey', 'Survey', ['Windows', 'Edges', 'Fixing points']],
        ['artwork', 'Artwork', ['Template', 'Approval', 'Print']],
        ['install', 'Installation', ['Wrap', 'Dated photos']],
    ],
    'how-we-run-your-hoarding-campaign' => [
        ['list', 'Shortlist', ['Construction', 'Roadside', 'Sites'], 'Photos, sizes and costs'],
        ['survey', 'Measure', ['Panels', 'Gates', 'Corners']],
        ['artwork', 'Artwork', ['Panel layout', 'Approval', 'Print']],
        ['proof', 'Dated photos', ['Fit', 'Replace', 'Clear']],
    ],
    'how-we-run-your-wallscape-campaign' => [
        ['list', 'Shortlist', ['Walls', 'Photos', 'Street']],
        ['survey', 'Measure', ['Windows', 'Pipes', 'Edges']],
        ['artwork', 'Artwork', ['Dubai Municipality']],
        ['install', 'Install', ['Vinyl', 'Mural', 'Dated photos']],
    ],
    'bridge-banner-permits-and-lead-times' => [
        ['calendar', 'Site sheets', ['Choose', 'Dates']],
        ['permit', 'Permit', ['Artwork', 'Placement'], 'Approval'],
        ['print', 'Printing', ['Alongside the permit']],
        ['install', 'Installation', ['Overnight']],
    ],
    'how-a-flyer-campaign-runs' => [
        ['form', 'Where you sell', ['Areas', 'Audience', 'Quantity', 'Dates']],
        ['print', 'Design and print', ['Artwork', 'Logo', 'Designers']],
        ['permit', 'Permit', ['Community', 'Building'], 'Access'],
        ['route', 'Distribution', ['Teams', 'Areas', 'Days']],
        ['heat', 'GPS report', ['Heat map', 'Photos', 'Quantities']],
    ],
    'how-a-lamp-post-campaign-runs' => [
        ['form', 'Brief', ['Area', 'Dates', 'Budget', 'Reach']],
        ['route', 'Route plan', ['Poles', 'Faces', 'Price']],
        ['permit', 'Mada Media permit', ['File', 'Track'], 'Permit'],
        ['install', 'Print and install', ['Banners', 'Overnight']],
        ['proof', 'Report', ['Weekly checks', 'Removal']],
    ],
    'how-a-unipole-campaign-runs' => [
        ['form', 'Brief', ['Road', 'Dates', 'Budget', 'Audience']],
        ['list', 'Shortlist', ['Photos', 'Direction', 'Price']],
        ['permit', 'Approvals', ['Media owner', 'Authorities'], 'Hold'],
        ['install', 'Print and install', ['Flex', 'Overnight']],
        ['proof', 'Proof', ['Launch photos', 'Check', 'Removal']],
    ],

    /* transit and airport */
    'transit-process' => [
        ['form', 'Brief', ['Goals', 'Audience', 'Areas', 'Budget']],
        ['items', 'Media plan', ['Formats', 'Routes', 'Quantities'], 'Price'],
        ['artwork', 'Creative', ['Designers', 'Format']],
        ['permit', 'RTA approval', ['Submit', 'Track'], 'Permit'],
        ['install', 'Installation', ['Wraps', 'Panels', 'Screens']],
        ['chart', 'Reporting', ['Installation proof', 'Coverage maps', 'Closing report']],
    ],
    'airline-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Goal'], 'Costed plan'],
        ['calendar', 'Booking', ['Hold', 'Confirm']],
        ['artwork', 'Artwork', ['Video', 'Approval']],
        ['chart', 'Reporting', ['Flights', 'Proof of publication', 'Delivery figures']],
    ],
    'airport-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Zones'], 'Costed plan'],
        ['calendar', 'Booking', ['Hold', 'Confirm']],
        ['artwork', 'Artwork', ['Specs', 'Approval']],
        ['proof', 'Installation', ['Dated photos', 'Short report']],
    ],
    'dxb-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Terminal']],
        ['calendar', 'Availability', ['Live', 'Quote']],
        ['artwork', 'Artwork', ['Format', 'Approval']],
        ['proof', 'Go live', ['Production', 'Installation', 'Photos']],
    ],
    'shj-process' => [
        ['form', 'Your goal', ['Reach', 'Budget', 'Dates'], 'Call or message'],
        ['list', 'Site plan', ['Locations', 'Photos', 'Price']],
        ['artwork', 'Artwork', ['Design', 'Approval']],
        ['proof', 'Launch', ['Print', 'Install', 'Photos']],
    ],
    'ind-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Cities']],
        ['items', 'Plan', ['Airports', 'Formats', 'Dates'], 'Rates in dirhams'],
        ['permit', 'Approve and pay', ['Dubai office'], 'Invoice'],
        ['install', 'On the ground', ['Printing', 'Installation', 'Approvals']],
        ['proof', 'Proof', ['Photos', 'Closing report']],
    ],

    /* celebrity */
    'how-we-run-your-celebrity-campaign' => [
        ['form', 'Brief', ['Product', 'Audience', 'Budget', 'Dates'], 'Post, shoot, appear'],
        ['people', 'Shortlist', ['Names', 'Audience data', 'Brand deals'], 'Indicative fee'],
        ['permit', 'Contract', ['Fee', 'Usage rights', 'Exclusivity'], 'Contract'],
        ['shoot', 'Production', ['Permit', 'Shoot', 'Approved']],
        ['chart', 'Reporting', ['Reach', 'Engagement', 'Report']],
    ],
    'how-we-book-a-bollywood-celebrity' => [
        ['form', 'Brief', ['Product', 'Audience', 'Budget', 'Launch date']],
        ['people', 'Shortlist', ['Stars', 'Options', 'Audience data'], 'Indicative fees'],
        ['pitch', 'Offer', ['Manager', 'Agency', 'Mumbai']],
        ['permit', 'Contract', ['Usage period', 'Territories', 'Exclusivity'], 'In writing'],
        ['shoot', 'Shoot day', ['Travel', 'Permits', 'Visas']],
        ['chart', 'Report', ['Social posts', 'Media', 'Results']],
    ],
    'how-we-sign-an-athlete' => [
        ['form', 'Brief', ['Product', 'Audience', 'Budget', 'Dates']],
        ['people', 'Shortlist', ['Fixtures', 'Training camps', 'Travel'], 'Fees and audience data'],
        ['pitch', 'Offer', ['Agent', 'Fee', 'Rights']],
        ['permit', 'Contract', ['Usage', 'Exclusivity', 'Injury terms'], 'Contract'],
        ['items', 'Logistics', ['Flights', 'Hotel', 'Security'], 'Permits'],
        ['shoot', 'Event day', ['Reach', 'Coverage', 'Results']],
    ],

    /* digital, influencer, PR */
    'da-process' => [
        ['form', 'Brief', ['Audience', 'Budget', 'Dates', 'Goal'], 'Costed plan'],
        ['screen', 'Booking', ['Platform', 'Targeting', 'Booking']],
        ['artwork', 'Creative', ['Video', 'Stills', 'Approvals']],
        ['chart', 'Reporting', ['Impression data', 'Play logs', 'Photos']],
    ],
    'datamysite-influencer-marketing-services' => [
        ['people', 'Shortlist', ['Brief', 'Budget', 'Tier mix'], 'Rates and engagement data'],
        ['permit', 'Contracts', ['Licences', 'Disclosure wording', 'Briefs'], 'Signed'],
        ['screen', 'Content', ['Approved', 'Posted', 'Promo codes']],
        ['chart', 'Report', ['Report', 'Content assets', 'Recommendation']],
    ],
    'gn-process' => [
        ['form', 'Brief', ['News', 'Audience', 'Dates']],
        ['items', 'Angle', ['Press release', 'Feature', 'Expert comment', 'Sponsored content']],
        ['article', 'Writing', ['Release', 'Article', 'Approve']],
        ['pitch', 'Pitching', ['Editor', 'Sponsored slot', 'Follow up']],
        ['chart', 'Report', ['Live link', 'Screenshots', 'Print clippings']],
    ],
    'an-process' => [
        ['form', 'Discovery', ['Business', 'Goals', 'Audience']],
        ['items', 'Angle and route', ['News', 'Interview', 'Comment', 'Sponsored']],
        ['article', 'Content', ['Release', 'Pitch', 'Approve']],
        ['pitch', 'Placement', ['Editor', 'Follow up', 'Interview']],
        ['chart', 'After it runs', ['Live link', 'Screenshots', 'Print pages']],
    ],
    'forbes-process' => [
        ['form', 'Brief', ['News', 'Audience', 'Route']],
        ['article', 'Draft', ['Angle', 'Write', 'Approve']],
        ['pitch', 'Pitch or book', ['Newsroom', 'Sponsored slot', 'Date']],
        ['chart', 'Live', ['Live link', 'Screenshots', 'Reach']],
    ],
    'kt-process' => [
        ['form', 'Call', ['News', 'Audience', 'Dates']],
        ['items', 'Recommendation', ['Press release', 'Feature', 'Expert comment', 'Advertising']],
        ['article', 'Draft', ['Write', 'Review', 'Sign off']],
        ['pitch', 'Pitching', ['Editor', 'Follow up', 'Decision']],
        ['chart', 'Report', ['Live link', 'Screenshots', 'Print clippings']],
    ],
    'pr-process' => [
        ['form', 'Brief', ['Goal', 'Audience', 'Business']],
        ['items', 'Outlet plan', ['Publications', 'Story', 'Editor']],
        ['article', 'Draft', ['Release', 'Feature', 'Review']],
        ['pitch', 'Pitching', ['Pitch', 'Follow up', 'Dates']],
        ['chart', 'Report', ['Links', 'Screenshots', 'Reach figures']],
    ],
    'rl-process' => [
        ['list', 'Shortlist', ['Towers', 'Names', 'Price']],
        ['artwork', 'Design', ['Frame', 'Screen']],
        ['permit', 'Approval', ['Building', 'Management'], 'Approval'],
        ['items', 'Installation', ['Print', 'Install', 'Screens']],
        ['chart', 'Photos', ['Photos', 'Damaged panels']],
    ],
    'cl-process' => [
        ['list', 'Shortlist', ['Area', 'Companies', 'Towers']],
        ['items', 'Plan', ['Names', 'Lifts', 'Format', 'Price']],
        ['artwork', 'Design', ['Screen', 'Frame']],
        ['permit', 'Installation', ['Building', 'Busy hours'], 'Approval'],
        ['chart', 'Reports', ['Photos', 'Play reports']],
    ],
    'tx-permits' => [
        ['list', 'Choose', ['Fleet', 'Format', 'Taxis', 'Dates']],
        ['artwork', 'Artwork', ['Roof', 'Doors', 'Rear']],
        ['permit', 'Approval', ['Design', 'Car list'], 'Permit'],
        ['items', 'Fitting', ['Print', 'Fit', 'Photos']],
        ['list', 'Removal', ['End date', 'Remove']],
    ],
    'rt-process' => [
        ['form', 'Brief', ['Goal', 'Dates', 'Budget']],
        ['list', 'Plan', ['Format', 'Taxis', 'Price']],
        ['artwork', 'Artwork', ['Design', 'Template']],
        ['permit', 'Approval', ['Mada Media', 'File'], 'Permit'],
        ['items', 'Fitting', ['Print', 'Install', 'Photos']],
        ['chart', 'Report', ['Car list', 'Results']],
    ],
    'ad-process' => [
        ['form', 'Brief', ['Goal', 'Areas', 'Budget']],
        ['list', 'Plan', ['Format', 'Taxis', 'Fleet']],
        ['artwork', 'Design', ['Arabic', 'English']],
        ['permit', 'Approval', ['ITC', 'Taxi company'], 'Approval'],
        ['items', 'Fitting', ['Print', 'Fit', 'Photos']],
        ['chart', 'Report', ['Car list', 'Results']],
    ],
    'bt-process' => [
        ['form', 'Brief', ['Goal', 'Dates', 'Budget']],
        ['list', 'Space', ['Free cars', 'Format']],
        ['artwork', 'Design', ['Blue', 'Purple']],
        ['permit', 'Permit', ['Mada Media', 'File'], 'Permit'],
        ['items', 'Fitting', ['Print', 'Fit', 'Photos']],
        ['chart', 'Report', ['Car list', 'Results']],
    ],
    'pt-process' => [
        ['form', 'Brief', ['Audience', 'Offer', 'Budget']],
        ['list', 'Cars', ['Free pink taxis', 'Format']],
        ['artwork', 'Design', ['Family rules']],
        ['permit', 'Permit', ['Mada Media', 'File'], 'Permit'],
        ['items', 'Fitting', ['Print', 'Fit', 'Photos']],
        ['chart', 'Report', ['Scans', 'Calls', 'Codes']],
    ],
    'boat-process' => [
        ['form', 'Brief', ['Goal', 'Dates', 'Area', 'Budget']],
        ['list', 'Options', ['Boat', 'Route', 'Hours', 'Price']],
        ['artwork', 'Artwork', ['Design', 'Artwork']],
        ['permit', 'Permits', ['Print', 'Load'], 'Permit'],
        ['chart', 'Report', ['Photos', 'Video', 'Report']],
    ],
    'el-process' => [
        ['form', 'Brief', ['Areas', 'Dates', 'Budget']],
        ['items', 'Building plan', ['Buildings', 'Formats', 'Positions', 'Rates']],
        ['artwork', 'Artwork', ['Screen', 'Frame', 'Content rules']],
        ['permit', 'Installation', ['Slots', 'Posters', 'Door graphics'], 'Sign off'],
        ['chart', 'Report', ['Photos', 'Play reports', 'Promo code']],
    ],
    /* PR child pages */
    'press-release-distribution-process' => [
        ['form', 'Your news', ['Phone', 'WhatsApp', 'News']],
        ['article', 'Draft', ['Write', 'Release']],
        ['permit', 'Approval', ['Text', 'Quote', 'Photos'], 'Approved'],
        ['pitch', 'Launch day', ['Release', 'Journalists']],
        ['chart', 'Follow up', ['Answer', 'Questions', 'Report']],
    ],
    'digital-pr-process' => [
        ['list', 'Check', ['Coverage', 'Links', 'Competitors']],
        ['items', 'Story ideas', ['Story', 'Ideas', 'Support']],
        ['article', 'Writing', ['Data', 'Quotes', 'Charts']],
        ['pitch', 'Pitching', ['Short list', 'Journalists']],
        ['form', 'Follow up', ['Answer', 'Questions', 'Angles']],
        ['chart', 'Report', ['Links', 'Mentions', 'Visits', 'Keyword positions']],
    ],
    'abu-dhabi-process' => [
        ['form', 'First call', ['News', 'Audience', 'Approve']],
        ['list', 'Plan', ['Outlets', 'Story ideas', 'Dates']],
        ['article', 'Work', ['Write', 'Approve', 'Media']],
        ['chart', 'Report', ['Links', 'Screenshots', 'Office']],
    ],
    'healthcare-pr-process' => [
        ['people', 'Spokespeople', ['Doctors', 'Spokespeople']],
        ['list', 'Subjects', ['Health', 'Subjects', 'Months']],
        ['permit', 'Check', ['Medical team', 'Approval'], 'Checked'],
        ['pitch', 'Pitching', ['Stories', 'Doctor', 'Links']],
    ],
    'finance-fintech-pr-process' => [
        ['list', 'Learn', ['Product', 'Licence', 'Approval rules']],
        ['people', 'Spokespeople', ['Spokespeople', 'Quotes']],
        ['pitch', 'First news', ['News', 'Market comment']],
        ['chart', 'Each month', ['Links', 'Topics', 'Plan']],
    ],
];
