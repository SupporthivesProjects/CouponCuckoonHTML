<?php include 'includes/header.php'; ?>
<main>
  <section class="ahead run" id="ahead" data-tone="pic" aria-labelledby="page-t">
    <div class="pic">
      <img class="ldimg on" src="./assets/site-assest/img/account-lamp.webp" width="1920" height="960" alt="A brass table lamp with a dark shade against patterned wallpaper">
    </div>
    <div class="copy in" id="ahead-copy" data-hero-words="">
      <h1 class="h1 ln" id="page-t" style="--d:0s">
        <span>Your sell requests</span>
      </h1>
      <nav class="anav fx" style="--d:.2s" aria-label="Your account">
        <a href="details.php">Your details</a>
        <a href="orders.php">Orders</a>
        <a href="sell-requests.php" aria-current="page">Sell requests</a>
        <button type="button" data-logout="">Log out</button>
      </nav>
      <div class="adrop fx" style="--d:.2s" id="adrop">
        <button type="button" aria-expanded="false" aria-controls="adrop-list">
          <span>Sell requests</span>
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
              <a href="orders.php" tabindex="-1">Orders</a>
            </li>
            <li>
              <a href="sell-requests.php" aria-current="page" tabindex="-1">Sell requests</a>
            </li>
            <li>
              <button type="button" data-logout="" tabindex="-1">Log out</button>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </section>
  <section class="block" data-tone="light" aria-labelledby="answer-t">
    <div class="side in" data-in="">
      <div class="t">
        <h2 class="h4 ln" id="answer-t">
          <span>We email our answer</span>
        </h2>
        <p class="b-r muted fx pretty" style="--d:.15s" id="answer-p">Look for our offer at vijay@supporthives.com, and accept or decline it from that email.</p>
      </div>
      <div class="fx" style="--d:.3s">
        <a class="btn" href="sell.php">Sell another gift card</a>
      </div>
    </div>
    <ul class="srows in" id="srows" data-in="">
      <li class="" style="--d:0s">
        <div class="top">
          <div class="card fx" style="--d:0.1s">
            <span class="lbl-c">SR2164</span>
            <b class="h6">IKEA £50</b>
          </div>
          <div class="cell fx" style="--d:0.2s">
            <span class="status pending">Pending</span>
          </div>
        </div>
        <div class="sent fx" style="--d:0.15s">
          <span class="lbl-c">Sent</span>
          <b class="fig-s">12 December 2026</b>
        </div>
      </li>
      <li class="" style="--d:0.1s">
        <div class="top">
          <div class="card fx" style="--d:0.2s">
            <span class="lbl-c">SR2098</span>
            <b class="h6">M&amp;S £30</b>
          </div>
          <div class="cell fx" style="--d:0.30000000000000004s">
            <span class="status accepted">Accepted</span>
          </div>
        </div>
        <div class="sent fx" style="--d:0.25s">
          <span class="lbl-c">Sent</span>
          <b class="fig-s">24 November 2026</b>
        </div>
      </li>
      <li class="" style="--d:0.2s">
        <div class="top">
          <div class="card fx" style="--d:0.30000000000000004s">
            <span class="lbl-c">SR2051</span>
            <b class="h6">Costa £20</b>
          </div>
          <div class="cell fx" style="--d:0.4s">
            <span class="status declined">Declined</span>
          </div>
        </div>
        <div class="sent fx" style="--d:0.35s">
          <span class="lbl-c">Sent</span>
          <b class="fig-s">3 November 2026</b>
        </div>
      </li>
    </ul>
  </section>
</main>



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