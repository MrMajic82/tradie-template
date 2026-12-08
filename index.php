<?php
// REPO PATH: index.php   (server path: ~/sites/NAME/public/index.php)

declare(strict_types=1);
require __DIR__ . '/bootstrap.php';

if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(16));
$c = $CONTENT;
$sent    = isset($_GET['sent']);
$error   = isset($_GET['error']);
$missing = isset($_GET['missing']);
$phoneLink = preg_replace('/\D+/', '', $c['phone']);
?>
<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['business']) ?> | <?= e($c['tagline']) ?></title>
<meta name="description" content="<?= e($c['business']) ?>: <?= e($c['tagline']) ?>. Serving <?= e($c['area']) ?>. Get a free quote.">
<?php if (!empty($CONFIG['noindex'])): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header class="top">
  <div class="wrap bar">
    <a class="logo" href="/"><span class="logo-mark"><?= e(strtoupper(substr($c["business"], 0, 1))) ?></span><?= e($c['business']) ?></a>
    <nav>
      <a href="#services">Services</a>
      <a href="#why">Why us</a>
      <a href="#about">About</a>
      <a href="#quote">Quote</a>
    </nav>
    <a class="btn btn-call" href="tel:<?= e($phoneLink) ?>">Call <?= e($c['phone']) ?></a>
  </div>
</header>

<section class="hero">
  <div class="wrap">
    <p class="eyebrow"><?= e($c['area']) ?></p>
    <h1><?= e($c['tagline']) ?></h1>
    <p class="lead">Decks, renovations, fencing and custom carpentry. Fixed-price quotes, tidy sites and work that lasts.</p>
    <div class="actions">
      <a class="btn" href="#quote">Get a free quote</a>
      <a class="btn btn-ghost" href="tel:<?= e($phoneLink) ?>"><?= e($c['phone']) ?></a>
    </div>
  </div>
</section>

<section id="services" class="block">
  <div class="wrap">
    <h2>What we do</h2>
    <div class="grid">
      <?php foreach ($c['services'] as [$title, $text]): ?>
        <article class="card">
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="why" class="block dark">
  <div class="wrap">
    <h2>Why choose us</h2>
    <div class="grid four">
      <?php foreach ($c['why'] as [$title, $text]): ?>
        <div class="why">
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="work" class="block">
  <div class="wrap">
    <h2>Recent work</h2>
    <p class="muted">Photos of finished jobs go here once the client supplies them.</p>
    <div class="grid three">
      <?php foreach (['Deck &amp; pergola', 'Kitchen renovation', 'Retaining wall'] as $i => $label): ?>
        <div class="tile t<?= $i + 1 ?>"><span><?= $label ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="about" class="block alt">
  <div class="wrap narrow">
    <h2>About us</h2>
    <p><?= e($c['about']) ?></p>
    <p class="muted"><?= e($c['licence']) ?> · <?= e($c['abn']) ?></p>
  </div>
</section>

<section id="quote" class="block">
  <div class="wrap two">
    <div>
      <h2>Get a free quote</h2>
      <p>Tell us about the job and we will get back to you, usually within one business day.</p>
      <ul class="contact">
        <li><strong>Phone</strong> <a href="tel:<?= e($phoneLink) ?>"><?= e($c['phone']) ?></a></li>
        <li><strong>Email</strong> <?= e($c['email']) ?></li>
        <li><strong>Hours</strong> <?= e($c['hours']) ?></li>
        <li><strong>Areas</strong> <?= e($c['area']) ?></li>
      </ul>
    </div>

    <form class="form" method="post" action="/quote.php">
      <?php if ($sent): ?>
        <p class="notice ok">Thanks! Your request is in and we will be in touch soon.</p>
      <?php elseif ($error): ?>
        <p class="notice bad">Sorry, something went wrong sending that. Please call us on <?= e($c['phone']) ?>.</p>
      <?php elseif ($missing): ?>
        <p class="notice bad">Please fill in your name, phone and a few details about the job.</p>
      <?php endif; ?>

      <input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <label>Your name <input type="text" name="name" required maxlength="120"></label>
      <div class="row">
        <label>Phone <input type="tel" name="phone" required maxlength="40"></label>
        <label>Email (optional) <input type="email" name="email" maxlength="160"></label>
      </div>
      <div class="row">
        <label>Suburb <input type="text" name="suburb" maxlength="80"></label>
        <label>Type of job
          <select name="job_type">
            <option value="">Choose…</option>
            <?php foreach ($c['services'] as [$title]): ?>
              <option><?= e($title) ?></option>
            <?php endforeach; ?>
            <option>Something else</option>
          </select>
        </label>
      </div>
      <label>About the job <textarea name="message" rows="5" required maxlength="5000"></textarea></label>
      <button class="btn" type="submit">Send my request</button>
    </form>
  </div>
</section>

<footer class="foot">
  <div class="wrap">
    <p>&copy; <?= date('Y') ?> <?= e($c['business']) ?> · <?= e($c['licence']) ?></p>
    <p class="credit">
      <a href="https://majicsites.online" target="_blank" rel="noopener">Custom site built by
        <span class="m-hat">M<svg viewBox="0 0 24 18" aria-hidden="true"><path d="M12 0 L20 14 L4 14 Z" fill="#c9a227"/><rect x="1" y="13" width="22" height="3" rx="1.5" fill="#c9a227"/></svg></span>ajicSites</a>
    </p>
  </div>
</footer>

</body>
</html>
