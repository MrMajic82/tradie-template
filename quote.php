<?php
// REPO PATH: quote.php   (server path: ~/sites/NAME/public/quote.php)
//
// Receives the "Get a free quote" form, saves it, and (if an owner email is set) emails it.

declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

function back(string $status): never {
    header('Location: /?' . $status . '#quote');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') back('x=1');

// Spam checks: session token + hidden "website" field that real people leave empty.
$token = (string)($_POST['token'] ?? '');
if ($token === '' || !hash_equals((string)($_SESSION['token'] ?? ''), $token)) {
    log_problem('security token did not match (session cookie missing or expired)');
    back('error=1');
}
if (trim((string)($_POST['website'] ?? '')) !== '') back('sent=1');   // bot: pretend success

$name    = trim((string)($_POST['name'] ?? ''));
$phone   = trim((string)($_POST['phone'] ?? ''));
$email   = trim((string)($_POST['email'] ?? ''));
$suburb  = trim((string)($_POST['suburb'] ?? ''));
$job     = trim((string)($_POST['job_type'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

if ($name === '' || $phone === '' || $message === '') back('missing=1');
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) back('missing=1');

$saved = false;
if ($pdo = db()) {
    try {
        $pdo->prepare('INSERT INTO quote_requests (created_at, name, phone, email, suburb, job_type, message)
                       VALUES (NOW(), ?, ?, ?, ?, ?, ?)')
            ->execute([clip($name, 120), clip($phone, 40), clip($email, 160),
                       clip($suburb, 80), clip($job, 80), clip($message, 5000)]);
        $saved = true;
    } catch (Throwable $e) { log_problem('saving quote: ' . $e->getMessage()); }
} else {
    log_problem('no database connection (see the "database:" line above, if any)');
}

$owner = (string)($CONTENT['owner_email'] ?? '');
$mailed = false;
if ($owner !== '') {
    $body = "New quote request\n\nName: $name\nPhone: $phone\nEmail: $email\nSuburb: $suburb\nJob: $job\n\n$message\n";
    $headers = 'From: ' . $CONFIG['mail_from'] . "\r\n" . ($email !== '' ? 'Reply-To: ' . $email . "\r\n" : '')
             . "Content-Type: text/plain; charset=UTF-8";
    $mailed = @mail($owner, 'New quote request from ' . str_replace(["\r", "\n"], ' ', $name), $body, $headers);
}

if ($saved || $mailed) {
    unset($_SESSION['token']);
    back('sent=1');
}
back('error=1');
