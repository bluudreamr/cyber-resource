/**
 * Quizzes: renders the chosen quiz, scores it, explains each answer,
 * and saves the best score through CRApi.
 */
(function () {
  'use strict';

  var dataEl = document.getElementById('quiz-data');
  var stage = document.querySelector('[data-quiz-stage]');
  if (!dataEl || !stage) return;

  var quizzes = JSON.parse(dataEl.textContent);
  var byId = {};
  quizzes.forEach(function (q) { byId[q.id] = q; });

  function el(tag, attrs, text) {
    var node = document.createElement(tag);
    Object.keys(attrs || {}).forEach(function (k) { node.setAttribute(k, attrs[k]); });
    if (text !== undefined) node.textContent = text; // textContent = no HTML injection
    return node;
  }

  function showBestScores() {
    window.CRApi.getQuizResults().then(function (results) {
      document.querySelectorAll('[data-best-score]').forEach(function (span) {
        var r = results[span.dataset.bestScore];
        span.textContent = r ? 'Best: ' + r.best + '/' + r.total : 'Not taken yet';
      });
    });
  }

  function renderQuiz(quiz) {
    stage.innerHTML = '';
    stage.hidden = false;

    var form = el('form', { class: 'card quiz-form', novalidate: '' });
    form.appendChild(el('h2', { tabindex: '-1', class: 'quiz-title' }, quiz.title));
    var status = el('p', { class: 'quiz-status' }, 'Answered 0 of ' + quiz.questions.length);
    form.appendChild(status);

    quiz.questions.forEach(function (question, qi) {
      var fs = el('fieldset', { class: 'question', 'data-q': qi });
      fs.appendChild(el('legend', {}, (qi + 1) + '. ' + question.q));
      question.choices.forEach(function (choice, ci) {
        var id = quiz.id + '-q' + qi + '-c' + ci;
        var row = el('div', { class: 'choice' });
        var input = el('input', { type: 'radio', name: 'q' + qi, id: id, value: String(ci), required: '' });
        row.appendChild(input);
        row.appendChild(el('label', { for: id }, choice));
        fs.appendChild(row);
      });
      fs.appendChild(el('p', { class: 'feedback', hidden: '' }));
      form.appendChild(fs);
    });

    var actions = el('div', { class: 'button-row' });
    actions.appendChild(el('button', { type: 'submit', class: 'btn btn-primary' }, 'Check my answers'));
    var back = el('button', { type: 'button', class: 'btn btn-ghost' }, 'Choose another quiz');
    actions.appendChild(back);
    form.appendChild(actions);

    var result = el('div', { class: 'quiz-result bracketed bracketed-key', role: 'status', hidden: '' });
    form.appendChild(result);

    form.addEventListener('change', function () {
      var answered = form.querySelectorAll('input[type="radio"]:checked').length;
      status.textContent = 'Answered ' + answered + ' of ' + quiz.questions.length;
    });

    back.addEventListener('click', function () {
      stage.hidden = true;
      stage.innerHTML = '';
      var startBtn = document.querySelector('[data-start-quiz="' + quiz.id + '"]');
      if (startBtn) startBtn.focus();
    });

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var unanswered = quiz.questions.filter(function (_, qi) {
        return !form.querySelector('input[name="q' + qi + '"]:checked');
      });
      if (unanswered.length) {
        status.textContent = 'Please answer all questions (' + unanswered.length + ' left).';
        status.classList.add('is-error');
        var emptySet = Array.prototype.find.call(form.querySelectorAll('fieldset.question'), function (fs) {
          return !fs.querySelector('input:checked');
        });
        if (emptySet) emptySet.querySelector('input').focus();
        return;
      }
      status.classList.remove('is-error');
      grade(quiz, form, result);
    });

    stage.appendChild(form);
    form.querySelector('.quiz-title').focus();
    stage.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  function grade(quiz, form, result) {
    var score = 0;
    quiz.questions.forEach(function (question, qi) {
      var fs = form.querySelector('[data-q="' + qi + '"]');
      var picked = Number(form.querySelector('input[name="q' + qi + '"]:checked').value);
      var correct = picked === question.answer;
      if (correct) score++;

      fs.classList.remove('is-correct', 'is-wrong');
      fs.classList.add(correct ? 'is-correct' : 'is-wrong');
      fs.querySelectorAll('.choice').forEach(function (row, ci) {
        row.classList.toggle('is-answer', ci === question.answer);
      });
      var fb = fs.querySelector('.feedback');
      fb.hidden = false;
      fb.textContent = (correct ? '✓ Correct. ' : '✗ Not quite. The answer is “' + question.choices[question.answer] + '”. ') + question.explain;
    });

    var total = quiz.questions.length;
    var pct = Math.round((score / total) * 100);
    var message = pct === 100 ? 'Perfect score! 🎉' : pct >= 60 ? 'Nice work. Review the explanations above.' : 'Keep learning. The Resource Library can help.';
    result.hidden = false;
    result.innerHTML = '';
    result.appendChild(el('p', { class: 'score' }, 'You scored ' + score + ' / ' + total + ' (' + pct + '%)'));
    result.appendChild(el('p', {}, message));

    var links = el('p', {});
    var topicLink = el('a', { href: 'resources.php?topic=' + encodeURIComponent(quiz.topic) }, 'Read about this topic');
    var retry = el('button', { type: 'button', class: 'btn btn-small' }, 'Retake quiz');
    retry.addEventListener('click', function () { renderQuiz(quiz); });
    links.appendChild(topicLink);
    links.appendChild(document.createTextNode(' '));
    links.appendChild(retry);
    result.appendChild(links);

    window.CRApi.saveQuizResult(quiz.id, score, total).then(showBestScores);
    result.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }

  document.addEventListener('click', function (event) {
    var btn = event.target.closest('[data-start-quiz]');
    if (btn && byId[btn.dataset.startQuiz]) renderQuiz(byId[btn.dataset.startQuiz]);
  });

  showBestScores();
})();
