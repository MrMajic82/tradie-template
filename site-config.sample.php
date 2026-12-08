<?php
// REPO PATH: site-config.sample.php   (top folder of the NAME repo)
//
// This is only a SAMPLE. "site add NAME MrMajic82/NAME" reads it,
// creates the database, and writes the REAL file (site-config.php) one level ABOVE
// the web folder, at ~/sites/NAME/site-config.php.
// The real file is never in GitHub and is never overwritten by a deploy.

return [
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',

    // Address the site sends email FROM (must be on this hosting account).
    'mail_from' => 'noreply@example.com',

    // true on a test copy (keeps search engines away), false on the client's live site.
    'noindex' => true,
];
