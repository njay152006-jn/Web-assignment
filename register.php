<?php
// Demonstration form: validates and displays submitted data; it does not store submissions.
$submitted = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$fields = ['name' => 'Full name', 'email' => 'Email address', 'phone' => 'Phone number', 'program' => 'Program of interest', 'message' => 'Message'];
$data = [];
$errors = [];
if ($submitted) {
  foreach ($fields as $key => $label) { $data[$key] = trim((string)($_POST[$key] ?? '')); }
  if ($data['name'] === '') $errors[] = 'Please enter your name.';
  if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
  if ($data['program'] === '') $errors[] = 'Please choose a program.';
}
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Registration | Alex Morgan</title><link rel="stylesheet" href="style.css"><script src="https://code.jquery.com/jquery-3.7.1.min.js"></script></head><body>
<header class="site-header"><a class="brand" href="index.html">AM<span>.</span></a><nav aria-label="Main navigation"><a href="index.html">Home</a><a href="resume.html">Résumé</a><a class="active" href="register.php">Register</a></nav></header>
<main class="form-page"><div class="form-intro"><p class="eyebrow">SAMPLE APPLICATION</p><h1>Let’s get started.</h1><p class="lead">Share a few details below. After submission, your information will appear on this page for review.</p><div class="note"><strong>Demo notice</strong><br>This assignment example displays your submission and does not save it.</div></div>
<div class="form-card">
<?php if ($submitted && !$errors): ?>
  <div class="success-mark">✓</div><p class="eyebrow">SUBMISSION RECEIVED</p><h2>Thanks, <?= h($data['name']) ?>.</h2><p class="muted">Here are the details you submitted:</p><dl class="submitted-data">
  <?php foreach ($fields as $key => $label): ?><dt><?= h($label) ?></dt><dd><?= nl2br(h($data[$key] ?: 'Not provided')) ?></dd><?php endforeach; ?>
  </dl><a class="button" href="register.php">Submit another response</a>
<?php else: ?>
  <?php if ($errors): ?><div class="error-box" role="alert"><strong>Please check the form:</strong><ul><?php foreach ($errors as $error): ?><li><?= h($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
  <form id="registration-form" method="post" action="register.php" novalidate>
    <label for="name">Full name <span>*</span></label><input id="name" name="name" autocomplete="name" required value="<?= h($data['name'] ?? '') ?>" placeholder="Your name">
    <label for="email">Email address <span>*</span></label><input id="email" name="email" type="email" autocomplete="email" required value="<?= h($data['email'] ?? '') ?>" placeholder="you@example.com">
    <label for="phone">Phone number</label><input id="phone" name="phone" type="tel" autocomplete="tel" value="<?= h($data['phone'] ?? '') ?>" placeholder="Optional">
    <label for="program">Program of interest <span>*</span></label><select id="program" name="program" required><option value="">Choose a program</option><?php foreach (['Web Development','Information Technology','Digital Design','Other'] as $option): ?><option <?= (($data['program'] ?? '') === $option) ? 'selected' : '' ?>><?= h($option) ?></option><?php endforeach; ?></select>
    <label for="message">Message</label><textarea id="message" name="message" rows="4" placeholder="Anything else you would like us to know?"><?= h($data['message'] ?? '') ?></textarea>
    <p class="required-note">* Required fields</p><button class="button" type="submit">Submit application</button><p class="form-feedback" aria-live="polite"></p>
  </form>
<?php endif; ?>
</div></main><footer><span>© <span data-year></span> JAYANT N · Student portfolio</span><a href="index.html">Back to home</a></footer><script src="app.js"></script></body></html>
