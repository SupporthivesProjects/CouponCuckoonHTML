<?php include 'includes/header.php'; ?>

<main id="top">
  <section class="hero" data-tone="pic" aria-label="Introduction">
    <div class="hero-pic">
      <div class="plate" id="plate">
        <div class="drift">
          <img src="./assets/site-assest/img/hero-still.webp" width="2560" height="1440" alt="A shopkeeper standing behind a red gift box tied with a white bow">
          <video muted loop playsinline preload="auto" aria-hidden="true">
            <source src="./assets/site-assest/film/hero-phone.mp4" type="video/mp4" media="(max-width:480px)">
            <source src="./assets/site-assest/film/hero.mp4" type="video/mp4">
          </video>
        </div>
      </div>
    </div>
    <div class="hero-copy" id="hero-copy" data-hero-words>
      <div class="t">
        <p class="lbl ln" style="--d:.9s">
          <span>Digital gift cards</span>
        </p>
        <h1 class="h1">
          <span class="ln" style="--d:1s">
            <span>Buy more for</span>
          </span>
          <span class="ln" style="--d:1.1s">
            <span>your money</span>
          </span>
        </h1>
        <p class="b-l fx" style="--d:1.35s">Buy the card before you go to the shop. It costs less than the amount on the front, and it spends in full when you get there.</p>
      </div>
      <div class="fx" style="--d:1.5s">
        <a class="btn white" href="gift-cards.html">Find a gift card</a>
      </div>
    </div>
  </section>
  <section class="below" data-tone="light" aria-labelledby="below-t">
    <div class="copy" data-in>
      <div class="t">
        <h2 class="h3" id="below-t">
          <span class="ln">
            <span>Below</span>
          </span>
          <span class="ln" style="--d:.1s">
            <span>face value</span>
          </span>
        </h2>
        <p class="b-l muted fx bal" style="--d:.25s">We buy gift cards that were never going to be spent, and we pay less than face value for them. So you pay less than face value too, and the card still spends in full.</p>
      </div>
      <div class="ex fx" style="--d:.4s" data-code="CC179-USD200">
        <p class="lbl">A Ralph Lauren card, at today’s price</p>
        <hr class="rule dark draw">
        <dl class="figs">
          <div class="fig">
            <dt>Card value</dt>
            <dd data-f="value"></dd>
          </div>
          <div class="fig">
            <dt>You pay</dt>
            <dd id="ex-pay"></dd>
          </div>
          <div class="fig save">
            <dt>You save</dt>
            <dd id="ex-save"></dd>
          </div>
        </dl>
      </div>
      <div class="fx" style="--d:.55s">
        <a class="btn" href="about.html#how-it-works">How it works</a>
      </div>
    </div>
    <div class="pair" data-in>
      <div class="fig">
        <div class="par" data-par=".05">
          <img class="cover ldimg" src="./assets/site-assest/img/coat-rail.webp" width="880" height="1100" alt="A hand picking an oxblood coat from a rail of grey ones">
        </div>
      </div>
      <div class="fig" style="--d:.15s">
        <div class="par" data-par="-.05">
          <img class="cover ldimg" src="./assets/site-assest/img/coat-on.webp" width="880" height="1217" alt="A woman pulling on a long oxblood coat">
        </div>
      </div>
    </div>
  </section>
  <div class="stage" id="stage" data-tone="dark">
    <section class="pin" id="pin" aria-labelledby="feat-t">
      <div class="studio" id="studio"></div>
      <div class="lamp" id="lamp"></div>
      <div class="ghead head" data-in>
        <h2 class="h3 ln" id="feat-t">
          <span>Featured gift cards</span>
        </h2>
        <div class="fx" style="--d:.2s">
          <a class="btn white" href="gift-cards.html">Shop all gift cards</a>
        </div>
      </div>
      <div class="ring" id="ring" aria-roledescription="carousel" aria-label="Featured gift cards"></div>
      <div class="gfoot">
        <hr>
        <div class="grow">
          <div class="ctrl">
            <div class="arrows">
              <button class="arrow" type="button" data-dir="-1" aria-label="Previous gift card"></button>
              <button class="arrow" type="button" data-dir="1" aria-label="Next gift card"></button>
            </div>
            <button class="btn white add" type="button" id="feat-add">Add to bag</button>
          </div>
          <dl class="gfig">
            <dt>Card</dt>
            <dd>
              <span class="roll" data-g="name"></span>
            </dd>
          </dl>
          <dl class="gfig">
            <dt>Card value</dt>
            <dd>
              <span class="roll" data-g="value"></span>
            </dd>
          </dl>
          <dl class="gfig">
            <dt>You pay</dt>
            <dd>
              <span class="roll" data-g="pay"></span>
            </dd>
          </dl>
          <dl class="gfig s">
            <dt>You save</dt>
            <dd>
              <span class="roll" data-g="save"></span>
            </dd>
          </dl>
          <a class="btn quiet btn-all" href="gift-cards.html">Shop all gift cards</a>
        </div>
      </div>
    </section>
  </div>
  <section class="more" data-tone="light" aria-labelledby="more-t">
    <div class="head" data-in>
      <h2 class="h3 ln" id="more-t">
        <span>More from the shop</span>
      </h2>
      <div class="fx" style="--d:.2s">
        <a class="btn" href="gift-cards.html">See all prices</a>
      </div>
    </div>
    <div class="mrow" data-in id="more-row"></div>
    <a class="btn btn-m" href="gift-cards.html">See all prices</a>
  </section>
  <section class="cats" data-tone="light" aria-labelledby="cats-t">
    <div class="list" data-in>
      <p class="lbl-l ln" id="cats-t">
        <span>Shop by category</span>
      </p>
      <ul id="cat-list"></ul>
    </div>
    <div class="cpic" id="cat-pic"></div>
  </section>
  <section class="buy" data-tone="dark" aria-labelledby="buy-t">
    <div class="bpic" data-in>
      <div class="bclip">
        <div class="par" data-par="-.05">
          <img class="cover ldimg" src="./assets/site-assest/img/food-shop.webp" width="1632" height="1600" alt="A woman choosing fruit in a food shop with a bag on her shoulder">
        </div>
      </div>
    </div>
    <div class="btext">
      <div class="t" data-in>
        <h2 class="h3 ln" id="buy-t">
          <span>Buy the card before you go shopping</span>
        </h2>
        <p class="b-l fx bal" style="--d:.25s" data-code="CC143-GBP100">You are going to M&amp;S on Saturday. Buy the <span data-f="face"></span> card here first, pay with it at the till, and keep the <span data-f="save"></span>. The bags you carry out are the same, and the only thing that changes is the bill. </p>
      </div>
      <ul class="errands" data-in>
        <li style="--d:0s">
          <a href="gift-card.html?brand=m-and-s">
            <span>The big food shop</span>
            <b>M&amp;S <span class="ico"></span>
            </b>
          </a>
        </li>
        <li style="--d:.1s">
          <a href="gift-card.html?brand=ikea">
            <span>Shelves for the hall</span>
            <b>IKEA <span class="ico"></span>
            </b>
          </a>
        </li>
        <li style="--d:.2s">
          <a href="gift-card.html?brand=jd-sports">
            <span>New running shoes</span>
            <b>JD Sports <span class="ico"></span>
            </b>
          </a>
        </li>
        <li style="--d:.3s">
          <a href="gift-card.html?brand=costa">
            <span>Coffee on the way in</span>
            <b>Costa <span class="ico"></span>
            </b>
          </a>
        </li>
      </ul>
    </div>
  </section>
  <section class="sell" id="sell" data-tone="dark" aria-labelledby="sell-t">
    <div class="spic" id="spic">
      <div class="par" data-par=".08">
        <img class="cover ldimg" src="./assets/site-assest/img/sell-counter.webp" width="2560" height="1067" alt="A hand sliding an oxblood gift card across a dark counter">
      </div>
    </div>
    <div class="scopy" data-in>
      <div class="t">
        <h2 class="h2 ln" id="sell-t">
          <span>Sell the ones you will not use</span>
        </h2>
        <p class="b-l fx" style="--d:.25s">Tell us the brand, the balance and the price you want. We reply with an offer.</p>
      </div>
      <div class="fx" style="--d:.4s">
        <a class="btn white" href="sell.html">Sell a gift card</a>
      </div>
    </div>
    <ol class="steps" data-in>
      <li style="--d:0s">
        <div class="fx" style="--d:.2s">
          <h3 class="hs">You send the details</h3>
          <p class="b-s">Fill in the brand, the balance and your price. We never ask you for bank details.</p>
        </div>
      </li>
      <li style="--d:.12s">
        <div class="fx" style="--d:.32s">
          <h3 class="hs">We send a figure</h3>
          <p class="b-s">We look at your card and at what others like it sell for, then we email you the figure.</p>
        </div>
      </li>
      <li style="--d:.24s">
        <div class="fx" style="--d:.44s">
          <h3 class="hs">You have the last word</h3>
          <p class="b-s">Accept or decline from the email. The answer shows up in your account.</p>
        </div>
      </li>
    </ol>
  </section>
  <section class="ask" data-tone="light" aria-labelledby="ask-t">
    <div class="head" data-in>
      <h2 class="h3 ln" id="ask-t">
        <span>Before you buy</span>
      </h2>
      <div class="fx" style="--d:.2s">
        <a class="btn" href="contact.html">Contact us</a>
      </div>
    </div>
    <ul data-in>
      <li style="--d:0s">
        <h3 class="h6 fx" style="--d:.15s">Is there a physical card?</h3>
        <p class="b-r muted fx bal" style="--d:.2s">No. The card is a code and it comes by email. Use it anywhere the shop takes its own gift cards, for the full amount that is shown on the front.</p>
      </li>
      <li style="--d:.1s">
        <h3 class="h6 fx" style="--d:.25s">Do I need an account to buy?</h3>
        <p class="b-r muted fx bal" style="--d:.3s">Yes. Log in or sign up before you pay. Your invoices and your sell requests are then kept together in one place, and always under your own name.</p>
      </li>
      <li style="--d:.2s">
        <h3 class="h6 fx" style="--d:.35s">Can I pay in another currency?</h3>
        <p class="b-r muted fx bal" style="--d:.4s">Yes, from any page, to pounds, US dollars, euros or Australian dollars. The card stays in the currency it was issued in.</p>
      </li>
      <li style="--d:.3s">
        <h3 class="h6 fx" style="--d:.45s">Who sees my card details?</h3>
        <p class="b-r muted fx bal" style="--d:.5s">Our payment provider, and never us. You pay by Visa or Mastercard on its own page, and that is where your card number stays.</p>
      </li>
    </ul>
    <a class="btn btn-m" href="contact.html">Contact us</a>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
