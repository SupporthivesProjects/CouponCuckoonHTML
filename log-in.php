<?php include 'includes/header.php'; ?>
  <section class="pic pic1 in" data-tone="pic" data-in="" aria-hidden="true">
    <div class="par" data-par=".02" style="transform: translate3d(0px, -9.4px, 0px);">
      <img class="cover ldimg on" src="./assets/site-assest/img/log-in-hero.webp" alt="">
      
    </div>
  </section>

  <section class="form" data-tone="light" aria-labelledby="login-t">
    <div class="copy in" data-in="" data-hero-words="">
      <h1 class="h1" id="login-t"><span class="ln"><span>Log in</span></span></h1>
      <p class="b-l muted fx pretty" style="--d:.2s">Log in to check out or to look at your orders. Your bag is waiting, just as it was.</p>
    </div>
    <form class="fields in fields1" id="login" data-in="" novalidate="">
      <div class="field fx" style="--d:.25s">
        <label for="login-email">Email</label>
        <div class="input"><input id="login-email" name="email" type="email" autocomplete="email" placeholder="john@example.com" required=""></div>
      </div>
      <div class="pw fx" style="--d:.35s">
        <div class="field">
          <label for="login-pw">Password</label>
          <div class="input"><input id="login-pw" name="password" type="password" autocomplete="current-password" required="" data-eye="1"><button type="button" class="eye" aria-label="Show password"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path><circle cx="12" cy="12" r="3"></circle></svg></button></div>
        </div>
        <button class="lnk tap" type="button" id="forgot-open">Forgot your password?</button>
      </div>
      <div class="acts fx" style="--d:.45s">
        <button class="btn btn1" type="submit">Log in</button>
        <p class="alt"><span>New here?</span><a class="lnk tap" href="sign-up.html" data-keep-next="">Create an account</a></p>
      </div>
    </form>
  </section>

  <div class="pop pf" id="forgot" role="dialog" aria-modal="true" aria-labelledby="forgot-t" aria-hidden="true">
    <form class="card card1" id="forgot-form" novalidate="">
      <div class="t">
        <h2 class="h5 ttl" id="forgot-t">Forgot your password?</h2>
        <p class="b-r muted">Tell us your email and we will send a link to set a new one.</p>
      </div>
      <div class="field">
        <label for="forgot-email">Email</label>
        <div class="input"><input id="forgot-email" name="email" type="email" autocomplete="email" placeholder="john@example.com" required=""></div>
      </div>
      <button class="btn btn1" type="submit">Send me the link</button>
      <button class="x" type="button" data-close="" aria-label="Close"><svg viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6.5 6.5l13 13M19.5 6.5l-13 13"></path></svg></button>
    </form>
  </div>

  <div class="pop ps" id="sent" role="dialog" aria-modal="true" aria-labelledby="sent-t" aria-hidden="true">
    <div class="card card1 ">
      <div class="state"><div class="mk"><svg viewBox="0 0 96 96" fill="none" aria-hidden="true"><path d="M28 49 42 63 69 33" stroke="#47B147" stroke-width="4" stroke-linecap="square"></path></svg></div></div>
      <div class="copy">
        <div class="t">
          <h2 class="h5 ttl" id="sent-t">Check your email</h2>
          <p class="b-r muted">If <span id="sent-email">john@example.com</span> has an account here, the link to set a new password is on its way to it.</p>
        </div>
        <button class="btn btn1" type="button" data-close="">Back to log in</button>
      </div>
      <button class="x" type="button" data-close="" aria-label="Close"><svg viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6.5 6.5l13 13M19.5 6.5l-13 13"></path></svg></button>
    </div>
  </div>


  <script>
document.addEventListener('DOMContentLoaded', function () {
    const openButton = document.getElementById('forgot-open');
    const forgotPopup = document.getElementById('forgot');
    const sentPopup = document.getElementById('sent');
    const forgotForm = document.getElementById('forgot-form');
    const forgotEmail = document.getElementById('forgot-email');
    const loginEmail = document.getElementById('login-email');
    const sentEmail = document.getElementById('sent-email');

    function openPopup(popup) {
        if (!popup) return;
        if (window.CC && window.CC.popup) {
            window.CC.popup.open(popup.id);
        } else {
            popup.classList.add('on');
            popup.removeAttribute('aria-hidden');
        }
    }

    function closePopup(popup) {
        if (!popup) return;
        if (window.CC && window.CC.popup) {
            window.CC.popup.close(popup.id);
        } else {
            popup.classList.remove('on');
            popup.setAttribute('aria-hidden', 'true');
        }
    }

    document.querySelectorAll('.eye').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = button.parentElement.querySelector('input');
            input.type = input.type === 'password' ? 'text' : 'password';
            button.setAttribute(
                'aria-label',
                input.type === 'password' ? 'Show password' : 'Hide password'
            );
        });
    });

    if (openButton) {
        openButton.addEventListener('click', function () {
            if (loginEmail && loginEmail.value.trim()) {
                forgotEmail.value = loginEmail.value.trim();
            }
            openPopup(forgotPopup);
            setTimeout(function () {
                forgotEmail.focus();
            }, 100);
        });
    }

    if (forgotForm) {
        forgotForm.addEventListener('submit', function (event) {
            event.preventDefault();

            if (!forgotEmail.checkValidity()) {
                forgotEmail.reportValidity();
                return;
            }

            const email = forgotEmail.value.trim();
            if (sentEmail) sentEmail.textContent = email;

            closePopup(forgotPopup);
            openPopup(sentPopup);
            forgotForm.reset();
        });
    }

    document.querySelectorAll('[data-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            const popup = button.closest('.pop');
            if (popup) closePopup(popup);
        });
    });
});
</script>

<?php include 'includes/footer.php'; ?>
