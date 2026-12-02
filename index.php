<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Home';
$stmt = $pdo->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY id DESC LIMIT 3");
$featured = $stmt->fetchAll();
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">FRESH • LOCAL • DELICIOUS</span>
    <h1>Good food.<br><em>Good mood.</em></h1>
    <p>Welcome to Fabrice Corner Restaurant — a warm place for memorable meals, fresh ingredients and moments worth sharing.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="menu.php">Explore our menu <span>→</span></a>
      <a class="btn btn-outline" href="reservation.php">Book a table</a>
    </div>
    <div class="hero-note"><span class="dot"></span> Freshly prepared, every day</div>
  </div>
  <div class="hero-visual">
    <img src="https://images.unsplash.com/photo-1547592180-85f173990554?auto=format&fit=crop&w=1100&q=85" alt="Freshly prepared restaurant meal">
    <div class="floating-card"><strong>Made with care</strong><small>Every plate tells a story.</small></div>
  </div>
</section>
<section class="section intro-section">
  <div class="section-kicker">A TASTE TO REMEMBER</div>
  <div class="intro-grid">
    <h2>More than a meal.<br><em>It's an experience.</em></h2>
    <p>At Fabrice Corner Restaurant, we bring people together around honest, flavourful food. From quick lunches to relaxed dinners, there's always a seat waiting for you.</p>
  </div>
</section>
<section class="section menu-preview">
  <div class="section-heading">
    <div><div class="section-kicker">FROM OUR KITCHEN</div><h2>Guest favourites</h2></div>
    <a class="text-link" href="menu.php">View full menu <span>↗</span></a>
  </div>
  <div class="food-grid">
    <?php foreach ($featured as $item): ?>
      <article class="food-card">
        <img src="<?= htmlspecialchars($item['item_name'] === 'Iced Lemon Mint' ? 'images/iced-lemon-mint.png' : $item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>">
        <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item['category']) ?></span>
          <h3><?= htmlspecialchars($item['item_name']) ?></h3>
          <p><?= htmlspecialchars($item['description']) ?></p>
          <strong class="price"><?= number_format((float)$item['price'], 0) ?> RWF</strong>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (!$featured): ?><p class="empty-state">Menu items will appear here after you import the database.</p><?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
