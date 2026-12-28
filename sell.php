<?php include 'includes/header.php'; ?>
<main>
  <section class="shero" id="shero" data-tone="pic" aria-labelledby="sell-t">
    <div class="pic" id="shero-pic">
      <img class="ldimg" src="./assets/site-assest/img/sell-hero.webp" width="2560" height="1067" alt="A woman reading in a grey armchair under round paper lamps at night">
    </div>
    <div class="copy" id="shero-copy" data-hero-words>
      <div class="t">
        <h1 class="h1 ln" id="sell-t" style="--d:0s">
          <span>Sell a gift card</span>
        </h1>
        <p class="b-l fx" style="--d:.2s">You know the one. It has been in a drawer since your birthday, and you can sell it without leaving the chair.</p>
      </div>
      <div class="fx" style="--d:.35s">
        <a class="btn white" href="#your-card" id="to-form">Tell us about it</a>
      </div>
    </div>
  </section>
  <section class="sform" id="your-card" data-tone="light" aria-labelledby="yours-t">
    <div class="head" data-in>
      <h2 class="h3 ln" id="yours-t">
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
      <div class="details fx" data-in style="--d:.1s">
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
          <button class="btn" type="submit">Send my request</button>
        </div>
      </div>
    </form>
  </section>
  <section class="next" data-tone="dark" aria-labelledby="next-t">
    <div class="pic">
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
        <a class="btn" href="faq.html#selling">See all questions</a>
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
</main>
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
<?php include 'includes/footer.php'; ?>