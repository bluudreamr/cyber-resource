/**
 * Resource Library: live search, topic filter, and "saved only" toggle.
 * The PHP page already filters on load (works without JS); this script
 * re-filters instantly as the user types or clicks.
 */
(function () {
  'use strict';

  var form = document.querySelector('[data-resource-filter]');
  var list = document.querySelector('[data-resource-list]');
  if (!form || !list) return;

  var cards = Array.prototype.slice.call(list.querySelectorAll('.resource-card'));
  var searchInput = form.querySelector('input[name="q"]');
  var savedOnly = form.querySelector('[data-saved-only]');
  var countEl = document.querySelector('[data-result-count]');
  var emptyEl = document.querySelector('[data-empty-state]');
  var bookmarks = [];

  // JS handles filtering live, so the submit button is not needed.
  var applyBtn = form.querySelector('[data-no-js]');
  if (applyBtn) applyBtn.hidden = true;

  function currentTopic() {
    var checked = form.querySelector('input[name="topic"]:checked');
    return checked ? checked.value : 'all';
  }

  function filter() {
    var words = searchInput.value.toLowerCase().split(/\s+/).filter(Boolean);
    var topic = currentTopic();
    var shown = 0;

    cards.forEach(function (card) {
      var matchesTopic = topic === 'all' || card.dataset.topic === topic;
      var text = card.dataset.search;
      var matchesWords = words.every(function (w) { return text.indexOf(w) !== -1; });
      var matchesSaved = !savedOnly.checked || bookmarks.indexOf(Number(card.dataset.id)) !== -1;
      var visible = matchesTopic && matchesWords && matchesSaved;
      card.hidden = !visible;
      if (visible) shown++;
    });

    countEl.textContent = shown + ' of ' + cards.length + ' resources shown';
    emptyEl.hidden = shown !== 0;

    // Keep the address bar in sync so filtered views can be shared/bookmarked.
    var params = new URLSearchParams();
    if (searchInput.value.trim()) params.set('q', searchInput.value.trim());
    if (topic !== 'all') params.set('topic', topic);
    var qs = params.toString();
    history.replaceState(null, '', qs ? '?' + qs : location.pathname);
  }

  var debounce;
  searchInput.addEventListener('input', function () {
    clearTimeout(debounce);
    debounce = setTimeout(filter, 150);
  });
  form.addEventListener('change', filter);
  form.addEventListener('submit', function (event) { event.preventDefault(); filter(); });

  window.CRApi.getBookmarks().then(function (list) { bookmarks = list; });
  document.addEventListener('bookmarks:changed', function (event) {
    bookmarks = event.detail;
    if (savedOnly.checked) filter();
  });
})();
