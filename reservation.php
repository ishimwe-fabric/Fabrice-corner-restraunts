<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Reservations';
$success = false; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['customer_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = $_POST['reservation_date'] ?? '';
    $time = $_POST['reservation_time'] ?? '';
    $guests = filter_input(INPUT_POST, 'guests', FILTER_VALIDATE_INT);
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $phone === '' || $date === '' || $time === '' || !$guests || $guests < 1 || $guests > 30) {
        $error = 'Please complete every field with valid information. Guest number must be between 1 and 30.';
    } elseif ($date < date('Y-m-d')) {
        $error = 'Please choose today or a future date.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO reservations (customer_name, email, phone, reservation_date, reservation_time, guests) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $date, $time, $guests]);
        $success = true;
    }
}
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="section-kicker">SAVE YOUR SEAT</div><h1>Let's make it <em>a date.</em></h1><p>Choose a time, bring your favourite people and leave the rest to us.</p></section>
<section class="section form-layout">
  <div class="form-aside"><div class="section-kicker">A TABLE FOR YOU</div><h2>Good times<br>start <em>here.</em></h2><p>Complete the form and your reservation request will be saved. Our team can then confirm the booking with you.</p>
    <div class="aside-detail"><span>✦</span><div><strong>Thoughtful service</strong><small>We look forward to welcoming you.</small></div></div>
  </div>
  <div class="form-card">
    <?php if ($success): ?><div class="alert success">Thank you! Your reservation request has been received and saved.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="reservation.php" class="site-form" id="reservationForm">
      <div class="form-row"><label>Full name<input name="customer_name" required maxlength="100" value="<?= htmlspecialchars($_POST['customer_name'] ?? '') ?>" placeholder="Your full name"></label>
      <label>Email address<input type="email" name="email" required maxlength="100" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="you@example.com"></label></div>
      <div class="form-row"><label>Phone number<input name="phone" required maxlength="20" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" placeholder="+250 ..."></label>
      <label>Number of guests<input type="number" name="guests" min="1" max="30" required value="<?= htmlspecialchars($_POST['guests'] ?? '2') ?>"></label></div>
      <div class="form-row"><label>Reservation date<input type="date" name="reservation_date" min="<?= date('Y-m-d') ?>" required value="<?= htmlspecialchars($_POST['reservation_date'] ?? '') ?>"></label>
      <label>Reservation time<input type="time" name="reservation_time" required value="<?= htmlspecialchars($_POST['reservation_time'] ?? '') ?>"></label></div>
      <button class="btn btn-primary form-submit" type="submit">Request a reservation <span>→</span></button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
