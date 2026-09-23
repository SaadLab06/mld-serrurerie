/* MLD tiny motion layer. No deps. ponytail: ~50 lines, off the main thread where it counts. */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1) Image fade-in once loaded (kills the pop-in; shimmer skeleton shows underneath meanwhile).
  document.querySelectorAll('img.js-fade').forEach(function (img) {
    if (img.complete) img.classList.add('is-loaded');
    else img.addEventListener('load', function () { img.classList.add('is-loaded'); }, { once: true });
  });

  // 1b) Header shrink, scroll progress, back-to-top: one scroll listener, rAF-throttled.
  var header = document.querySelector('.site-header');
  var progress = document.querySelector('.scroll-progress');
  var toTop = document.querySelector('.back-to-top');
  var hero = document.querySelector('.hero--tall, .hero');
  var ticking = false;
  // Cache hero height (re-measured on resize) so the scroll frame never reads layout
  // after writing styles — interleaved read/write forced a reflow every frame.
  var heroH = 0;
  function measure() { heroH = hero ? hero.offsetHeight : 0; }
  measure();
  window.addEventListener('resize', measure, { passive: true });
  function onScrollFrame() {
    ticking = false;
    // All layout reads first…
    var y = window.scrollY || document.documentElement.scrollTop;
    var doc = document.documentElement;
    var max = progress ? doc.scrollHeight - doc.clientHeight : 0;
    // …then all writes.
    if (header) header.classList.toggle('is-scrolled', y > 8);
    if (toTop) toTop.classList.toggle('is-visible', y > 600);
    if (progress) progress.style.width = (max > 0 ? Math.min(100, (y / max) * 100) : 0) + '%';
    if (hero && !reduce && y < heroH) {
      hero.style.backgroundPositionY = (50 + y * 0.04) + '%';
    }
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScrollFrame); }
  }, { passive: true });

  // 1c) L'etagere de preuve s'efface une fois le premier bloc de la page depasse
  // (elle a fait son travail) et revient en remontant. Seule la nav reste collee.
  // top < 0 distingue « sorti par le haut » de « pas encore atteint ».
  var firstBlock = document.querySelector('main > *:first-child');
  if (firstBlock && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (entries) {
      var e = entries[0];
      document.body.classList.toggle('is-past-first', !e.isIntersecting && e.boundingClientRect.top < 0);
    }, { rootMargin: '-100px 0px 0px 0px' }).observe(firstBlock);
  }
  onScrollFrame();
  if (toTop) toTop.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
  });

  // 1c) Mobile menu (burger). Class on the header drives the CSS grid collapse.
  var navToggle = document.querySelector('.nav-toggle');
  if (navToggle && header) {
    var setMenu = function (open) {
      header.classList.toggle('menu-open', open);
      navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    navToggle.addEventListener('click', function () {
      setMenu(!header.classList.contains('menu-open'));
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && header.classList.contains('menu-open')) { setMenu(false); navToggle.focus(); }
    });
    document.addEventListener('click', function (e) {
      if (header.classList.contains('menu-open') && !header.contains(e.target)) setMenu(false);
    });
    header.querySelectorAll('.header-panel a').forEach(function (a) {
      a.addEventListener('click', function () { setMenu(false); });
    });
  }

  // 1d) "Devis en ligne" popup. Progressive enhancement: without JS the buttons
  // just follow their href to /contact; with JS they open the modal in place.
  var modal = document.getElementById('devis-modal');
  if (modal) {
    var lastFocus = null;
    var openModal = function (trigger) {
      lastFocus = trigger || document.activeElement;
      modal.hidden = false;
      document.body.classList.add('modal-open');
      // Premier VRAI champ : ni le nonce cache, ni le pot de miel anti-spam.
      var first = modal.querySelector('input:not([type="hidden"]):not(.hp-field), select, textarea');
      if (first) first.focus();
    };
    var closeModal = function () {
      modal.hidden = true;
      document.body.classList.remove('modal-open');
      if (lastFocus) lastFocus.focus();
    };
    document.querySelectorAll('[data-devis-open]').forEach(function (btn) {
      btn.addEventListener('click', function (e) { e.preventDefault(); openModal(btn); });
    });
    modal.querySelectorAll('[data-devis-close]').forEach(function (el) {
      el.addEventListener('click', closeModal);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.hidden) closeModal();
    });
  }

  // Reduced motion: reveal everything immediately, skip count-up animation.
  if (reduce || !('IntersectionObserver' in window)) {
    document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('is-visible'); });
    document.querySelectorAll('.js-count').forEach(function (el) { el.textContent = el.dataset.to; });
    return;
  }

  // 2) Scroll-reveal (stagger via CSS --i on children).
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -60px 0px' });
  document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

  // 2b) Timeline steps fill navy once they cross the viewport centre (reverses on scroll-up).
  var sio = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) { e.target.classList.toggle('is-active', e.isIntersecting); });
  }, { rootMargin: '0px 0px -50% 0px', threshold: 0 });
  document.querySelectorAll('.step').forEach(function (el) { sio.observe(el); });

  // 3) Count-up for the trust stats when they enter view.
  var cio = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (!e.isIntersecting) return;
      cio.unobserve(e.target);
      var el = e.target, to = parseInt(el.dataset.to, 10) || 0, start = null, dur = 900;
      function tick(t) {
        if (!start) start = t;
        var p = Math.min((t - start) / dur, 1);
        el.textContent = Math.round((1 - Math.pow(1 - p, 3)) * to); // easeOutCubic
        if (p < 1) requestAnimationFrame(tick);
      }
      requestAnimationFrame(tick);
    });
  }, { threshold: 0.6 });
  document.querySelectorAll('.js-count').forEach(function (el) { cio.observe(el); });
})();
