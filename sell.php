<?php include 'includes/header.php'; ?>


    <main id="main" style="padding-top: 0px;">

          <div>
            <section class="shero dif_height_sell_first" id="shero" data-tone="pic" aria-labelledby="sell-t">
              <div class="pic no_height dif_height_sell" id="shero-pic">
                <img class="ldimg" src="./assets/site-assest/img/sell-hero.webp" width="2560" height="1067" alt="A woman reading in a grey armchair under round paper lamps at night">
              </div>
              <div class="copy different_stykles_fullt" id="shero-copy" data-hero-words style="gap: 40px;">
                <div class="t">
                  <h1 class="h1 ln" id="sell-t" style="--d:0s; padding-bottom: 0px;">
                    <span>Sell a gift card</span>
                  </h1>
                  <p class="b-l fx" style="--d:.2s;     width: calc(480 * var(--u));">You know the one. It has been in a drawer since your birthday, and you can sell it without leaving the chair.</p>
                </div>
                <div class="fx" style="--d:.35s">
                  <a class="btn white" href="#your-card" id="to-form" style="border-radius:0px">Tell us about it</a>
                </div>
              </div>
            </section>
            <section class="sform" id="your-card" data-tone="light" aria-labelledby="yours-t">
              <div class="head" data-in>
                <h2 class="h3 ln" id="yours-t" style="padding-bottom: 0px;">
                  <span>Your card</span>
                </h2>
                <p class="b-l muted fx" style="--d:.15s">Fill in the card you have, then the price you are asking for it.</p>
              </div>
              <form class="fields" id="sell-form" novalidate>
                <div class="two-cards" data-in>
                  <div class="field fx" style="--d:.1s">
                    <div class="tcard ox">
                      <div class="duo">
                        <div class="spot">
                          <label for="f-brand">Brand</label>
                          <div class="pickd">
                            <span id="brand-art" aria-hidden="true"></span>
                            <select id="f-brand" name="brand"></select>
                          </div>
                        </div>
                        <div class="spot">
                          <label for="f-cur">Currency</label>
                          <div class="pickd">
                            <span id="cur-art" aria-hidden="true"></span>
                            <select id="f-cur" name="currency"></select>
                          </div>
                        </div>
                      </div>
                      <div class="spot money">
                        <label for="f-balance">Current balance</label>
                        <div class="cash">
                          <span data-sign aria-hidden="true"></span>
                          <input id="f-balance" name="balance" type="text" inputmode="decimal" autocomplete="off" maxlength="8" placeholder="50.00">
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="field fx" style="--d:.25s">
                    <div class="tcard br" id="ask-card">
                      <div class="spot money">
                        <label for="f-ask">Enter asking price</label>
                        <div class="cash">
                          <span data-sign aria-hidden="true"></span>
                          <input id="f-ask" name="ask" type="text" inputmode="decimal" autocomplete="off" maxlength="8" placeholder="40.00">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="details fx" data-in style="--d:.1s; padding: 0px;background: none;"  >
                  <div class="field">
                    <label for="f-name">Full name</label>
                    <div class="input">
                      <input id="f-name" name="name" autocomplete="name" placeholder="John Smith">
                    </div>
                  </div>
                  <div class="field">
                    <label for="f-email">Email</label>
                    <div class="input">
                      <input id="f-email" name="email" type="email" autocomplete="email" placeholder="john@example.com">
                    </div>
                  </div>
                  <div class="field">
                    <label for="f-note">Anything else we should know</label>
                    <div class="input">
                      <textarea id="f-note" name="note" rows="1"></textarea>
                    </div>
                  </div>
                </div>
                <div class="send fx" data-in style="--d:.2s">
                  <label class="tick">
                    <input type="checkbox" id="f-consent">
                    <i></i>
                    <span>I have read the <a class="tap" href="terms.html">Terms and conditions</a> and the <a class="tap" href="privacy.html">Privacy policy</a>. </span>
                  </label>
                  <div class="go">
                    <div class="field">
                      <div class="captcha">
                        <label>
                          <input type="checkbox" id="f-robot">
                          <i></i>I’m not a robot </label>
                        <small>
                          <b></b>reCAPTCHA <i>Privacy · Terms</i>
                        </small>
                      </div>
                    </div>
                    <button class="btn" type="submit" style="border-radius: 0px;">Send my request</button>
                  </div>
                </div>
              </form>
            </section>
            <section class="next" data-tone="dark" aria-labelledby="next-t">
              <div class="pic no_height dif_height_sell2">
                <div class="par" data-par=".05">
                  <img class="cover ldimg" src="./assets/site-assest//img/sell-next.webp" width="1920" height="1422" alt="Hands holding a plain envelope over a round dark table" loading="lazy">
                </div>
              </div>
              <div class="copy" data-in>
                <h2 class="h3 ln" id="next-t">
                  <span>What happens next</span>
                </h2>
                <ol data-in>
                  <li style="--d:0s">
                    <div class="fx" style="--d:.2s">
                      <h3 class="hs">You get a copy</h3>
                      <p class="b-s">An email comes back with your request and a reference, so you can check the figures.</p>
                    </div>
                  </li>
                  <li style="--d:.12s">
                    <div class="fx" style="--d:.32s">
                      <h3 class="hs">We make an offer</h3>
                      <p class="b-s">A second email has our figure in it. It may be what you asked for, or a little less.</p>
                    </div>
                  </li>
                  <li style="--d:.24s">
                    <div class="fx" style="--d:.44s">
                      <h3 class="hs">You say yes or no</h3>
                      <p class="b-s">Accept or decline in that email. Decline, and the card stays yours to spend or to sell again.</p>
                    </div>
                  </li>
                </ol>
              </div>
            </section>
            <section class="qs" data-tone="light" aria-labelledby="qs-t">
              <div class="head" data-in>
                <h2 class="h3 ln" id="qs-t">
                  <span>Before you sell</span>
                </h2>
                <div class="fx" style="--d:.2s">
                  <a class="btn" href="faq.html#selling" style="border-radius: 0px;">See all questions</a>
                </div>
              </div>
              <ul data-in>
                <li style="--d:0s">
                  <h3 class="h6 fx" style="--d:.15s">Does it have to be full?</h3>
                  <p class="b-r muted fx bal" style="--d:.2s">No. Tell us how much is left on it and we work from that figure, whatever the card was worth on the day that it was first given to you as a present.</p>
                </li>
                <li style="--d:.1s">
                  <h3 class="h6 fx" style="--d:.25s">What price should I ask?</h3>
                  <p class="b-r muted fx bal" style="--d:.3s">Ask for something a bit under the balance. We sell every card for less than it is worth, so our offer has to leave room for that.</p>
                </li>
                <li style="--d:.2s">
                  <h3 class="h6 fx" style="--d:.35s">Can I sell one in dollars?</h3>
                  <p class="b-r muted fx bal" style="--d:.4s">Yes. Choose from pounds, US dollars, euros and Australian dollars. Pick the one that the card was first issued in, whatever you normally shop in.</p>
                </li>
                <li style="--d:.3s">
                  <h3 class="h6 fx" style="--d:.45s">Do you need my bank details?</h3>
                  <p class="b-r muted fx bal" style="--d:.5s">Not on this site, and not in this form. If you are ever asked for them in our name, please do not answer, and send the message on to us instead.</p>
                </li>
              </ul>
              <a class="btn btn-m" href="faq.html#selling">See all questions</a>
            </section>
          </div>
          <div class="pop done" id="sent" role="dialog" aria-modal="true" aria-labelledby="sent-t" aria-hidden="true">
            <div class="card">
              <div class="state">
                <span class="mk">
                  <svg viewBox="0 0 96 96" fill="none" aria-hidden="true">
                    <path d="M28 49L42 63L69 33" stroke="#47B147" stroke-width="4" stroke-linecap="square" />
                  </svg>
                </span>
              </div>
              <div class="words">
                <div class="t">
                  <h2 class="h5" id="sent-t">We have your request</h2>
                  <p class="b-r muted pretty" id="sent-p"></p>
                </div>
                <a class="btn" id="sent-go" href="sell-requests.html">See my sell requests</a>
              </div>
              <button class="x" type="button" data-close aria-label="Close"></button>
            </div>
          </div>





    </main>

<?php include 'includes/footer.php'; ?>





<script>
(function () {
  var C = window.CC, $ = C.$, $$ = C.$$;
  var TODAY = '15 December 2026';
  var OPEN_MS = 2200;
  var form = $('#sell-form'), brandSel = $('#f-brand'), curSel = $('#f-cur');
  var balIn = $('#f-balance'), askIn = $('#f-ask'), nameIn = $('#f-name'), mailIn = $('#f-email');
  var noteIn = $('#f-note');

  $('.done .x').innerHTML = C.icon.close;
  $('#ask-card').insertAdjacentHTML('afterbegin', C.markSvg('brass'));
  $$('.pickd select').forEach(function (s) { s.insertAdjacentHTML('beforebegin', C.icon.chev); });

  /* every brand in the catalogue, every currency we take; the demo is IKEA in pounds */
  brandSel.innerHTML = C.brands.map(function (b) { return '<option value="' + b.slug + '">' + C.esc(b.name) + '</option>'; }).join('');
  brandSel.value = 'ikea';
  curSel.innerHTML = C.CURRENCIES.map(function (c) { return '<option value="' + c.code + '">' + c.code + ' ' + c.sign + '</option>'; }).join('');
  // the form follows the site currency until the visitor picks one of their own
  var curPicked = false;
  curSel.value = C.currency();
  curSel.addEventListener('change', function () { curPicked = true; });
  document.addEventListener('cc:change', function (e) { if (e.detail === 'currency' && !curPicked) { curSel.value = C.currency(); paint(); } });
  C.wireForms(form);

  var who = C.auth();
  if (who) { nameIn.value = who.name; mailIn.value = who.email; }

  /* amounts as typed, read to two places and tidied when the field is left */
  // a comma before a group of three is for thousands; any other comma is for the pence, as some keypads only offer that
  function amount(input) {
    var s = String(input.value).replace(/[^\d.,]/g, ''), comma = s.lastIndexOf(','), point = s.lastIndexOf('.');
    if (comma > -1 && (point > comma || /^\d{1,3}(,\d{3})+$/.test(s))) s = s.replace(/,/g, '');
    else if (comma > -1) s = s.slice(0, comma).replace(/[.,]/g, '') + '.' + s.slice(comma + 1);
    var n = parseFloat(s);
    return isFinite(n) && n > 0 ? Math.round(n * 100) / 100 : 0;
  }

  /* the brand on the card: its logo at the height of the line, or its name where there is no logo */
  var LOGO_H = 40, LOGO_W = 100, WORD_W = 166, MARK_W = 60;
  function brandArt(slug) {
    var d = window.LOGOS[slug];
    if (!d) return '<b>' + C.esc(C.brand(slug).name) + '</b>';
    var box = (d.dark || d).box.split(' '), ratio = box[2] / box[3];
    var w = Math.min(LOGO_H * ratio, d.word ? WORD_W : ratio < 1.4 ? MARK_W : LOGO_W), h = w / ratio;
    return C.logoSvg(slug, 'lg', 'oxblood').replace('<svg ', '<svg style="height:' + (h / LOGO_H * 100).toFixed(1) + '%;aspect-ratio:' + ratio.toFixed(4) + '" ');
  }
  function paint() {
    var c = C.CURRENCIES.filter(function (x) { return x.code === curSel.value; })[0];
    $('#brand-art').innerHTML = brandArt(brandSel.value);
    fitName();
    $('#cur-art').textContent = c.code + ' ' + c.sign;
    $$('[data-sign]').forEach(function (s) { s.textContent = c.sign; });
    [balIn, askIn].forEach(fitCash);
  }
  // a long name takes two smaller lines, so it is never cut off
  function fitName() { var b = $('#brand-art b'); if (!b) return; b.classList.remove('long'); if (b.scrollWidth > b.clientWidth) b.classList.add('long'); }
  // a long figure steps down until it fits its card; nothing is ever cut off
  var ruler = document.createElement('canvas').getContext('2d');
  function fitCash(input) {
    var box = input.parentNode;
    box.classList.toggle('empty', !input.value);
    box.style.fontSize = '';
    var size = parseFloat(getComputedStyle(box).fontSize);
    ruler.font = '500 ' + size + 'px "Barlow Condensed"';
    var need = ruler.measureText(box.firstElementChild.textContent + (input.value || input.placeholder)).width + size * .1;
    if (need > box.clientWidth) box.style.fontSize = Math.floor(size * box.clientWidth / need) + 'px';
  }
  [brandSel, curSel].forEach(function (el) { el.addEventListener('change', paint); });
  [balIn, askIn].forEach(function (el) {
    el.addEventListener('input', function () {
      var clean = el.value.replace(/[^\d.,]/g, '');
      if (clean !== el.value) el.value = clean;
      fitCash(el);
    });
    el.addEventListener('blur', function () { var n = amount(el); if (n) el.value = n.toFixed(2); fitCash(el); });
  });
  addEventListener('resize', function () { [balIn, askIn].forEach(fitCash); fitName(); });
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(paint);
  paint();

  /* the note grows with the words; on desktop it is one line, so its example is the short one */
  function sample() { noteIn.placeholder = innerWidth <= 760 ? 'It was a moving in present. We have all the furniture we need, so it has never been used.' : 'It was a moving in present, never used.'; }
  function grow() { noteIn.style.height = 'auto'; noteIn.style.height = noteIn.value ? noteIn.scrollHeight + 'px' : ''; }
  noteIn.addEventListener('input', grow); addEventListener('resize', function () { sample(); grow(); });
  sample();

  /* errors sit under the field and leave as soon as it is fixed */
  [balIn, askIn, nameIn, mailIn].forEach(function (el) { el.addEventListener('input', function () { C.fieldError(el, ''); }); });
  // raising the balance above the asking price settles that error too
  balIn.addEventListener('input', function () { var ask = amount(askIn); if (ask && ask <= amount(balIn)) C.fieldError(askIn, ''); });
  $('#f-consent').addEventListener('change', function (e) { C.fieldError(e.target, ''); });
  $('#f-robot').addEventListener('change', function (e) { C.fieldError(e.target, ''); });

  function emailProblem(v) {
    if (!v) return 'Add your email. Our offer goes there.';
    var at = v.indexOf('@');
    if (at < 1) return 'This email is missing its @. It should look like john@example.com.';
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]{2,}$/.test(v)) return 'The end of this email is missing. It should look like john@example.com.';
    return '';
  }
  function check() {
    var bad = [], bal = amount(balIn), ask = amount(askIn), mail = mailIn.value.trim();
    function flag(el, text) { C.fieldError(el, text); if (text) bad.push(el); }
    flag(balIn, bal ? '' : 'Add how much is still on the card.');
    flag(askIn, !ask ? 'Add the price you would take.' : bal && ask > bal ? 'Ask for no more than what is still on it.' : '');
    flag(nameIn, nameIn.value.trim() ? '' : 'Tell us your full name.');
    flag(mailIn, emailProblem(mail));
    flag($('#f-consent'), $('#f-consent').checked ? '' : 'Tick this one to carry on.');
    flag($('#f-robot'), $('#f-robot').checked ? '' : 'Tick this one to carry on.');
    return bad;
  }

  /* the next reference after the highest one we hold */
  function nextNumber() {
    var top = C.sells().reduce(function (m, r) { var n = parseInt(String(r.no).replace(/\D/g, ''), 10); return n > m ? n : m; }, 0);
    return 'SR' + (top + 1);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var bad = check();
    if (bad.length) { bad[0].focus({ preventScroll: true }); bad[0].closest('.field,.tick').scrollIntoView({ block: 'center', behavior: C.still ? 'auto' : 'smooth' }); return; }
    var b = C.brand(brandSel.value), no = nextNumber(), mail = mailIn.value.trim();
    C.addSell({ no: no, slug: b.slug, brand: b.name, cur: curSel.value, balance: amount(balIn), ask: amount(askIn), date: TODAY, status: 'pending' });
    $('#sent-p').textContent = 'The reference is ' + no + ' and a copy is on its way to ' + mail + '. Our offer follows by email.';
    var go = $('#sent-go');
    if (C.auth()) { go.textContent = 'See my sell requests'; go.href = 'sell-requests.html'; }
    else { go.textContent = 'Back to the shop'; go.href = 'gift-cards.html'; }
    C.popup.open('sent');
  });

  /* the hero button glides down to the form */
  $('#to-form').addEventListener('click', function (e) {
    e.preventDefault();
    $('#your-card').scrollIntoView({ behavior: C.still ? 'auto' : 'smooth' });
  });

  /* the hero picture opens from an inset to the full width, on its own clock */
  var hero = $('#shero'), pic = $('#shero-pic'), copy = $('#shero-copy'), openAt = 0;
  function frameHero(now) {
    if (C.still || !openAt) return;
    var k = C.easy(Math.min(1, (now - openAt) / OPEN_MS));
    var w = pic.offsetWidth, rim = Math.min(C.tune.inset, w * .045);
    if (k >= 1) { pic.style.clipPath = ''; return; }
    var e = 1 - k;
    pic.style.clipPath = 'inset(' + (rim * 1.4 * e + 0).toFixed(1) + 'px ' + (rim * 3 * e).toFixed(1) + 'px round ' + (C.tune.radius * e).toFixed(1) + 'px)';
  }
  if (!C.still) pic.style.clipPath = 'inset(' + (Math.min(C.tune.inset, pic.offsetWidth * .045) * 1.4) + 'px ' + (Math.min(C.tune.inset, pic.offsetWidth * .045) * 3) + 'px round ' + C.tune.radius + 'px)';
  C.onFrame(frameHero);
  var img = $('img', pic), ready = img.decode ? img.decode().catch(function () {}) : Promise.resolve();
  Promise.race([ready, new Promise(function (ok) { setTimeout(ok, 1500); })]).then(function () {
    requestAnimationFrame(function () { requestAnimationFrame(function () {
      openAt = performance.now(); hero.classList.add('run'); copy.classList.add('in');
    }); });
  });
})();
</script>

    
    
<style>
  .mark, mark {
    background: unset;
  }
  .cash.empty {
    justify-content: unset !important;
    gap: unset !important;
    padding: unset !important;
      flex-direction: unset !important;
  }

  @media (max-width: 760px) {
    .cash.empty {
      justify-content: unset !important;
      gap: unset !important;
      padding: unset !important;
      flex-direction: unset !important;
    }
  }

  @media (max-width: 1100px) {
    .cash.empty {
      justify-content: unset !important;
      gap: unset !important;
      padding: unset !important;
        flex-direction: unset !important;
    }
  }
</style>