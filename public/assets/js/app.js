document.addEventListener('DOMContentLoaded', () => {
  // Tabel lebar ditampilkan sebagai kartu berlabel di layar ponsel.
  if (window.matchMedia('(max-width: 767.98px)').matches) {
    document.querySelectorAll('.table-responsive > table').forEach(table => {
      const labels = Array.from(table.querySelectorAll('thead th')).map(th => th.textContent.trim());
      table.classList.add('mobile-card-table');
      table.querySelectorAll('tbody tr').forEach(row => {
        Array.from(row.cells).forEach((cell, index) => {
          if (row.cells.length === 1 || cell.colSpan > 1) return;
          cell.dataset.label = labels[index] || '';
        });
      });
    });
  }

  const btn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('sidebarBackdrop');
  if (btn && sidebar) {
    const toggle = (force) => {
      sidebar.classList.toggle('show', force);
      if (backdrop) backdrop.classList.toggle('show', sidebar.classList.contains('show'));
    };
    btn.addEventListener('click', () => toggle());
    if (backdrop) backdrop.addEventListener('click', () => toggle(false));
  }

  // Modal konfirmasi hapus (dipakai banyak modul)
  const form = document.getElementById('deleteForm');
  const label = document.getElementById('deleteName');
  if (form) {
    document.querySelectorAll('[data-delete-url]').forEach(delBtn => {
      delBtn.addEventListener('click', () => {
        form.action = delBtn.dataset.deleteUrl;
        if (label) label.textContent = delBtn.dataset.deleteName || '';
      });
    });
  }

  // Efek ripple halus saat menekan tombol gradasi
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!prefersReduced) {
    document.querySelectorAll('.btn-green, .btn-gold, .btn-hero-glass').forEach(el => {
      el.addEventListener('click', (e) => {
        const rect = el.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const ripple = document.createElement('span');
        ripple.className = 'btn-ripple';
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
        ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
        el.appendChild(ripple);
        setTimeout(() => ripple.remove(), 600);
      });
    });

    // Animasi count-up untuk angka KPI (.stat-value)
    document.querySelectorAll('.stat-value').forEach(el => {
      const original = el.textContent.trim();
      const match = original.match(/^(Rp\s*)?([\d.]+)$/);
      if (!match) return;
      const prefix = match[1] || '';
      const target = parseInt(match[2].replace(/\./g, ''), 10);
      if (!Number.isFinite(target) || target <= 0) return;

      const duration = 680;
      const start = performance.now();
      const fmt = (n) => prefix + Math.round(n).toLocaleString('id-ID');

      const step = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = progress < 1 ? fmt(target * eased) : original;
        if (progress < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  }
});
