document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
      toggle.textContent = open ? '✕' : '☰';
    });
  }

  const search = document.getElementById('menuSearch');
  const grid = document.getElementById('menuGrid');
  const filters = document.getElementById('categoryFilters');
  if (search && grid && filters) {
    let activeCategory = 'all';
    const cards = [...grid.querySelectorAll('.menu-item')];
    const empty = document.getElementById('noMenuResults');
    const update = () => {
      const term = search.value.trim().toLowerCase();
      let visible = 0;
      cards.forEach(card => {
        const matchesText = card.dataset.name.includes(term) || card.textContent.toLowerCase().includes(term);
        const matchesCategory = activeCategory === 'all' || card.dataset.category === activeCategory;
        const show = matchesText && matchesCategory;
        card.hidden = !show;
        if (show) visible++;
      });
      if (empty) empty.hidden = visible !== 0;
    };
    search.addEventListener('input', update);
    filters.addEventListener('click', event => {
      const button = event.target.closest('[data-category]');
      if (!button) return;
      activeCategory = button.dataset.category;
      filters.querySelectorAll('.filter-btn').forEach(item => item.classList.toggle('active', item === button));
      update();
    });
  }

  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
  });
});
