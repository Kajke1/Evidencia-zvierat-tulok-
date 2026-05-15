/* Útulok Labky – main.js */

document.addEventListener('DOMContentLoaded', () => {

  const toggle = document.querySelector('.nav-toggle');
  const navLinks = document.querySelector('.nav-links');
  if (toggle && navLinks) {
    toggle.addEventListener('click', () => {
      navLinks.classList.toggle('nav-open');
    });
  }

  document.querySelectorAll('.alert[data-auto-dismiss]').forEach(el => {
    setTimeout(() => {
      el.style.transition = 'opacity .5s';
      el.style.opacity    = '0';
      setTimeout(() => el.remove(), 500);
    }, 5000);
  });

  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      const msg = el.dataset.confirm || 'Naozaj chcete vymazať tento záznam?';
      if (!confirm(msg)) e.preventDefault();
    });
  });

  document.querySelectorAll('.filter-bar select').forEach(sel => {
    sel.addEventListener('change', () => sel.closest('form').submit());
  });

  const animateNum = (el) => {
    const target = parseInt(el.textContent, 10);
    if (isNaN(target) || target === 0) return;
    let cur = 0;
    const step = Math.ceil(target / 40);
    const timer = setInterval(() => {
      cur = Math.min(cur + step, target);
      el.textContent = cur;
      if (cur >= target) clearInterval(timer);
    }, 30);
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll('.stat-num').forEach(animateNum);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('.stats-bar').forEach(el => observer.observe(el));

  document.querySelectorAll('img[data-fallback]').forEach(img => {
    img.addEventListener('error', () => {
      img.src = img.dataset.fallback;
    });
  });

  const currentPath = window.location.pathname;
  document.querySelectorAll('.sidebar-nav a').forEach(a => {
    if (a.getAttribute('href') === currentPath ||
        (a.getAttribute('href') !== '/utulok/public/admin' && currentPath.startsWith(a.getAttribute('href')))) {
      a.classList.add('active');
    }
  });

});
