<?php include 'includes/header.php'; ?>
<div>
  <section class="ahead run" id="ahead" data-tone="pic" aria-labelledby="page-t">
    <div class="pic">
      <img class="ldimg on" src="./assets/site-assest/img/account-lamp.webp" width="1920" height="960" alt="A brass table lamp with a dark shade against patterned wallpaper">
    </div>
    <div class="copy in" id="ahead-copy" data-hero-words="">
      <h1 class="h1 ln" id="page-t" style="--d:0s">
        <span>Your orders</span>
      </h1>
      <nav class="anav fx" style="--d:.2s" aria-label="Your account">
        <a href="details.php">Your details</a>
        <a href="orders.php" aria-current="page">Orders</a>
        <a href="sell-requests.php">Sell requests</a>
        <button type="button" data-logout="">Log out</button>
      </nav>
      <div class="adrop fx" style="--d:.2s" id="adrop">
        <button type="button" aria-expanded="false" aria-controls="adrop-list">
          <span>Orders</span>
          <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
            <path d="M4 6L8 10L12 6" stroke-linecap="square"></path>
          </svg>
        </button>
        <div class="list" id="adrop-list">
          <ul>
            <li>
              <a href="details.php" tabindex="-1">Your details</a>
            </li>
            <li>
              <a href="orders.php" aria-current="page" tabindex="-1">Orders</a>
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
  <section class="olist" id="list" data-tone="light" aria-labelledby="saved-t">
    <div class="top in" data-in="">
      <h2 class="h4 ln" id="saved-t">
        <span id="saved-sum">£48.44 saved so far</span>
      </h2>
      <p class="b-r muted fx" style="--d:.15s">That is what your cards are worth, less what you paid for them.</p>
    </div>
    <ul class="orows in" id="orows" data-in="">
      <li style="--d:0s">
        <div class="ref fx" style="--d:0.1s">
          <span class="lbl-c">15 December 2026</span>
          <b class="h6">CC20517</b>
        </div>
        <div class="cards b-r fx" style="--d:0.15s">
          <span>IKEA $100, a gift for Sam Carter</span>
          <span>H&amp;M £60, for you</span>
        </div>
        <div class="figs2">
          <div class="fig2 fx" style="--d:0.2s">
            <span class="lbl-c">You paid</span>
            <b class="fig-s">£109.81</b>
          </div>
          <div class="fig2 s fx" style="--d:0.25s">
            <span class="lbl-c">You saved</span>
            <b class="fig-s">£29.19</b>
          </div>
        </div>
        <div class="inv fx ready" style="--d:0.3s" data-no="CC20517" aria-live="polite">
          <span class="wait">Invoice being prepared</span>
          <a class="btn" href="invoice.php?order=CC20517">Download invoice</a>
        </div>
      </li>
      <li style="--d:0.1s">
        <div class="ref fx" style="--d:0.2s">
          <span class="lbl-c">28 November 2026</span>
          <b class="h6">CC20388</b>
        </div>
        <div class="cards b-r fx" style="--d:0.25s">
          <span>Starbucks £50, for you</span>
        </div>
        <div class="figs2">
          <div class="fig2 fx" style="--d:0.30000000000000004s">
            <span class="lbl-c">You paid</span>
            <b class="fig-s">£43.50</b>
          </div>
          <div class="fig2 s fx" style="--d:0.35s">
            <span class="lbl-c">You saved</span>
            <b class="fig-s">£6.50</b>
          </div>
        </div>
        <div class="inv fx ready" style="--d:0.4s" data-no="CC20388" aria-live="polite">
          <span class="wait">Invoice being prepared</span>
          <a class="btn" href="invoice.php?order=CC20388">Download invoice</a>
        </div>
      </li>
      <li style="--d:0.2s">
        <div class="ref fx" style="--d:0.30000000000000004s">
          <span class="lbl-c">6 September 2026</span>
          <b class="h6">CC20164</b>
        </div>
        <div class="cards b-r fx" style="--d:0.35s">
          <span>adidas £75, a gift for Sam Carter</span>
        </div>
        <div class="figs2">
          <div class="fig2 fx" style="--d:0.4s">
            <span class="lbl-c">You paid</span>
            <b class="fig-s">£62.25</b>
          </div>
          <div class="fig2 s fx" style="--d:0.45s">
            <span class="lbl-c">You saved</span>
            <b class="fig-s">£12.75</b>
          </div>
        </div>
        <div class="inv fx ready" style="--d:0.5s" data-no="CC20164" aria-live="polite">
          <span class="wait">Invoice being prepared</span>
          <a class="btn" href="invoice.php?order=CC20164">Download invoice</a>
        </div>
      </li>
    </ul>
  </section>
  <section class="empty" id="empty" data-tone="light" aria-labelledby="empty-t" hidden="">
    <div class="words" data-in="">
      <div class="t">
        <h2 class="h3 ln" id="empty-t">
          <span>Nothing bought yet</span>
        </h2>
        <p class="b-l muted bal fx" style="--d:.15s">Your first order will show up here, with its invoice and what you saved.</p>
      </div>
      <div class="fx" style="--d:.3s">
        <a class="btn" href="gift-cards.php">See all gift cards</a>
      </div>
    </div>
    <div class="pair" id="pair" data-in=""></div>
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

<?php include 'includes/footer.php'; ?>