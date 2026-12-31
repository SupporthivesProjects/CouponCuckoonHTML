<?php include 'includes/header.php'; ?>
<div class="mainetails">
  <section class="ahead run" id="ahead" data-tone="pic" aria-labelledby="page-t">
    <div class="pic">
      <img class="ldimg on" src="./assets/site-assest/img/account-lamp.webp" width="1920" height="960" alt="A brass table lamp with a dark shade against patterned wallpaper">
    </div>
    <div class="copy in" id="ahead-copy" data-hero-words="">
      <h1 class="h1 ln" id="page-t" style="--d:0s">
        <span>Your details</span>
      </h1>
      <nav class="anav fx" style="--d:.2s" aria-label="Your account">
        <a href="details.php" aria-current="page">Your details</a>
        <a href="orders.php">Orders</a>
        <a href="sell-requests.php">Sell requests</a>
        <button type="button" data-logout="">Log out</button>
      </nav>
      <div class="adrop fx" style="--d:.2s" id="adrop">
        <button type="button" aria-expanded="false" aria-controls="adrop-list">
          <span>Your details</span>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
            <path d="M4 6L8 10L12 6" stroke-linecap="square"></path>
          </svg>
        </button>
        <div class="list" id="adrop-list">
          <ul>
            <li>
              <a href="details.php" aria-current="page" tabindex="-1">Your details</a>
            </li>
            <li>
              <a href="orders.php" tabindex="-1">Orders</a>
            </li>
            <li>
              <a href="sell-requests.php" tabindex="-1">Sell requests</a>
            </li>
            <li>
              <button type="button" data-logout="" tabindex="-1">Log out</button>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <section class="block" data-tone="light" aria-labelledby="about-t">
    <div class="side gap-16" data-in="">
      <h2 class="h4 ln" id="about-t">
        <span>About you</span>
      </h2>
      <p class="b-r muted bal fx" style="--d:.15s">We fill these in for you at checkout, so you type them once and then never again.</p>
    </div>
    <form class="fields fx" id="about-form" novalidate="" data-in="" style="--d:.15s">
      <div class="row  row-line">
        <div class="field">
          <label for="d-name">Full name</label>
          <div class="input">
            <input id="d-name" autocomplete="name" placeholder="John Smith">
          </div>
        </div>
        <div class="field">
          <label for="d-email">Email</label>
          <div class="input">
            <input id="d-email" type="email" autocomplete="email" placeholder="john@example.com">
          </div>
        </div>
      </div>
      <div class="row row-line">
        <div class="field">
          <label for="d-phone">Phone</label>
          <div class="input">
            <input id="d-phone" type="tel" autocomplete="tel" placeholder="+44 7700 900123">
          </div>
        </div>
        <div class="field">
          <label for="d-dob">Date of birth</label>
          <div class="input">
            <input id="d-dob" inputmode="numeric" autocomplete="bday" placeholder="12 / 05 / 1990">
          </div>
        </div>
      </div>
      <div class="row row-line">
        <div class="field">
          <label for="d-address">Address</label>
          <div class="input">
            <input id="d-address" autocomplete="street-address" placeholder="14 Birch Lane">
          </div>
        </div>
        <div class="field">
          <label for="d-city">City</label>
          <div class="input">
            <input id="d-city" autocomplete="address-level2" placeholder="Bristol">
          </div>
        </div>
      </div>
      <div class="row row-line">
        <div class="field">
          <label for="d-postcode">Postcode</label>
          <div class="input">
            <input id="d-postcode" autocomplete="postal-code" placeholder="BS1 4DJ">
          </div>
        </div>
        <div class="field">
          <label for="d-country">Country</label>
          <div class="input">
            <select id="d-country" autocomplete="country-name">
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
      <div>
        <button class="btn dash-btn" type="submit">Save my details</button>
      </div>
    </form>
  </section>
  <section class="block pw pt-0" data-tone="light" aria-labelledby="pw-t">
    <div class="side gap-16" data-in="">
      <h2 class="h4 ln" id="pw-t">
        <span>Your password</span>
      </h2>
      <p class="b-r muted bal fx" style="--d:.15s">Change it here whenever you like. You will need your current password as well.</p>
    </div>
    <form class="fields fx mt-0" id="pw-form" novalidate="" data-in="" style="--d:.15s">
      <div class="field fieldzz">
        <label for="p-now">Current password</label>
        <div class="input">
          <input id="p-now" type="password" autocomplete="current-password" data-eye="1" placeholder="••••••••••">
          <button type="button" class="eye" aria-label="Show password">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
              <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </button>
        </div>
      </div>
      <div class="row row-line">
        <div class="field">
          <label for="p-new">New password</label>
          <div class="input">
            <input id="p-new" type="password" autocomplete="new-password" data-eye="1" placeholder="••••••••••">
            <button type="button" class="eye" aria-label="Show password">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </button>
          </div>
          <p class="note">At least eight characters.</p>
        </div>
        <div class="field">
          <label for="p-again">Confirm new password</label>
          <div class="input">
            <input id="p-again" type="password" autocomplete="new-password" data-eye="1" placeholder="••••••••••">
            <button type="button" class="eye" aria-label="Show password">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"></path>
                <circle cx="12" cy="12" r="3"></circle>
              </svg>
            </button>
          </div>
        </div>
      </div>
      <div>
        <button class="btn dash-btn" type="submit">Change my password</button>
      </div>
    </form>
  </section>
</div>




<script>
  document.addEventListener("DOMContentLoaded", function () {
    const dropdown = document.querySelector("#adrop");

    if (!dropdown) return;

    const toggle = dropdown.querySelector("button[aria-controls='adrop-list']");
    const list = dropdown.querySelector("#adrop-list");
    const items = list.querySelectorAll("a, button");

    function openDropdown() {
        dropdown.classList.add("active");
        toggle.setAttribute("aria-expanded", "true");

        items.forEach(item => {
            item.setAttribute("tabindex", "0");
        });
    }

    function closeDropdown() {
        dropdown.classList.remove("active");
        toggle.setAttribute("aria-expanded", "false");

        items.forEach(item => {
            item.setAttribute("tabindex", "-1");
        });
    }

    toggle.addEventListener("click", function () {
        const isOpen = toggle.getAttribute("aria-expanded") === "true";

        if (isOpen) {
            closeDropdown();
        } else {
            openDropdown();
        }
    });

    // Close when clicking outside
    document.addEventListener("click", function (e) {
        if (!dropdown.contains(e.target)) {
            closeDropdown();
        }
    });

    // Close on Escape
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            closeDropdown();
            toggle.focus();
        }
    });
});
</script>

<script>
  document.addEventListener("DOMContentLoaded", function () {

    const passwordFields = document.querySelectorAll('#pw-form .input');

    passwordFields.forEach(function (field) {

        const input = field.querySelector('input[data-eye]');
        const eyeBtn = field.querySelector('.eye');

        if (!input || !eyeBtn) return;

        eyeBtn.addEventListener('click', function () {

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            eyeBtn.setAttribute(
                'aria-label',
                isPassword ? 'Hide password' : 'Show password'
            );

        });

    });

});
</script>

<?php include 'includes/footer.php'; ?>