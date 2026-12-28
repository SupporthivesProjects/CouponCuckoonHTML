<?php include 'includes/header.php'; ?>
<div>
  <section class="f-hero" data-tone="pic" data-in aria-labelledby="faq-t">
    <div class="pic">
      <img class="cover ldimg" src="./assets/site-assest/img/faq-hero.webp" width="2560" height="960" alt="A wooden drawer of index cards pulled out of a filing cabinet">
    </div>
    <div class="copy" data-hero-words>
      <h1 class="h1 ln" id="faq-t" style="--d:.3s">
        <span>FAQ</span>
      </h1>
      <p class="b-l fx" style="--d:.55s">Pick a topic and the answers open below.</p>
    </div>
    <div class="topics" id="topics">
      <div class="row" role="tablist" aria-label="Topics">
        <button class="tab" type="button" role="tab" id="tab-buying" aria-controls="panel-buying" aria-selected="true" data-topic="buying">Buying</button>
        <button class="tab" type="button" role="tab" id="tab-sending" aria-controls="panel-sending" aria-selected="false" tabindex="-1" data-topic="sending">Sending</button>
        <button class="tab" type="button" role="tab" id="tab-paying" aria-controls="panel-paying" aria-selected="false" tabindex="-1" data-topic="paying">Paying</button>
        <button class="tab" type="button" role="tab" id="tab-selling" aria-controls="panel-selling" aria-selected="false" tabindex="-1" data-topic="selling">Selling</button>
      </div>
      <div class="drawer" id="drawer" aria-hidden="true">
        <div class="row">
          <span class="tab">Buying</span>
          <span class="tab">Sending</span>
          <span class="tab">Paying</span>
          <span class="tab">Selling</span>
        </div>
      </div>
    </div>
  </section>
  <section class="answers" data-tone="light" aria-label="Answers">
    <div class="panel" role="tabpanel" id="panel-buying" aria-labelledby="tab-buying" data-in>
      <div class="qa">
        <h3 class="h5 fx">Why do they cost less?</h3>
        <p class="fx" style="--d:.08s">The first owner was never going to spend it. We bought it for less than it holds, so we can sell it to you for less as well.</p>
      </div>
      <div class="qa" style="--d:.1s">
        <h3 class="h5 fx" style="--d:.12s">Do they spend in full?</h3>
        <p class="fx" style="--d:.2s">Yes. A £100 card has £100 on it when it reaches you. The saving comes off what you pay us, never off what you spend.</p>
      </div>
      <div class="qa" style="--d:.2s">
        <h3 class="h5 fx" style="--d:.24s">Where can I use one?</h3>
        <p class="fx" style="--d:.32s">Anywhere the shop takes its own gift cards. Each shop writes its own rules, so check them if you have something particular in mind.</p>
      </div>
      <div class="qa" style="--d:.3s">
        <h3 class="h5 fx" style="--d:.36s">Do I need an account?</h3>
        <p class="fx" style="--d:.44s">Yes, before you pay. It is also where you find your invoices, your order numbers and any card you are selling to us.</p>
      </div>
    </div>
    <div class="panel" role="tabpanel" id="panel-sending" aria-labelledby="tab-sending" hidden>
      <div class="qa">
        <h3 class="h5 fx">How does it arrive?</h3>
        <p class="fx" style="--d:.08s">By email, as a code. A gift goes to the person you name, with your message. One for yourself comes to your own email.</p>
      </div>
      <div class="qa" style="--d:.1s">
        <h3 class="h5 fx" style="--d:.12s">Can I send two?</h3>
        <p class="fx" style="--d:.2s">Yes. Every card in the bag has its own name, email and message, so one can go to a friend and one can stay with you.</p>
      </div>
      <div class="qa" style="--d:.2s">
        <h3 class="h5 fx" style="--d:.24s">What if the email was typed wrong?</h3>
        <p class="fx" style="--d:.32s">Change it in your bag if you have not paid yet. If you have, write to us with the order number and we will look at it with you.</p>
      </div>
      <div class="qa" style="--d:.3s">
        <h3 class="h5 fx" style="--d:.36s">What if it gets lost?</h3>
        <p class="fx" style="--d:.44s">Ask them to look in their junk folder first, as codes do end up there. If it is not in there either, send us the order number.</p>
      </div>
    </div>
    <div class="panel" role="tabpanel" id="panel-paying" aria-labelledby="tab-paying" hidden>
      <div class="qa">
        <h3 class="h5 fx">How can I pay?</h3>
        <p class="fx" style="--d:.08s">With a Visa or a Mastercard. Our payment provider takes it from there on its own page, so we never see your card number.</p>
      </div>
      <div class="qa" style="--d:.1s">
        <h3 class="h5 fx" style="--d:.12s">Can I change the currency?</h3>
        <p class="fx" style="--d:.2s">Pounds, US dollars, euros or Australian dollars, from any page. The card stays in the currency it was issued in.</p>
      </div>
      <div class="qa" style="--d:.2s">
        <h3 class="h5 fx" style="--d:.24s">Where do I add a discount code?</h3>
        <p class="fx" style="--d:.32s">At checkout, with your order. It comes off the total after our own prices, and you see the new figure before you pay.</p>
      </div>
      <div class="qa" style="--d:.3s">
        <h3 class="h5 fx" style="--d:.36s">Where is my invoice?</h3>
        <p class="fx" style="--d:.44s">Under Orders in your account. A grey button means we are still preparing it. Once it turns black, you can download it.</p>
      </div>
    </div>
    <div class="panel" role="tabpanel" id="panel-selling" aria-labelledby="tab-selling" hidden>
      <div class="qa">
        <h3 class="h5 fx">Which cards do you buy?</h3>
        <p class="fx" style="--d:.08s">Cards with money still on them, from the shops listed on our form. If yours is not on the list, write to us and ask about it.</p>
      </div>
      <div class="qa" style="--d:.1s">
        <h3 class="h5 fx" style="--d:.12s">How is an offer priced?</h3>
        <p class="fx" style="--d:.2s">We look at the brand, what is left on the card and what others like it sell for here. Then we email you the figure.</p>
      </div>
      <div class="qa" style="--d:.2s">
        <h3 class="h5 fx" style="--d:.24s">Do I have to accept?</h3>
        <p class="fx" style="--d:.32s">No. Say no when we write to you and that is the end of it. The card is still yours, and you can spend it or offer it again.</p>
      </div>
      <div class="qa" style="--d:.3s">
        <h3 class="h5 fx" style="--d:.36s">Where is my request?</h3>
        <p class="fx" style="--d:.44s">Under Sell requests in your account. It says pending until you have answered us, and then accepted or declined.</p>
      </div>
    </div>
  </section>
  <section class="stuck" data-tone="dark" aria-labelledby="stuck-t">
    <div class="t" data-in>
      <h2 class="h3 ln" id="stuck-t">
        <span>Not in here?</span>
      </h2>
      <p class="b-l fx" style="--d:.2s">Write to us and a person will reply.</p>
    </div>
    <div data-in>
      <div class="fx" style="--d:.3s">
        <a class="btn white" href="contact.html">Ask us something</a>
      </div>
    </div>
  </section>
</div>
<script>
(function () {
  var C = window.CC, $ = C.$, $$ = C.$$;
  var TOPICS = ['buying', 'sending', 'paying', 'selling'];
  var SWAP_MS = 360;
  var topics = $('#topics'), drawer = $('#drawer'), tabs = $$('[role=tab]', topics);
  var at = 0, swapTimer = 0;

  function panel(i) { return $('#panel-' + TOPICS[i]); }
  function fromHash() { var i = TOPICS.indexOf(location.hash.slice(1).toLowerCase()); return i < 0 ? null : i; }

  // the drawer and the labels inside it move together, so the picked name stays dark on white
  function slideTo(i, now) {
    topics.classList.toggle('now', !!now);
    drawer.style.setProperty('--i', i);
    if (now) { void drawer.offsetWidth; topics.classList.remove('now'); }
    tabs.forEach(function (t, n) { t.setAttribute('aria-selected', String(n === i)); t.tabIndex = n === i ? 0 : -1; });
  }

  // the answers swap with no reload: the old set fades away, the new one rises in order
  function showPanel(i, now) {
    var old = panel(at), next = panel(i);
    clearTimeout(swapTimer);
    TOPICS.forEach(function (t, n) { if (n !== at && n !== i) { panel(n).hidden = true; panel(n).classList.remove('go', 'in'); } });
    if (now || C.still || old === next) {
      if (old !== next) { old.hidden = true; old.classList.remove('go', 'in'); }
      next.hidden = false; next.classList.remove('go'); next.classList.add('in');
      return;
    }
    old.classList.add('go');
    swapTimer = setTimeout(function () {
      old.hidden = true; old.classList.remove('go', 'in');
      next.classList.remove('in'); next.hidden = false;
      void next.offsetWidth; next.classList.add('in');
    }, SWAP_MS);
  }

  function pick(i, opts) {
    opts = opts || {};
    if (i === at && !opts.force) return;
    slideTo(i, opts.now);
    showPanel(i, opts.now);
    at = i;
    if (!opts.keepHash) history.replaceState(null, '', '#' + TOPICS[i]);
  }

  tabs.forEach(function (t, i) { t.addEventListener('click', function () { pick(i); }); });
  // arrows move between the drawer fronts, as tabs do
  topics.addEventListener('keydown', function (e) {
    var k = { ArrowRight: 1, ArrowLeft: -1 }[e.key], n = null;
    if (k) n = (at + k + TOPICS.length) % TOPICS.length;
    if (e.key === 'Home') n = 0;
    if (e.key === 'End') n = TOPICS.length - 1;
    if (n === null) return;
    e.preventDefault(); pick(n); tabs[n].focus();
  });
  addEventListener('hashchange', function () { var i = fromHash(); if (i !== null) pick(i, { keepHash: true }); });

  // faq.html#selling opens that drawer straight away
  var first = fromHash();
  if (first !== null && first !== 0) pick(first, { now: true, keepHash: true });
})();
</script>
<?php include 'includes/footer.php'; ?>
