/**
 * "Bubble chamber" background.
 *
 * Draws faint particle tracks behind the page, inspired by bubble-chamber
 * photographs: charged particles curl into tightening spirals as they lose
 * energy in a magnetic field, beam particles cross in near-straight lines,
 * and collisions throw several tracks out of one point.
 *
 * Kept deliberately quiet and cheap: only a few tracks at a time, low
 * contrast (see .chamber in style.css), ~30 fps, drawn at 1x pixel density
 * (it is a faint background, so retina sharpness is not worth 4x the pixels),
 * no redraw on frames where nothing changed, paused when the tab is hidden,
 * and a single still frame for people who prefer reduced motion.
 */
(function () {
  'use strict';

  var canvas = document.querySelector('canvas.chamber');
  if (!canvas || !canvas.getContext) return;
  var ctx = canvas.getContext('2d');

  var INK = '#0f1a24';
  var ACCENT = '#3d86bd';
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var width = 0, height = 0, dpr = 1;
  var tracks = [];
  var lastFrame = 0;
  var nextSpawn = 0;
  var running = false;

  function rand(min, max) { return min + Math.random() * (max - min); }
  function maxTracks() { return width < 700 ? 3 : 6; }

  function resize() {
    dpr = 1;
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = Math.round(width * dpr);
    canvas.height = Math.round(height * dpr);
    canvas.style.width = width + 'px';
    canvas.style.height = height + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    if (reduceMotion) drawStill();
  }

  /**
   * One particle track. It "grows" a few steps per frame, holds, then fades.
   *  kind: 'spiral' (curls inward), 'beam' (long and nearly straight)
   */
  function Track(x, y, angle, kind, color) {
    this.x = x; this.y = y; this.angle = angle;
    this.kind = kind;
    this.color = color || INK;
    this.line = new Path2D();
    this.dots = new Path2D();
    this.line.moveTo(x, y);
    this.steps = 0;
    this.alpha = 1;
    this.state = 'grow';
    this.hold = rand(2500, 6000);   // ms to stay fully visible once finished
    this.stepLen = kind === 'beam' ? 3 : 1.6;

    var charge = Math.random() < 0.5 ? -1 : 1;
    if (kind === 'beam') {
      this.k = charge * rand(0.0002, 0.0012);
      this.growth = 1.0004;
      this.maxSteps = Math.ceil((width + height) / this.stepLen);
    } else {
      this.k = charge * rand(0.005, 0.03);   // curvature = 1 / radius
      this.growth = rand(1.003, 1.009);      // energy loss tightens the spiral
      this.maxSteps = Math.round(rand(400, 1400));
    }
  }

  Track.prototype.advance = function (count) {
    for (var i = 0; i < count && this.state === 'grow'; i++) {
      this.angle += this.k * this.stepLen;
      this.k *= this.growth;
      this.x += Math.cos(this.angle) * this.stepLen;
      this.y += Math.sin(this.angle) * this.stepLen;
      this.line.lineTo(this.x, this.y);
      this.steps++;

      // Bubbles: a chain of tiny dots along the path, like the photographs.
      if (this.steps % 5 === 0 && Math.random() < 0.85) {
        var r = rand(0.5, 1.4);
        this.dots.moveTo(this.x + r, this.y);
        this.dots.arc(this.x, this.y, r, 0, Math.PI * 2);
      }

      var spentSpiral = Math.abs(this.k) > 0.45;
      var offscreen = this.x < -60 || this.y < -60 || this.x > width + 60 || this.y > height + 60;
      if (this.steps >= this.maxSteps || spentSpiral || offscreen) {
        if (spentSpiral) { // dense knot where the particle stops
          this.dots.moveTo(this.x + 2.4, this.y);
          this.dots.arc(this.x, this.y, 2.4, 0, Math.PI * 2);
        }
        this.state = 'hold';
        this.heldAt = performance.now();
      }
    }
  };

  Track.prototype.draw = function () {
    ctx.globalAlpha = this.alpha * 0.45;
    ctx.strokeStyle = this.color;
    ctx.lineWidth = 0.7;
    ctx.stroke(this.line);
    ctx.globalAlpha = this.alpha;
    ctx.fillStyle = this.color;
    ctx.fill(this.dots);
  };

  /** A collision: a dark vertex with 3–5 tracks flying out of it. */
  function spawnVertex(x, y) {
    var count = Math.round(rand(3, 5));
    var base = rand(0, Math.PI * 2);
    for (var i = 0; i < count; i++) {
      var t = new Track(x, y, base + (i / count) * Math.PI * 2 + rand(-0.4, 0.4), Math.random() < 0.7 ? 'spiral' : 'beam');
      t.maxSteps = Math.min(t.maxSteps, Math.round(rand(150, 500)));
      if (i === 0) {
        t.dots.moveTo(x + 3.2, y);
        t.dots.arc(x, y, 3.2, 0, Math.PI * 2);
      }
      tracks.push(t);
    }
  }

  function spawn() {
    var roll = Math.random();
    var color = Math.random() < 0.2 ? ACCENT : INK; // some tracks in the blue key colour
    if (roll < 0.55) {
      tracks.push(new Track(rand(0, width), rand(0, height), rand(0, Math.PI * 2), 'spiral', color));
    } else if (roll < 0.85) {
      // Beam enters from the left edge, heading right.
      tracks.push(new Track(-20, rand(0, height), rand(-0.25, 0.25), 'beam', color));
    } else {
      spawnVertex(rand(width * 0.1, width * 0.9), rand(height * 0.1, height * 0.9));
    }
  }

  function frame(now) {
    if (!running) return;
    requestAnimationFrame(frame);
    if (now - lastFrame < 33) return; // ~30 fps is plenty for slow drift
    lastFrame = now;

    var changed = false;
    if (now >= nextSpawn && tracks.length < maxTracks()) {
      spawn();
      nextSpawn = now + rand(900, 2600);
      changed = true;
    }

    // Update first; only repaint if a track grew, faded or disappeared.
    tracks = tracks.filter(function (t) {
      if (t.state === 'grow') { t.advance(t.kind === 'beam' ? 6 : 5); changed = true; }
      else if (t.state === 'hold' && now - t.heldAt > t.hold) t.state = 'fade';
      else if (t.state === 'fade') { t.alpha -= 0.012; changed = true; }
      return t.alpha > 0;
    });
    if (!changed) return;

    ctx.clearRect(0, 0, width, height);
    tracks.forEach(function (t) { t.draw(); });
    ctx.globalAlpha = 1;
  }

  /** Reduced motion: one finished, static composition. */
  function drawStill() {
    tracks = [];
    var n = width < 700 ? 5 : 10;
    for (var i = 0; i < n; i++) spawn();
    ctx.clearRect(0, 0, width, height);
    tracks.forEach(function (t) { t.advance(t.maxSteps); t.draw(); });
    ctx.globalAlpha = 1;
  }

  function start() {
    if (running || reduceMotion) return;
    running = true;
    requestAnimationFrame(frame);
  }

  function stop() { running = false; }

  resize();
  var resizeTimer;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(resize, 150);
  });

  if (!reduceMotion) {
    // Seed a couple of tracks so the page is not empty on load.
    spawn(); spawn();
    tracks.forEach(function (t) { t.advance(Math.round(t.maxSteps * 0.6)); });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) stop(); else start();
    });
    start();
  }
})();
