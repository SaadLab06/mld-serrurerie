/* MLD tiny motion layer. No deps. ponytail: ~50 lines, off the main thread where it counts. */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // 1) Image fade-in once loaded (kills the pop-in; shimmer skeleton shows underneath meanwhile).
  document.querySelectorAll('img.js-fade').forEach(function (img) {
    if (img.complete) img.classList.add('is-loaded');
    else img.addEventListener('load', function () { img.classList.add('is-loaded'); }, { once: true });
  });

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
