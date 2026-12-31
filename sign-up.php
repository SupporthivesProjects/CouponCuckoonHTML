<?php include 'includes/header.php'; ?>
  <section class="pic" data-tone="pic" data-in aria-hidden="true">
  <div class="par" data-par=".02">
    <img class="cover ldimg" src="./assets/site-assest/img/sign-up-hero.webp" width="2560" height="747" alt="">
    
  </div>
</section>
<section class="form" data-tone="light" aria-labelledby="signup-t">
  <div class="copy" data-in data-hero-words>
    <h1 class="h1" id="signup-t">
      <span class="ln">
        <span>Create an account</span>
      </span>
    </h1>
    <p class="b-l muted fx pretty" style="--d:.2s">You need one to check out. It also keeps your invoices and sell requests.</p>
  </div>
  <form class="fields fields1" id="signup" data-in novalidate>
    <div class="field fx" style="--d:.25s">
      <label for="su-name">Full name</label>
      <div class="input">
        <input id="su-name" name="name" type="text" autocomplete="name" placeholder="John Smith" required>
      </div>
    </div>
    <div class="field fx" style="--d:.3s">
      <label for="su-email">Email</label>
      <div class="input">
        <input id="su-email" name="email" type="email" autocomplete="email" placeholder="john@example.com" required>
      </div>
    </div>
    <div class="pair fx pair1" style="--d:.35s">
      <div class="field fx">
        <label for="su-pw">Password</label>
        <div class="input">
          <input id="su-pw" name="password" type="password" autocomplete="new-password" required aria-describedby="su-pw-note">
        </div>
        <p class="note note1" id="su-pw-note">At least eight characters.</p>
      </div>
      <div class="field fx">
        <label for="su-pw2">Confirm password</label>
        <div class="input">
          <input id="su-pw2" name="confirm" type="password" autocomplete="new-password" required>
        </div>
      </div>
    </div>
    <div class="check fx signup-check" style="--d:.4s" id="consent-box">
      <label class="tick">
        <input type="checkbox" id="su-consent" name="consent">
        <i></i>
        <span>I have read the <a href="terms.html">Terms and conditions</a> and the <a href="privacy.html">Privacy policy</a>. </span>
      </label>
      <p class="msg" id="su-consent-msg" hidden></p>
    </div>
    <div class="check fx signup-check" style="--d:.45s" id="captcha-box">
      <div class="captcha">
        <label>
          <input type="checkbox" id="su-captcha" name="captcha">
          <i></i>I’m not a robot </label>
        <small>
          <b></b>reCAPTCHA <i>Privacy · Terms</i>
        </small>
      </div>
      <p class="msg" id="su-captcha-msg" hidden></p>
    </div>
    <div class="acts fx" style="--d:.5s">
      <button class="btn btn1" type="submit">Create my account</button>
      <p class="alt">
        <span>Been here before?</span>
        <a class="lnk tap" href="log-in.html" data-keep-next>Log in</a>
      </p>
    </div>
  </form>
</section>
<div class="pop ps" id="created" role="dialog" aria-modal="true" aria-labelledby="created-t" aria-hidden="true">
  <div class="card card1">
    <div class="state">
      <div class="mk">
        <svg viewBox="0 0 96 96" fill="none" aria-hidden="true">
          <path d="M28 49 42 63 69 33" stroke="#47B147" stroke-width="4" stroke-linecap="square" />
        </svg>
      </div>
    </div>
    <div class="copy">
      <div class="t">
        <h2 class="h5 ttl" id="created-t">You have an account</h2>
        <p class="b-r muted">One last thing. Open the email we sent to <span id="created-email">john@example.com</span> and confirm the address is yours. </p>
      </div>
      <a class="btn btn1" href="bag.html" id="created-go">Go to my bag</a>
    </div>
    <button class="x" type="button" data-close aria-label="Close"></button>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
