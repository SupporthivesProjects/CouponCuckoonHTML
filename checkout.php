<?php include 'includes/header.php'; ?>

<div class="checkout-main">
  <form class="co" id="co" data-tone="light" novalidate="" aria-labelledby="co-t">
    <div class="form">
      <div class="shead in" data-in="">
        <h1 class="h1 ln" id="co-t">
          <span>Checkout</span>
        </h1>
        <p class="steps checkout_steps fx" style="--d:.2s">
          <span class="on" aria-current="step">Your details</span>
          <i aria-hidden="true">/</i>
          <span>Payment</span>
        </p>
      </div>
      <div class="grid checkout_grid fx in" data-in="" style="--d:.1s">
        <div class="field">
          <label for="f-name">Full name</label>
          <div class="input">
            <input id="f-name" name="name" autocomplete="name" required="" placeholder="name">
          </div>
        </div>
        <div class="field">
          <label for="f-email">Email</label>
          <div class="input">
            <input id="f-email" name="email" type="email" autocomplete="email" required="" placeholder="email">
          </div>
        </div>
        <div class="field">
          <label for="f-phone">Phone</label>
          <div class="input">
            <input id="f-phone" name="phone" type="tel" autocomplete="tel" required="" placeholder="phone">
          </div>
        </div>
        <div class="field">
          <label for="f-dob">Date of birth</label>
          <div class="input">
            <input id="f-dob" name="dob" autocomplete="bday" required="" placeholder="date of birth">
          </div>
        </div>
        <div class="field">
          <label for="f-address">Address</label>
          <div class="input">
            <input id="f-address" name="address" autocomplete="street-address" required="" placeholder="address">
          </div>
        </div>
        <div class="field">
          <label for="f-city">City</label>
          <div class="input">
            <input id="f-city" name="city" autocomplete="address-level2" required="" placeholder="city">
          </div>
        </div>
        <div class="field">
          <label for="f-postcode">Postcode</label>
          <div class="input">
            <input id="f-postcode" name="postcode" autocomplete="postal-code" required="" placeholder="postcode">
          </div>
        </div>
        <div class="field">
          <label for="f-country">Country</label>
          <div class="input">
            <select id="f-country" name="country" autocomplete="country-name">
              <option>United Kingdom</option>
              <option>Ireland</option>
              <option>France</option>
              <option>Germany</option>
              <option>Spain</option>
              <option>Italy</option>
              <option>Netherlands</option>
              <option>United States</option>
              <option>Canada</option>
              <option>Australia</option>
              <option>New Zealand</option>
            </select>
            <svg class="chev" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
              <path d="M3.5 6 8 10.5 12.5 6"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>
    <aside class="sum" aria-label="Your order">
      <div class="top">
        <div id="lines" class="top check_top_l">
          <div class="cline">
            <div>
              <h3 class="hs">IKEA £100</h3>
              <small>For you</small>
            </div>
            <span class="amt">£83.00</span>
          </div>
          <hr class="rule cart_rule on-dark">
          <div class="cline">
            <div>
              <h3 class="hs">Amazon £40</h3>
              <small>For you</small>
            </div>
            <span class="amt">£34.80</span>
          </div>
          <hr class="rule cart_rule on-dark">
          <div class="cline">
            <div>
              <h3 class="hs">adidas £75</h3>
              <small>For you</small>
            </div>
            <span class="amt">£62.25</span>
          </div>
        </div>
        <hr class="rule cart_rule on-dark">
        <div class="code" id="code">
          <label for="f-code">Discount code</label>
          <div class="cin">
            <input id="f-code" class="check_last_input" autocomplete="off" spellcheck="false" aria-describedby="code-msg" placeholder="Enter code">
            <span class="act" id="code-ok">Applied</span>
            <button class="act" type="button" id="code-apply" hidden="">Apply</button>
          </div>
          <p class="msg" id="code-msg" role="alert"></p>
        </div>
      </div>
      <div class="figs2">
        <div class="srow">
          <span>Subtotal</span>
          <span id="t-pay">£180.05</span>
        </div>
        <div class="srow save" id="off-row">
          <span id="off-lbl">Code CUCKOO5 takes off</span>
          <span id="t-off">£9.00</span>
        </div>
        <hr class="rule cart_rule on-dark">
        <div class="today">
          <p class="lbl-r">Total today</p>
          <p class="big" id="t-today">£171.05</p>
          <p class="lbl" id="t-saves">You save £43.95 on £215.00 of gift cards</p>
        </div>
      </div>
    </aside>
    <div class="go">
      <label class="tick" for="f-agree">
        <input type="checkbox" id="f-agree" name="agree">
        <i aria-hidden="true"></i>
        <span>I have read the <a href="terms.html">Terms and conditions</a> and the <a href="privacy.html">Privacy policy</a>. </span>
      </label>
      <div class="cont">
        <button class="btn" type="submit">Continue to secure payment</button>
        <p class="bal">Pay by Visa or Mastercard on our payment provider’s own page. We never see the number on your bank card, and we never keep it either.</p>
        <span class="marks" id="marks">
          <svg class="mc" viewBox="0 0 127 19.8" role="img" aria-label="Mastercard">
            <path d="M11.6622 2.11154H20.306V17.6331H11.6622V2.11154Z" fill="#FF5F00"></path>
            <path d="M12.2111 9.87239C12.2111 6.71876 13.6929 3.92152 15.9704 2.11154C14.2966 0.795248 12.1838 0 9.87875 0C4.41787 0 0 4.41509 0 9.87239C0 15.3297 4.41787 19.7448 9.87862 19.7448C12.1836 19.7448 14.2965 18.9495 15.9704 17.6331C13.6929 15.8506 12.2111 13.026 12.2111 9.87239Z" fill="#EB001B"></path>
            <path d="M31.9683 9.87239C31.9683 15.3296 27.5504 19.7448 22.0896 19.7448C19.7846 19.7448 17.6718 18.9495 15.9979 17.6331C18.3029 15.8233 19.7572 13.026 19.7572 9.87239C19.7572 6.71876 18.2754 3.92152 15.9979 2.11154C17.6716 0.795248 19.7846 0 22.0896 0C27.5504 0 31.9683 4.44257 31.9683 9.87239Z" fill="#F79E1B"></path>
            <path transform="translate(36 3.8)" d="M16.5435 11.748V7.0607C16.5435 5.2635 15.4508 4.09194 13.5778 4.09194C12.6415 4.09194 11.627 4.4044 10.9246 5.42009C10.3786 4.56063 9.59837 4.09194 8.42781 4.09194C7.6472 4.09194 6.8673 4.32611 6.24274 5.18556V4.24817H4.60403V11.748H6.24274V7.60734C6.24274 6.27955 6.94515 5.65426 8.03786 5.65426C9.12986 5.65426 9.67657 6.35749 9.67657 7.60734V11.748H11.3153V7.60734C11.3153 6.27955 12.0952 5.65426 13.1097 5.65426C14.2024 5.65426 14.7484 6.35749 14.7484 7.60734V11.748H16.5435ZM40.8117 4.24817H38.1589V1.98262H36.5201V4.24817H35.0375V5.7322H36.5198V9.17002C36.5198 10.8889 37.2222 11.9043 39.0952 11.9043C39.7976 11.9043 40.5775 11.6701 41.1242 11.3576L40.6557 9.95118C40.1875 10.2636 39.6415 10.3419 39.2512 10.3419C38.471 10.3419 38.1589 9.87324 38.1589 9.09173V5.7322H40.8117V4.24817ZM54.702 4.09158C53.7657 4.09158 53.1415 4.56063 52.7512 5.18556V4.24817H51.1125V11.748H52.7512V7.5294C52.7512 6.27954 53.2972 5.57632 54.3117 5.57632C54.6238 5.57632 55.0141 5.65462 55.3262 5.73255L55.7944 4.17023C55.4823 4.09194 55.0141 4.09194 54.702 4.09194M33.7109 4.87345C32.9303 4.32646 31.8379 4.09229 30.6674 4.09229C28.7947 4.09229 27.5463 5.02969 27.5463 6.51407C27.5463 7.76429 28.4826 8.46715 30.1214 8.70168L30.9016 8.77998C31.7601 8.93585 32.2282 9.17038 32.2282 9.56113C32.2282 10.1078 31.604 10.4985 30.5113 10.4985C29.4186 10.4985 28.5605 10.1078 28.0141 9.71737L27.2339 10.9672C28.0923 11.5922 29.2629 11.9046 30.4331 11.9046C32.6182 11.9046 33.8669 10.8893 33.8669 9.48284C33.8669 8.15469 32.8524 7.45146 31.2916 7.21729L30.5113 7.139C29.8089 7.06071 29.2629 6.90483 29.2629 6.43613C29.2629 5.88914 29.8089 5.57668 30.6674 5.57668C31.604 5.57668 32.5403 5.96708 33.0085 6.2016L33.7109 4.87345ZM77.254 4.09229C76.3174 4.09229 75.6932 4.56099 75.3029 5.18592V4.24853H73.6641V11.7484H75.3029V7.52976C75.3029 6.2799 75.8492 5.57668 76.8634 5.57668C77.1758 5.57668 77.5661 5.65497 77.8782 5.73291L78.3464 4.17058C78.0343 4.09229 77.5661 4.09229 77.254 4.09229ZM56.3407 7.99846C56.3407 10.264 57.9012 11.9046 60.3206 11.9046C61.4129 11.9046 62.1932 11.6705 62.9734 11.0455L62.1932 9.71737C61.569 10.1861 60.9448 10.4202 60.2424 10.4202C58.9157 10.4202 57.9794 9.48284 57.9794 7.99846C57.9794 6.59237 58.9157 5.65461 60.2424 5.57668C60.9448 5.57668 61.569 5.81085 62.1932 6.2799L62.9734 4.95175C62.1932 4.32646 61.4129 4.09229 60.3206 4.09229C57.9012 4.09229 56.3407 5.73291 56.3407 7.99846ZM71.4794 7.99846V4.24853H69.8407V5.18592C69.2944 4.48305 68.5141 4.09229 67.4996 4.09229C65.3927 4.09229 63.754 5.73291 63.754 7.99846C63.754 10.264 65.3927 11.9046 67.4996 11.9046C68.592 11.9046 69.3726 11.5142 69.8407 10.811V11.7484H71.4794V7.99846ZM65.4706 7.99846C65.4706 6.67031 66.329 5.57668 67.7335 5.57668C69.0601 5.57668 69.9968 6.59237 69.9968 7.99846C69.9968 9.32661 69.0601 10.4202 67.7335 10.4202C66.329 10.3419 65.4706 9.32661 65.4706 7.99846ZM45.8843 4.09229C43.6992 4.09229 42.1383 5.65462 42.1383 7.99846C42.1383 10.3423 43.6988 11.9046 45.9621 11.9046C47.0545 11.9046 48.1472 11.5922 49.0056 10.8893L48.225 9.71737C47.6008 10.1861 46.8206 10.4985 46.0403 10.4985C45.0258 10.4985 44.0113 10.0298 43.777 8.70132H49.3177V8.07675C49.3959 5.65462 47.9915 4.09229 45.8843 4.09229ZM45.8839 5.49838C46.8981 5.49838 47.6008 6.12367 47.7565 7.29559H43.8549C44.0109 6.2799 44.7133 5.49838 45.8839 5.49838ZM86.5396 7.99846V1.27975H84.9009V5.18592C84.3545 4.48305 83.5743 4.09229 82.5598 4.09229C80.4529 4.09229 78.8142 5.73291 78.8142 7.99846C78.8142 10.264 80.4529 11.9046 82.5598 11.9046C83.6525 11.9046 84.4327 11.5142 84.9009 10.811V11.7484H86.5396V7.99846ZM80.5311 7.99846C80.5311 6.67031 81.3892 5.57668 82.794 5.57668C84.1206 5.57668 85.0569 6.59237 85.0569 7.99846C85.0569 9.32661 84.1206 10.4202 82.794 10.4202C81.3892 10.3419 80.5311 9.32661 80.5311 7.99846ZM25.7509 7.99846V4.24853H24.1122V5.18592C23.5658 4.48305 22.7855 4.09229 21.771 4.09229C19.6642 4.09229 18.0255 5.73291 18.0255 7.99846C18.0255 10.264 19.6642 11.9046 21.771 11.9046C22.8637 11.9046 23.644 11.5142 24.1122 10.811V11.7484H25.7509V7.99846ZM19.6642 7.99846C19.6642 6.67031 20.5226 5.57668 21.9271 5.57668C23.2537 5.57668 24.1904 6.59237 24.1904 7.99846C24.1904 9.32661 23.2537 10.4202 21.9271 10.4202C20.5226 10.3419 19.6642 9.32661 19.6642 7.99846Z" fill="#101010"></path>
          </svg>
          <svg class="vi" viewBox="0 0 49 15.9" role="img" aria-label="Visa">
            <path d="M25.3416 5.06271C25.3137 7.26879 27.306 8.49979 28.8068 9.23177C30.3488 9.98271 30.8667 10.4643 30.8606 11.1359C30.8491 12.1637 29.6306 12.6173 28.4904 12.6349C26.5012 12.6658 25.3445 12.0974 24.425 11.6675L23.7083 15.0236C24.6309 15.4491 26.3392 15.8201 28.1107 15.8364C32.269 15.8364 34.9894 13.782 35.0042 10.5969C35.0205 6.55444 29.4174 6.33069 29.4557 4.52384C29.4689 3.97596 29.9913 3.3913 31.1359 3.24264C31.7024 3.16755 33.2664 3.11008 35.0396 3.9273L35.7355 0.680252C34.782 0.332751 33.5564 0 32.0305 0C28.1166 0 25.3638 2.08232 25.3416 5.06271ZM42.4229 0.279686C41.6636 0.279686 41.0237 0.72297 40.7381 1.40322L34.7982 15.5979H38.9535L39.7803 13.3108H44.858L45.3376 15.5979H49L45.8041 0.279686H42.4229ZM43.0042 4.41771L44.2034 10.1699H40.9192L43.0042 4.41771ZM20.3036 0.279878L17.0283 15.5977H20.9879L24.2617 0.279495L20.3036 0.279878ZM14.446 0.279878L10.3246 10.7059L8.6575 1.84076C8.46188 0.851129 7.68936 0.279686 6.83148 0.279686H0.0943633L0 0.724503C1.3831 1.02488 2.95455 1.50935 3.9066 2.02773C4.48924 2.34439 4.65538 2.6212 4.84679 3.37367L8.00442 15.5979H12.1888L18.6039 0.279686L14.446 0.279878Z" fill="#1434CB"></path>
          </svg>
        </span>
      </div>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>
