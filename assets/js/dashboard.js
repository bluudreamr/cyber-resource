/**
 * Dashboard: shows saved resources, quiz results, and checklist progress.
 */
(function () {
  'use strict';

  var dataEl = document.getElementById('dashboard-data');
  if (!dataEl) return;
  var data = JSON.parse(dataEl.textContent);

  var savedList = document.querySelector('[data-saved-list]');
  var savedEmpty = document.querySelector('[data-saved-empty]');
  var quizList = document.querySelector('[data-quiz-results]');
  var quizEmpty = document.querySelector('[data-quiz-empty]');
  var progressList = document.querySelector('[data-checklist-progress]');

  function li(text, href) {
    var item = document.createElement('li');
    if (href) {
      var a = document.createElement('a');
      a.href = href;
      a.textContent = text;
      item.appendChild(a);
    } else {
      item.textContent = text;
    }
    return item;
  }

  function stat(name, value) {
    document.querySelector('[data-stat="' + name + '"]').textContent = value;
  }

  function renderSaved(ids) {
    savedList.innerHTML = '';
    var saved = data.resources.filter(function (r) { return ids.indexOf(r.id) !== -1; });
    saved.forEach(function (r) {
      var item = li(r.title, r.url);
      item.firstChild.target = '_blank';
      item.firstChild.rel = 'noopener';
      var remove = document.createElement('button');
      remove.type = 'button';
      remove.className = 'link-btn';
      remove.textContent = 'Remove';
      remove.setAttribute('aria-label', 'Remove ' + r.title);
      remove.addEventListener('click', function () {
        window.CRApi.toggleBookmark(r.id).then(renderSaved);
      });
      item.appendChild(remove);
      savedList.appendChild(item);
    });
    savedEmpty.hidden = saved.length > 0;
    stat('saved', saved.length);
  }

  window.CRApi.getBookmarks().then(renderSaved);

  window.CRApi.getQuizResults().then(function (results) {
    var taken = data.quizzes.filter(function (q) { return results[q.id]; });
    taken.forEach(function (q) {
      var r = results[q.id];
      var date = new Date(r.takenAt).toLocaleDateString();
      quizList.appendChild(li(q.title + ': best ' + r.best + '/' + r.total + ', last ' + r.last + '/' + r.total + ' (' + date + ')'));
    });
    quizEmpty.hidden = taken.length > 0;
    stat('quizzes', taken.length);
  });

  window.CRApi.getChecklistProgress().then(function (progress) {
    var totalDone = 0;
    data.checklists.forEach(function (c) {
      var done = (progress[c.id] || []).length;
      totalDone += done;
      var pct = Math.round((done / c.total) * 100);
      var item = document.createElement('li');
      var label = document.createElement('a');
      label.href = 'checklists.php#checklist-' + c.id;
      label.textContent = c.title + ' (' + done + '/' + c.total + ')';
      var bar = document.createElement('div');
      bar.className = 'progress';
      bar.setAttribute('role', 'progressbar');
      bar.setAttribute('aria-label', c.title);
      bar.setAttribute('aria-valuemin', '0');
      bar.setAttribute('aria-valuemax', '100');
      bar.setAttribute('aria-valuenow', String(pct));
      var fill = document.createElement('span');
      fill.className = 'progress-fill';
      fill.style.width = pct + '%';
      bar.appendChild(fill);
      item.appendChild(label);
      item.appendChild(bar);
      progressList.appendChild(item);
    });
    stat('steps', totalDone);
  });
})();
