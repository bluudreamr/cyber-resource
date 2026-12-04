/**
 * Site-wide behavior: mobile navigation, bookmark buttons, footer year.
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

  // ---- Footer year -------------------------------------------------------
  document.querySelectorAll('[data-year]').forEach(function (el) {
    el.textContent = new Date().getFullYear();
  });
})();
