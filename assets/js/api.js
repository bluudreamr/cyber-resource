/**
 * CRApi: the ONE place the front end reads and writes user data.
 *
 * Right now everything is stored in this browser (localStorage) so the
 * front end works before the back end exists. On Saturday, swap each
 * function body for a fetch() to the matching route in docs/ROUTES.md;
 * pages that call CRApi will not need to change.
 *
 * Every function returns a Promise so the switch to fetch() is painless.
 */
(function () {
  'use strict';

  var PREFIX = 'cyber-resource:';

  function read(key, fallback) {
    try {
      var raw = window.localStorage.getItem(PREFIX + key);
      return raw ? JSON.parse(raw) : fallback;
    } catch (err) {
      return fallback; // storage blocked (private mode) or bad JSON
    }
  }

  function write(key, value) {
    try {
      window.localStorage.setItem(PREFIX + key, JSON.stringify(value));
    } catch (err) {
      /* storage unavailable: the page still works for this visit */
    }
  }

  window.CRApi = {
    /** GET /api/bookmarks.php → [resourceId, ...] */
    getBookmarks: function () {
      return Promise.resolve(read('bookmarks', []));
    },

    /** POST /api/bookmarks.php {resource_id} or DELETE → new list */
    toggleBookmark: function (resourceId) {
      var list = read('bookmarks', []);
      var id = Number(resourceId);
      var idx = list.indexOf(id);
      if (idx === -1) list.push(id); else list.splice(idx, 1);
      write('bookmarks', list);
      return Promise.resolve(list);
    },

    /** GET /api/checklist-progress.php → { checklistId: [itemIndex, ...] } */
    getChecklistProgress: function () {
      return Promise.resolve(read('checklists', {}));
    },

    /** POST /api/checklist-progress.php {checklist_id, items} */
    saveChecklistProgress: function (checklistId, doneItems) {
      var all = read('checklists', {});
      all[checklistId] = doneItems;
      write('checklists', all);
      return Promise.resolve(all);
    },

    /** GET /api/quiz-results.php → { quizId: {best, last, total, takenAt} } */
    getQuizResults: function () {
      return Promise.resolve(read('quizzes', {}));
    },

    /** POST /api/quiz-results.php {quiz_id, answers} → server grades and stores */
    saveQuizResult: function (quizId, score, total) {
      var all = read('quizzes', {});
      var prev = all[quizId];
      all[quizId] = {
        best: prev ? Math.max(prev.best, score) : score,
        last: score,
        total: total,
        takenAt: new Date().toISOString()
      };
      write('quizzes', all);
      return Promise.resolve(all[quizId]);
    }
  };
})();
