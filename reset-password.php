<?php include 'includes/header.php'; ?>
<div class="auth">
  <section class="pic pic1 pic2" data-tone="pic" data-in aria-hidden="true">
    <div class="par" data-par=".02">
      <img class="cover ldimg" src="./assets/site-assest/img/reset-password-hero.webp" width="2560" height="747" alt="">
      
    </div>
  </section>
  <section class="form" data-tone="light" aria-labelledby="reset-t">
    <div class="copy" data-in data-hero-words>
      <h1 class="h1" id="reset-t">
        <span class="ln">
          <span>Set a new password</span>
        </span>
      </h1>
      <p class="b-l muted fx pretty" style="--d:.2s">Make it at least eight characters, and one you do not use anywhere else.</p>
    </div>
    <form class="fields fields1" id="reset" data-in novalidate>
      <div class="field fx" style="--d:.25s">
        <label for="rs-pw">New password</label>
        <div class="input">
          <input id="rs-pw" name="password" type="password" autocomplete="new-password" required>
        </div>
      </div>
      <div class="field fx" style="--d:.3s">
        <label for="rs-pw2">Confirm new password</label>
        <div class="input">
          <input id="rs-pw2" name="confirm" type="password" autocomplete="new-password" required>
        </div>
      </div>
      <div class="acts fx" style="--d:.4s">
        <button class="btn btn1" type="submit">Save my new password</button>
      </div>
    </form>
  </section>
  <div class="pop ps" id="updated" role="dialog" aria-modal="true" aria-labelledby="updated-t" aria-hidden="true">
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
          <h2 class="h5 ttl" id="updated-t">Password updated</h2>
          <p class="b-r muted">Your new password works from now on. The old one will not open anything, so feel free to forget it.</p>
        </div>
        <a class="btn btn1" href="log-in.html">Log in</a>
      </div>
      <button class="x" type="button" data-close aria-label="Close"></button>
    </div>
  </div>
</div> 
<?php include 'includes/footer.php'; ?>