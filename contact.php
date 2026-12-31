<?php include 'includes/header.php'; ?>

  <main id="main" style="padding-top: 0px;">

    <div>
      <section class="c-hero" data-tone="pic" data-in aria-labelledby="contact-t">
        <div class="pic no_height dif_height_contact">
          <img class="cover ldimg" src="./assets/site-assest/img/contact-hero.webp" width="2560" height="1195"
            alt="A hand in a pale jacket resting on a brass desk bell">
        </div>
        <div class="copy" data-hero-words>
          <h1 class="h1 ln no_pad_bottom" id="contact-t" style="--d:.3s">
            <span>Contact us</span>
          </h1>
          <p class="b-l fx bal" style="--d:.55s">Ask about a gift card, an order or something you have sent us. A person
            reads it and answers you by email.</p>
        </div>
        <form class="cform fx" id="cform" data-tone="light" style="--d:.7s" novalidate aria-label="Write to us">
          <div class="two">
            <div class="field">
              <label for="c-name">Full name</label>
              <div class="input">
                <input id="c-name" name="name" type="text" autocomplete="name" placeholder="John Smith" required>
              </div>
            </div>
            <div class="field">
              <label for="c-email">Email</label>
              <div class="input">
                <input id="c-email" name="email" type="email" autocomplete="email" inputmode="email"
                  placeholder="john@example.com" required>
              </div>
            </div>
          </div>
          <div class="two">
            <div class="field">
              <label for="c-about">What is it about</label>
              <div class="input">
                <select id="c-about" name="about" required>
                  <option value="" disabled selected>Pick one</option>
                  <option value="gift-card">A gift card</option>
                  <option value="order">An order</option>
                  <option value="selling">A card I am selling</option>
                  <option value="other">Something else</option>
                </select>
              </div>
            </div>
            <div class="field">
              <label for="c-email">Order</label>
              <div class="input">
                <input id="c-email" name="email" type="email" autocomplete="email" inputmode="email"
                  placeholder="CC20517" required>
              </div>
            </div>
          </div>
          <div class="field">
            <label for="c-msg">Your message</label>
            <div class="input">
              <textarea id="c-msg" name="message" rows="2" required></textarea>
            </div>
          </div>
          <label class="tick" id="c-tick">
            <input type="checkbox" id="c-consent" name="consent" required>
            <i></i>
            <span>I have read the <a href="terms.html">Terms and conditions</a> and the <a href="privacy.html">Privacy
                policy</a>. </span>
          </label>
          <div class="cap" id="c-cap">
            <div class="captcha">
              <label>
                <input type="checkbox" id="c-robot" aria-label="I’m not a robot">
                <i></i>I’m not a robot </label>
              <small>
                <b></b>reCAPTCHA <i>Privacy · Terms</i>
              </small>
            </div>
          </div>
          <button class="btn" type="submit">Send my message</button>
        </form>
      </section>
      <section data-tone="light" aria-label="Other ways to reach us">
        <dl class="details dif_stylest" data-in style="margin-bottom:0px">
          <div class="fx">
            <dt class="lbl-c">Email</dt>
            <dd style="margin-bottom:0px">
              <a href="mailto:hello@couponcuckoon.co">hello@couponcuckoon.co</a>
            </dd>
          </div>
          <div class="fx" style="--d:.1s">
            <dt class="lbl-c">Address</dt>
            <dd class="bal" style="margin-bottom:0px">20 Example Street, London, EC1A 1BB</dd>
          </div>
          <div class="fx" style="--d:.2s">
            <dt class="lbl-c">Quick answers</dt>
            <dd style="margin-bottom:0px">
              <a href="faq.html">Read the FAQ</a>
            </dd>
          </div>
        </dl>
      </section>
    </div>
    <div class="pop sent" id="message-sent" role="dialog" aria-modal="true" aria-labelledby="sent-t" aria-hidden="true">
      <div class="card">
        <div class="state">
          <svg class="mark" viewBox="0 0 96 96" aria-hidden="true">
            <path d="M28 49L42 63L69 33" fill="none" stroke="#47B147" stroke-width="4" stroke-linecap="square" />
          </svg>
        </div>
        <div class="words">
          <div>
            <h2 class="h5" id="sent-t">Message sent</h2>
            <p class="b-r muted">We have it. A person will read it, and the answer will come to you at <span
                id="sent-email">john@example.com</span>. </p>
          </div>
          <a class="btn" href="gift-cards.html">Back to the shop</a>
        </div>
        <button class="x" type="button" data-close aria-label="Close"></button>
      </div>
    </div>



  </main>








<?php include 'includes/footer.php'; ?>