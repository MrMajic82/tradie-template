<?php
// REPO PATH: content.php   (server path: ~/sites/NAME/public/content.php)
//
// Every business detail on the site lives here, so swapping the placeholders for the
// client's real details is a one-file change. All values below are PLACEHOLDERS.

return [
    'business'  => 'Your Business Name',
    'tagline'   => 'Quality carpentry & building you can count on',
    'phone'     => '0400 000 000',
    'email'     => 'hello@example.com',
    'area'      => 'Melbourne South-East & Mornington Peninsula',
    'hours'     => 'Mon–Fri 7am–5pm · Sat by appointment',
    'licence'   => 'Licence No. 000000 (placeholder)',
    'abn'       => 'ABN 00 000 000 000 (placeholder)',

    // Shows the yellow "Under construction" banner at the top of every page.
    // true while this is a test or demo copy; set to false when the client goes live.
    'under_construction' => true,

    // Where new quote requests are emailed. Leave empty to only save them in the database.
    'owner_email' => '',

    'services' => [
        ['Decks & Pergolas',   'Timber and composite decks, pergolas and outdoor entertaining areas built to last.'],
        ['Renovations',        'Kitchens, bathrooms, extensions and full-home makeovers, start to finish.'],
        ['Carpentry & Repairs','Doors, windows, skirting, stairs and the small jobs that never get done.'],
        ['Fencing & Gates',    'Timber, Colorbond and pool-compliant fencing, supplied and installed.'],
        ['Retaining Walls',    'Sleeper and block walls that tame a sloping block and stay put.'],
        ['Custom Builds',      'Built-in robes, shelving, benches and one-off pieces made to fit your space.'],
    ],

    'why' => [
        ['Fixed-price quotes',  'You know the cost before we start. No surprises.'],
        ['Licensed & insured',  'Fully covered, with all the paperwork to prove it.'],
        ['Tidy & on time',      'We turn up when we say, and leave the site clean.'],
        ['Work guaranteed',     'If something is not right, we come back and fix it.'],
    ],

    'about' => 'Your Business Name is a local building and carpentry business. We are a small team that cares about getting the details right, from the first measure to the last coat of paint. (Placeholder text: replace with the client\'s real story.)',
];
