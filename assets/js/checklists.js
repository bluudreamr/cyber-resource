/**
 * Prevention Checklists: saves ticked steps and updates progress bars.
 */
(function () {
  'use strict';

  var sections = Array.prototype.slice.call(document.querySelectorAll('[data-checklist]'));
  if (!sections.length) return;

  var overallBar = document.querySelector('[data-overall-bar]');
  var overallDone = document.querySelector('[data-overall-done]');
  var resetAll = document.querySelector('[data-reset-all]');

  function setBar(bar, done, total) {
    var pct = total ? Math.round((done / total) * 100) : 0;
    bar.setAttribute('aria-valuenow', String(pct));
    bar.setAttribute('aria-valuetext', done + ' of ' + total + ' steps, ' + pct + ' percent');
    bar.querySelector('.progress-fill').style.width = pct + '%';
  }

  function doneItems(section) {
    return Array.prototype.slice.call(section.querySelectorAll('input[type="checkbox"]'))
      .filter(function (box) { return box.checked; })
      .map(function (box) { return Number(box.dataset.item); });
  }

  function update() {
    var allDone = 0;
    var allTotal = 0;
    sections.forEach(function (section) {
      var total = section.querySelectorAll('input[type="checkbox"]').length;
      var done = doneItems(section).length;
      allDone += done;
      allTotal += total;
      section.querySelector('[data-count]').textContent = done + '/' + total;
      section.classList.toggle('is-complete', done === total);
      setBar(section.querySelector('[data-bar]'), done, total);
    });
    overallDone.textContent = allDone;
    setBar(overallBar, allDone, allTotal);
  }

  // Restore saved progress.
  window.CRApi.getChecklistProgress().then(function (saved) {
    sections.forEach(function (section) {
      var items = saved[section.dataset.checklist] || [];
      section.querySelectorAll('input[type="checkbox"]').forEach(function (box) {
        box.checked = items.indexOf(Number(box.dataset.item)) !== -1;
      });
    });
    update();
  });

  sections.forEach(function (section) {
    section.addEventListener('change', function () {
      window.CRApi.saveChecklistProgress(section.dataset.checklist, doneItems(section));
      update();
    });
  });

  resetAll.addEventListener('click', function () {
    if (!window.confirm('Clear all checklist progress on this device?')) return;
    sections.forEach(function (section) {
      section.querySelectorAll('input[type="checkbox"]').forEach(function (box) { box.checked = false; });
      window.CRApi.saveChecklistProgress(section.dataset.checklist, []);
    });
    update();
  });
})();
