(function () {
  var C = window.CC, $ = C.$, $$ = C.$$, clamp = C.clamp, span = C.span, still = C.still;
  var mobile = function () { return innerWidth <= 760; };

  /* the arrows and icons */
  $$('.arrow[data-dir]').forEach(function (b) { b.innerHTML = b.dataset.dir === '1' ? C.icon.right : C.icon.left; });
  $$('.errands .ico').forEach(function (s) { s.outerHTML = C.icon.right; });

  /* the hero: a gift card shape fades up and grows in one move until the film fills the screen */
  var plate = $('#plate'), film = $('video', plate), copy = $('#hero-copy'), hero = $('.hero');
  var opening = !still, openAt = 0;
  var stillImg = $('img', plate), stillReady = stillImg.decode ? stillImg.decode().catch(function () {}) : Promise.resolve();
  // phones load no film until play is called, so play comes first and the film shows once it moves
  var rolling = false, asking = false;
  function playFilm() {
    if (asking || !film.paused) return;
    asking = true; film.muted = true;
    Promise.resolve(film.play()).then(function () { asking = false; }, function () {
      // refused, as in low power mode: the still stays and the first touch starts the film
      rolling = false;
      ['touchend', 'click', 'keydown'].forEach(function (type) { addEventListener(type, startFilm, { passive: true }); });
      asking = false;
    });
  }
  function startFilm() {
    ['touchend', 'click', 'keydown'].forEach(function (type) { removeEventListener(type, startFilm); });
    rolling = true; playFilm();
  }
  function rollFilm() {
    if (still) return;
    film.addEventListener('playing', function () { film.classList.add('on'); });
    startFilm();
  }
  function frameHero() {
    var y = scrollY, T = C.tune;
    if (!still) {
      var w = plate.offsetWidth, h = plate.offsetHeight;
      var e = mobile() ? 0 : 1 - Math.pow(1 - Math.min(1, y / T.range), 3);
      var age = !opening ? 1 : openAt ? clamp((performance.now() - openAt) / T.open, 0, 1) : 0, k = C.easy(age);
      var cw = Math.min(420, w * .6), cx = (w - cw) / 2, cy = (h - cw * .62) / 2, rim = T.inset * e * k;
      plate.style.clipPath = 'inset(' + (cy * (1 - k) + rim).toFixed(1) + 'px ' + (cx * (1 - k) + rim).toFixed(1) + 'px round ' + (T.radius * (1 - k + e * k)).toFixed(1) + 'px)';
      plate.style.opacity = C.easy(age / .3);
      if (age === 1) opening = false;
      hero.dataset.tone = e > .2 ? 'light' : 'pic';
      if (!mobile()) {
        plate.style.transform = 'translate3d(0,' + (-y * T.lift).toFixed(1) + 'px,0) scale(' + (1 - (1 - T.scale) * e) + ')';
        copy.style.transform = 'translateY(' + (y * -.18).toFixed(1) + 'px)';
        copy.style.opacity = 1 - span(y, innerHeight * .06, innerHeight * .36);
      } else { plate.style.transform = ''; copy.style.transform = ''; copy.style.opacity = ''; }
    }
    var far = mobile() ? y > 900 : y > innerHeight * 1.3;
    plate.style.visibility = far ? 'hidden' : '';
    if (far) { if (!film.paused) film.pause(); } else if (film.paused && rolling) playFilm();
  }

  /* worked example: the figures count. It is only an example, so all three stay in the card's own dollars whatever the nav says */
  var EXAMPLE = C.card('CC179-USD200'), EX = C.figures(EXAMPLE, EXAMPLE.cur);
  function exampleFigures(animate) {
    if (animate) { C.count($('#ex-pay'), EX.value, EX.pay, 1700, EXAMPLE.cur); C.count($('#ex-save'), 0, EX.save, 1700, EXAMPLE.cur); }
    else { $('#ex-pay').textContent = C.money(EX.pay, EXAMPLE.cur); $('#ex-save').textContent = C.money(EX.save, EXAMPLE.cur); }
  }
  $('.below .copy').addEventListener('cc:in', function () { setTimeout(function () { exampleFigures(true); }, still ? 0 : 650); });

  /* featured: a pinned carousel driven by the scroll or the arrows */
  var FEATURED = ['CC002-USD200', 'CC101-EUR200', 'CC092-GBP60'];
  var ring = $('#ring'), stage = $('#stage'), pin = $('#pin'), studio = $('#studio'), lamp = $('#lamp');
  var feat = [], gcs = [], N = FEATURED.length;
  var w3 = { y: 0, stir: 0, f: 0, v: 0, extra: 0, at: -1, mx: 0, my: 0, tx: 0, ty: 0, over: false, cx: 0, cy: 0, gx: 24, gy: 0, go: .5 };
  function buildRing() {
    feat = FEATURED.map(C.card);
    ring.innerHTML = feat.map(function (c) { return C.cardHtml(c, { glare: true, dim: true }); }).join('');
    gcs = $$('.gc', ring);
    gcs.forEach(function (g, i) {
      g.addEventListener('click', function () {
        if (mobile()) return;
        var d = ((i - Math.round(w3.f)) % N + N) % N; if (d > N / 2) d -= N; w3.extra += d;
      });
    });
    w3.at = -1; tell(current());
  }
  function current() { return ((Math.round(w3.f) % N) + N) % N; }
  function tell(i) {
    if (i === w3.at) return;
    var first = w3.at < 0; w3.at = i;
    var c = feat[i], f = C.figures(c);
    var now = { name: C.cardName(c), value: C.cardValue(c), pay: C.money(f.pay), save: C.money(f.save) };
    $$('[data-g]').forEach(function (box, n) { if (first) box.innerHTML = ''; C.rollTo(box, now[box.dataset.g], n * 45); });
  }
  $$('.arrow[data-dir]').forEach(function (b) {
    b.addEventListener('click', function () {
      if (mobile()) { var i = clamp(current() + +b.dataset.dir, 0, N - 1); w3.f = i; ring.scrollTo({ left: gcs[i].offsetLeft - 24, behavior: still ? 'auto' : 'smooth' }); tell(i); return; }
      w3.extra += +b.dataset.dir;
    });
  });
  ring.addEventListener('scroll', function () {
    if (!mobile()) return;
    var i = clamp(Math.round(ring.scrollLeft / (gcs[0].offsetWidth + 16)), 0, N - 1); w3.f = i; tell(i);
  }, { passive: true });
  pin.addEventListener('pointermove', function (e) { if (e.pointerType !== 'mouse') return; w3.tx = e.clientX / innerWidth - .5; w3.ty = e.clientY / innerHeight - .5; w3.over = true; w3.cx = e.clientX; w3.cy = e.clientY; });
  pin.addEventListener('pointerleave', function () { w3.tx = w3.ty = 0; w3.over = false; });
  $('#feat-add').addEventListener('click', function () {
    var i = w3.at < 0 ? 0 : w3.at;
    C.addLine({ code: feat[i].code, mode: 'me' }, gcs[i]);
  });
  function frameRing(snap) {
    if (mobile() || !gcs.length) return;
    var top = stage.getBoundingClientRect().top, room = stage.offsetHeight - innerHeight;
    if ((top > innerHeight * 1.2 || top + stage.offsetHeight < -40) && !snap) return;
    var t = room > 0 ? clamp(-top / room, 0, 1) : 0, goal = span(t, .12, .9) * 2 + w3.extra, y = scrollY;
    if (Math.abs(y - w3.y) > 1) { w3.y = y; w3.stir = performance.now(); }
    var steps = Math.round(goal), resting = performance.now() - w3.stir > 130;
    var hold = resting ? steps : steps + Math.sign(goal - steps) * Math.pow(Math.abs(goal - steps) * 2, 2.2) / 2;
    if (snap || still) { w3.f = hold; w3.v = 0; } else C.glide(w3, hold, resting ? 5 : 9);
    w3.mx += (w3.tx - w3.mx) * C.per(.07); w3.my += (w3.ty - w3.my) * C.per(.07);
    var face = gcs[w3.at < 0 ? 0 : w3.at].getBoundingClientRect(), tgx = 24, tgy = 0, tgo = .5;
    if (w3.over) { tgx = (w3.cx - face.left) / face.width * 100; tgy = (w3.cy - face.top) / face.height * 100; tgo = tgx > 0 && tgx < 100 && tgy > 0 && tgy < 100 ? 1 : .7; }
    var near = C.per(.2); w3.gx += (tgx - w3.gx) * near; w3.gy += (tgy - w3.gy) * near; w3.go += (tgo - w3.go) * C.per(.06);
    var spread = still ? 1 : C.ease(span(1 - top / innerHeight, .25, 1)), w = gcs[0].offsetWidth, T = C.tune;
    gcs.forEach(function (g, i) {
      var d = ((i - w3.f) % N + N) % N; if (d > N / 2) d -= N;
      var a = Math.min(Math.abs(d), 1), far = Math.max(0, Math.abs(d) - 1), s = Math.sign(d), mid = 1 - a;
      var rx = w3.my * -T.tilt * mid * 2, ry = w3.mx * T.tilt * mid * 2 - s * a * 24;
      g.style.transform = 'translate3d(' + (s * (w * .88 * a + w * .5 * far) * spread) + 'px,' + (w * .088 * a + (1 - spread) * w * .22) + 'px,' + (-far * 300) + 'px) rotateX(' + (rx + (1 - spread) * 38) + 'deg) rotateY(' + ry + 'deg) scale(' + (1 - .36 * a) + ')';
      g.style.zIndex = 10 - Math.round(Math.abs(d) * 2);
      g.style.opacity = 1 - clamp(far * 2.2, 0, 1); g.style.visibility = far > .62 ? 'hidden' : '';
      g.lastElementChild.style.opacity = .6 * a;
      g.classList.toggle('side', Math.abs(d) > .5);
      g.style.setProperty('--go', mid * w3.go); g.style.setProperty('--gx', w3.gx.toFixed(1) + '%'); g.style.setProperty('--gy', w3.gy.toFixed(1) + '%');
    });
    tell(current());
    studio.style.transform = 'translate3d(' + w3.mx * -26 + 'px,' + w3.my * -16 + 'px,0)';
    lamp.style.transform = 'translate3d(' + (w3.mx + .5) * innerWidth + 'px,' + (w3.my + .5) * innerHeight + 'px,0)';
  }

  /* more from the shop */
  var MORE = [
    ['CC042-USD70', 'shop-charlotte-tilbury', 'A red lipstick in a gold case', 823],
    ['CC143-GBP100', 'shop-m-and-s', 'A soft cheese with grapes, figs and red wine', 746],
    ['CC179-EUR150', 'shop-ralph-lauren', 'A white shirt and an oxblood tie on a hanger', 823],
    ['CC108-GBP60', 'shop-john-lewis', 'Folded wool blankets on a chair under a lamp', 746]
  ];
  function buildMore() {
    $('#more-row').innerHTML = MORE.map(function (m, i) {
      return '<a class="pcard" href="gift-card.html?brand=' + C.card(m[0]).slug + '&amp;card=' + m[0] + '" style="--d:' + (i * .1) + 's" data-code="' + m[0] + '"><div class="pic"><img class="ldimg" src="./assets/site-assest/img/' + m[1] + '.webp" width="720" height="' + m[3] + '" alt="' + m[2] + '" loading="lazy"></div>' +
        '<dl><div><dt><span data-f="name"></span></dt><dd data-f="face"></dd></div><div><dd class="p" data-f="pay" data-pre="You pay "></dd></div></dl></a>';
    }).join('');
    C.paintMoney($('#more-row')); C.watch($('#more-row').parentNode);
  }

  /* shop by category: the picture changes as the pointer moves down the list */
  var CATS = [['Fashion', 'cat-fashion', 'A lit shop window with dressed mannequins'], ['Health and beauty', 'cat-health-and-beauty', 'A red perfume bottle on dark fabric'], ['Restaurants and bars', 'cat-restaurants-and-bars', 'Friends eating by candlelight'], ['Home and garden', 'cat-home-and-garden', 'An armchair under a reading lamp at night'], ['Sport and outdoors', 'cat-sport-and-outdoors', 'A runner tying a shoe on a red track'], ['Kids and toys', 'cat-kids-and-toys', 'Wooden toy trucks on a table'], ['Gifts', 'cat-gifts', 'Hands tying a ribbon on a green gift box']];
  var list = $('#cat-list'), cpic = $('#cat-pic'), at = -1, top = 1;
  list.innerHTML = CATS.map(function (c, i) {
    return '<li class="fx" style="--d:' + (.1 + i * .06) + 's"><a href="gift-cards.html?cat=' + encodeURIComponent(c[0]) + '">' + c[0] + '<i>' + C.icon.right + '</i></a></li>';
  }).join('');
  cpic.innerHTML = CATS.map(function (c, i) { return '<img src="./assets/site-assest/img/' + c[1] + '.webp" width="960" height="1184" alt="' + c[2] + '"' + (i ? ' loading="lazy"' : '') + '>'; }).join('');
  var rows = $$('a', list), pics = $$('img', cpic);
  function pickCat(i) {
    if (i === at) return;
    var down = i > at, first = at < 0, img = pics[i], old = pics[at]; at = i;
    rows.forEach(function (a, n) { a.classList.toggle('on', n === i); });
    pics.forEach(function (p, n) { p.setAttribute('aria-hidden', String(n !== i)); });
    img.style.zIndex = ++top;
    if (first || still) return;
    var o = { duration: 1000, easing: 'cubic-bezier(.19,1,.22,1)' };
    img.animate([{ clipPath: down ? 'inset(100% 0 0 0)' : 'inset(0 0 100% 0)', transform: 'scale(1.18)' }, { clipPath: 'inset(0)', transform: 'none' }], o);
    old.animate([{ transform: 'none' }, { transform: 'translateY(' + (down ? -8 : 8) + '%)' }], o);
  }
  rows.forEach(function (a, i) {
    a.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') pickCat(i); });
    a.addEventListener('focus', function () { pickCat(i); });
  });
  pickCat(0);

  /* sell: the counter opens from an inset to the full width */
  var sell = $('#sell'), spic = $('#spic');
  function frameSell() {
    if (still || mobile()) { spic.style.clipPath = ''; return; }
    var r = sell.getBoundingClientRect(); if (r.top > innerHeight || r.bottom < 0) return;
    var e = 1 - C.ease(span(1 - r.top / innerHeight, .25, .95));
    spic.style.clipPath = e ? 'inset(' + (C.tune.inset * 1.4 * e).toFixed(1) + 'px ' + (C.tune.inset * 3 * e).toFixed(1) + 'px round ' + (C.tune.radius * e).toFixed(1) + 'px)' : '';
  }

  /* everything that follows the scroll */
  C.onFrame(function () { frameHero(); frameRing(); frameSell(); });
  function repaint() { buildRing(); buildMore(); C.paintMoney(); }
  document.addEventListener('cc:change', function (e) { if (e.detail === 'currency') repaint(); });
  buildRing(); buildMore();
  $('#ex-pay').textContent = C.money(EX.value, EXAMPLE.cur);
  $('#ex-save').textContent = C.money(0, EXAMPLE.cur);
  if (still) exampleFigures(false);

  /* the opening waits for the picture, then the copy follows */
  Promise.race([stillReady, new Promise(function (ok) { setTimeout(ok, 1500); })]).then(function () {
    if (!still) { openAt = performance.now(); rollFilm(); }
    requestAnimationFrame(function () { requestAnimationFrame(function () { document.body.classList.add('run'); copy.classList.add('in'); }); });
  });
  frameHero();
})();
