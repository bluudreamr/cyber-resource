/**
 * Site-wide behavior: mobile navigation, bookmark buttons, card tilt, footer year.
 */
(function () {
  'use strict';

  // ---- Responsive navigation -------------------------------------------
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.getElementById('primary-nav');
  if (toggle && nav) {
    document.documentElement.classList.add('js');

    var setOpen = function (open) {
      toggle.setAttribute('aria-expanded', String(open));
      toggle.querySelector('.nav-toggle-label').textContent = open ? 'Close' : 'Menu';
      nav.classList.toggle('is-open', open);
      document.documentElement.classList.toggle('nav-open', open); // stop page scrolling behind the menu
      if (open) {
        var first = nav.querySelector('a');
        if (first) first.focus({ preventScroll: true });
      }
    };

    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    // Close the menu with Escape and return focus to the button.
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        setOpen(false);
        toggle.focus();
      }
    });
    // If the window grows to desktop width, the full-screen menu no longer applies.
    window.matchMedia('(min-width: 960px)').addEventListener('change', function (mq) {
      if (mq.matches) setOpen(false);
    });
  }

  // ---- Bookmark (save) buttons -----------------------------------------
  function paintBookmarks(list) {
    document.querySelectorAll('[data-bookmark]').forEach(function (btn) {
      var saved = list.indexOf(Number(btn.dataset.bookmark)) !== -1;
      btn.setAttribute('aria-pressed', String(saved));
      btn.querySelector('[aria-hidden]').textContent = saved ? '★' : '☆';
    });
    document.dispatchEvent(new CustomEvent('bookmarks:changed', { detail: list }));
  }

  if (document.querySelector('[data-bookmark]')) {
    window.CRApi.getBookmarks().then(paintBookmarks);
    document.addEventListener('click', function (event) {
      var btn = event.target.closest('[data-bookmark]');
      if (!btn) return;
      window.CRApi.toggleBookmark(btn.dataset.bookmark).then(paintBookmarks);
    });
  }

  // ---- Card tilt ---------------------------------------------------------
  // Cards in a grid lean a few degrees toward the pointer, with a soft sheen
  // under it (see .tilt in style.css). Mouse/trackpad only, and never for
  // people who ask for reduced motion.
  var canTilt = window.matchMedia &&
    window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (canTilt) {
    var MAX_DEG = 3;
    document.querySelectorAll('.card-grid > .card').forEach(function (card) {
      var box = null, px = 0, py = 0, queued = false;
      card.classList.add('tilt');
      // Measure once per hover (not on every mouse move) and apply at most
      // once per animation frame.
      card.addEventListener('pointerenter', function () {
        box = card.getBoundingClientRect();
        card.classList.add('is-tilting');
      });
      card.addEventListener('pointermove', function (event) {
        if (!box) return;
        px = (event.clientX - box.left) / box.width;   // 0..1
        py = (event.clientY - box.top) / box.height;
        if (queued) return;
        queued = true;
        requestAnimationFrame(function () {
          queued = false;
          if (!box) return;
          card.style.setProperty('--ry', ((px - 0.5) * 2 * MAX_DEG).toFixed(2) + 'deg');
          card.style.setProperty('--rx', ((0.5 - py) * 2 * MAX_DEG).toFixed(2) + 'deg');
          card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
          card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
        });
      }, { passive: true });
      card.addEventListener('pointerleave', function () {
        box = null;
        card.classList.remove('is-tilting');
        card.style.setProperty('--rx', '0deg');
        card.style.setProperty('--ry', '0deg');
      });
    });
  }

  // ---- Footer year -------------------------------------------------------
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });
})();
