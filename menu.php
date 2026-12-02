<?php
require_once __DIR__ . '/includes/db_connect.php';
$pageTitle = 'Our Menu';
$items = $pdo->query("SELECT id, item_name, category, description, price, image FROM menu_items ORDER BY category, item_name")->fetchAll();
$categories = array_values(array_unique(array_column($items, 'category')));
require __DIR__ . '/includes/header.php';
?>
<section class="page-hero"><div class="section-kicker">GOOD FOOD, GOOD COMPANY</div><h1>Our <em>menu.</em></h1><p>Freshly prepared favourites, made for every kind of craving.</p></section>
<section class="section menu-section">
  <div class="menu-tools">
    <label class="search-wrap"><span>⌕</span><input type="search" id="menuSearch" placeholder="Search dishes..." aria-label="Search menu"></label>
    <div class="filter-list" id="categoryFilters"><button class="filter-btn active" data-category="all">All dishes</button>
      <?php foreach ($categories as $category): ?><button class="filter-btn" data-category="<?= htmlspecialchars(strtolower($category)) ?>"><?= htmlspecialchars($category) ?></button><?php endforeach; ?>
    </div>
  </div>
  <div class="food-grid menu-grid" id="menuGrid">
    <?php foreach ($items as $item): ?>
      <article class="food-card menu-item" data-category="<?= htmlspecialchars(strtolower($item['category'])) ?>" data-name="<?= htmlspecialchars(strtolower($item['item_name'])) ?>">
        <img src="<?= htmlspecialchars($item['item_name'] === 'Iced Lemon Mint' ? 'images/iced-lemon-mint.png' : $item['image']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>" loading="lazy">
        <div class="food-card-body"><span class="food-category"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['item_name']) ?></h3>
      </article>
    <?php endforeach; ?>
  </div>
  <p class="empty-state" id="noMenuResults" hidden>No dishes match your search. Try another name or category.</p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
