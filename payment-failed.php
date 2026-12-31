<?php include 'includes/header.php'; ?>

<div>
  <section class="hero" data-tone="pic" aria-labelledby="fail-t">
    <div class="pic pay_failed_pic">
      <img class="cover ldimg" src="assets/site-assest/img/payment-failed-shutter.webp" width="2560" height="960" alt="A closed shop shutter, black with red stripes">
    </div>
    <div class="copy" data-hero-words data-in>
      <div class="sign fx" style="--d:.2s">
        <svg viewBox="0 0 96 96" aria-hidden="true">
          <path d="M33 33L63 63" stroke="#DF3F3F" />
          <path d="M63 33L33 63" stroke="#DF3F3F" />
        </svg>
      </div>
      <div class="t">
        <h1 class="h2" id="fail-t">
          <span class="ln pay_fail_span" style="--d:.3s">
            <span>The payment did not go through</span>
          </span>
        </h1>
        <p class="b-l fx bal pay_fail_p" style="--d:.5s">No order has been made and your bag is just as you left it. Try the same card again, or pay with a different one.</p>
      </div>
      <div class="btns fx" style="--d:.65s">
        <a class="btn white" href="checkout.html">Try again</a>
        <a class="btn quiet" href="bag.html">Back to my bag</a>
      </div>
    </div>
  </section>
  <section class="check" data-tone="light" aria-labelledby="check-t">
    <div class="head w-100" data-in>
      <h2 class="h3 ln" id="check-t">
        <span>Worth checking</span>
      </h2>
      <div class="fx" style="--d:.2s">
        <a class="btn" href="contact.html">Contact us</a>
      </div>
    </div>
    <ul class="reasons w-100" data-in>
      <li style="--d:0s">
        <div class="fx" style="--d:.2s">
          <h3 class="hs">The card details</h3>
          <p class="b-s muted pretty">One wrong digit in the number, the date or the security code is enough to stop it.</p>
        </div>
      </li>
      <li style="--d:.12s">
        <div class="fx" style="--d:.32s">
          <h3 class="hs">Your bank</h3>
          <p class="b-s muted pretty">Some banks hold a payment until you approve it, so look for a message from yours.</p>
        </div>
      </li>
      <li style="--d:.24s">
        <div class="fx" style="--d:.44s">
          <h3 class="hs">The balance</h3>
          <p class="b-s muted pretty">The card needs enough money left on it to cover the total, and all of it in one go.</p>
        </div>
      </li>
    </ul>
    <a class="btn btn-m" href="contact.html">Contact us</a>
  </section>
</div>

<?php include 'includes/footer.php'; ?>