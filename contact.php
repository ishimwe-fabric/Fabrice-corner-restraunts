<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Contact Us';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
        $error = 'Please complete all fields and enter a valid email address.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (customer_name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $success = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="section-kicker">WE'D LOVE TO HEAR FROM YOU</div><h1>Say <em>hello.</em></h1><p>Questions, feedback or just want to say hi? Send us a message.</p></section>
<section class="section contact-layout">
  <div class="contact-info"><div class="section-kicker">GET IN TOUCH</div><h2>Let's talk<br><em>over good food.</em></h2>
    <div class="contact-line"><span>⌖</span><div><small>VISIT US</small><strong>Kigali, Rwanda</strong></div></div>
    <div class="contact-line"><span>☎</span><div><small>CALL US</small><strong><a href="tel:+250782728905">+250 782 728 905</a></strong></div></div>
    <div class="contact-line"><span>✉</span><div><small>EMAIL US</small><strong>Call or WhatsApp us</strong></div></div>
    <p class="form-hint">Call or WhatsApp us for enquiries and order assistance.</p>
  </div>
  <div class="form-card">
    <?php if ($success): ?><div class="alert success">Thank you for contacting us. Your message has been saved successfully.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="contact.php" class="site-form">
      <label>Full name<input name="customer_name" required maxlength="100" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" placeholder="Your full name"></label>
      <label>Email address<input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com"></label>
      <label>Subject<input name="subject" required maxlength="150" value="<?= htmlspecialchars($_POST['subject'] ?? '') ?>" placeholder="How can we help?"></label>
      <label>Your message<textarea name="message" rows="5" required placeholder="Write your message here..."><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea></label>
      <button class="btn btn-primary form-submit" type="submit">Send message <span>→</span></button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
