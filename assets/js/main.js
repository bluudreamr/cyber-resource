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
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      nav.classList.toggle('is-open', !open);
    });
    // Close the menu with Escape and return focus to the button.
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && nav.classList.contains('is-open')) {
        toggle.setAttribute('aria-expanded', 'false');
        nav.classList.remove('is-open');
        toggle.focus();
      }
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
