<?php include 'includes/header.php'; ?>
<div>
  <section class="shero run" id="hero" data-tone="pic" aria-labelledby="page-t">
    <div class="pic">
      <div class="par" data-par=".04" style="transform: translate3d(0px, -0.6px, 0px);">
        <img class="cover ldimg on" src="./assets/site-assest/img/gift-cards-hero.webp" width="2560" height="853" alt="A woman walking past rails of dark coats in a shop with oxblood walls">
      </div>
    </div>
    <div class="copy in" id="hero-copy" data-hero-words="">
      <h1 class="h1" id="page-t">
        <span class="ln" style="--d:.2s">
          <span>The gift cards</span>
        </span>
      </h1>
      <p class="b-l fx bal" style="--d:.45s">Pick an amount and you see what you pay. The card still spends in full at the till.</p>
    </div>
  </section>
  <section class="find" data-tone="light" aria-label="Find a gift card">
    <form class="search in" id="search" role="search" data-in="">
      <label class="hd" for="q">Which shop are you going to?</label>
      <input id="q" type="search" name="q" placeholder="Which shop are you going to?" autocomplete="off" spellcheck="false" class="fx">
      <button type="submit" aria-label="Search" class="fx" style="--d:.1s">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
          <circle cx="8.5" cy="8.5" r="5.75"></circle>
          <path d="m12.75 12.75 4.5 4.5"></path>
        </svg>
      </button>
    </form>
    <div class="cats-wrap">
      <div class="crow" id="crow" role="group" aria-label="Categories">
        <button class="cf" type="button" data-cat="All" aria-pressed="true">All</button>
        <button class="cf" type="button" data-cat="Fashion" aria-pressed="false">Fashion</button>
        <button class="cf" type="button" data-cat="Health and beauty" aria-pressed="false">Health and beauty</button>
        <button class="cf" type="button" data-cat="Restaurants and bars" aria-pressed="false">Restaurants and bars</button>
        <button class="cf" type="button" data-cat="Food and drink" aria-pressed="false">Food and drink</button>
        <button class="cf" type="button" data-cat="Home and garden" aria-pressed="false">Home and garden</button>
        <button class="cf" type="button" data-cat="Sport and outdoors" aria-pressed="false">Sport and outdoors</button>
        <button class="cf" type="button" data-cat="Kids and toys" aria-pressed="false">Kids and toys</button>
        <button class="cf" type="button" data-cat="Gifts" aria-pressed="false">Gifts</button>
        <button class="cf more" type="button" id="more-btn" aria-pressed="false" aria-expanded="false" aria-controls="mlist">
          <span>More</span>
          <svg class="chev" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true">
            <path d="M3.5 6 8 10.5 12.5 6"></path>
          </svg>
        </button>
      </div>
      <div class="mlist" id="mlist" role="group" aria-label="More categories">
        <button class="tap" type="button" data-sub="Leisure" aria-pressed="false">Leisure</button>
        <button class="tap" type="button" data-sub="Technology and Electrical" aria-pressed="false">Technology</button>
        <button class="tap" type="button" data-sub="Music, Books, Games and Movies" aria-pressed="false">Music and games</button>
        <button class="tap" type="button" data-sub="Travel" aria-pressed="false">Travel</button>
        <button class="tap" type="button" data-sub="General" aria-pressed="false">General</button>
      </div>
    </div>
    <div class="fbar">
      <button class="btn fbtn" type="button" id="filter-btn" aria-haspopup="dialog" aria-controls="filter">
        <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
          <path d="M2.5 6.25h8.25M15.25 6.25h2.25M2.5 13.75h2.25M9.25 13.75h8.25"></path>
          <circle cx="13" cy="6.25" r="2.25"></circle>
          <circle cx="7" cy="13.75" r="2.25"></circle>
        </svg>
        <span>Filter</span>
      </button>
      <p class="fnow" aria-live="polite">
        <span>Region</span>
        <b id="region-now">All regions</b>
      </p>
      <button class="lk lbl-r fclear" type="button" id="region-clear" hidden="">Clear</button>
    </div>
  </section>
  <section class="shop" id="shop" data-tone="light" aria-label="All gift cards">
    <div id="nores"></div>
    <div class="grid" id="grid">
      <article class="ltile wide fx in" data-in="" data-slug="ikea" style="--d:0.00s">
        <a class="art lart" href="gift-card.html?brand=ikea" tabindex="-1" aria-hidden="true">
          <div class="gc oxblood" role="img" aria-label="IKEA gift card, £100" data-code="CC101-GBP100">
            <svg class="logo" viewBox="0 37.5 120 45" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:120.0em;height:45.0em;top:54.0em">
              <path fill-rule="evenodd" d="M60.0104 82.5C25.1458 82.5 0 72.2917 0 60C0 47.7083 25.1615 37.5 60.0104 37.5C94.8542 37.5 120 47.7083 120 60C120 72.2917 94.875 82.5 60.0104 82.5ZM58.8385 50.9271H80.5885V55.9479C80.0521 55.7031 79.5312 55.7031 78.9948 55.7031H69.8385V58.099H78.6354V61.9115H69.8385V64.2917H78.9948C79.5312 64.2917 80.0521 64.2917 80.5885 64.0312V69.0677H58.8385C59.1094 68.5417 59.1094 68.0365 59.1094 67.5104V52.5C59.1094 51.974 59.1094 51.4688 58.8385 50.9271ZM21.9844 52.5V67.5052C21.9844 68.0312 21.9844 68.5365 22.2552 69.0625H10C10.2708 68.5365 10.2708 68.0312 10.2708 67.5052V52.5C10.2708 51.974 10.2708 51.4687 10 50.9427H22.2552C21.9844 51.4687 21.9844 51.974 21.9844 52.5ZM55.5625 67.5052C55.9583 68.0625 56.3854 68.5885 56.8906 69.0625H43.3594C43.3594 68.5365 42.8385 67.4687 42.2656 66.6302C41.6927 65.7917 38.5937 61.1927 38.5937 61.1927V67.5052C38.5937 68.0312 38.5938 68.5365 38.8646 69.0625H27.5937C27.8646 68.5365 27.8646 68.0312 27.8646 67.5052V52.5C27.8646 51.974 27.8646 51.4687 27.5937 50.9427H38.8646C38.5938 51.4687 38.5937 51.974 38.5937 52.5V59.0573C38.5937 59.0573 42.1927 54.474 43.0208 53.4063C43.6458 52.6042 44.4167 51.4635 44.4167 50.9427H56.1719C55.3646 51.4687 54.4687 52.4115 53.7344 53.2865L49.4323 58.4115C49.4323 58.4115 54.8437 66.474 55.5625 67.5052ZM104.006 52.5C103.816 51.974 103.541 51.4688 103.681 50.9427H88.6099C88.6799 51.4688 88.49 51.974 88.3002 52.5L82.9551 67.5052C82.7885 68.0757 82.5132 68.6054 82.1458 69.0625H91.0627C90.9928 68.5365 91.1826 68.0313 91.3524 67.5052C91.5223 66.9792 91.7121 66.474 91.7121 66.474L91.817 66.1927H98.3311L98.436 66.4531C98.6758 67.0677 98.8506 67.4844 98.8506 67.4844C99.0554 68.0104 99.2453 68.5156 99.1953 69.0417H110.5C110.118 68.589 109.831 68.0587 109.656 67.4844C107.783 62.4852 105.9 57.4904 104.006 52.5ZM93.1808 62.3594C93.9551 60.1719 94.6245 58.3386 94.6744 58.1615C94.8143 57.7761 94.9142 57.375 94.9841 56.974C95.0691 57.375 95.189 57.7761 95.3288 58.1615L96.9074 62.3594H93.1808Z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£100</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#E2BE84"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="ldet">
          <div class="lhead">
            <h3>
              <a href="gift-card.html?brand=ikea">IKEA</a>
            </h3>
            <div class="amts dark" role="group" aria-label="Amount" style="--n:2">
              <button class="amt" type="button" data-code="CC101-GBP100" aria-pressed="true">£100</button>
              <button class="amt" type="button" data-code="CC101-GBP250" aria-pressed="false">£250</button>
            </div>
          </div>
          <dl class="lfig">
            <hr>
            <div>
              <dt>Card value</dt>
              <dd class="rl end" data-k="value">
                <span>£100.00</span>
              </dd>
            </div>
            <hr>
            <div>
              <dt>You pay</dt>
              <dd class="rl end" data-k="pay">
                <span>£83.00</span>
              </dd>
            </div>
            <hr>
            <div>
              <dt>You save</dt>
              <dd class="rl end gold" data-k="save">
                <span>£17.00</span>
              </dd>
            </div>
          </dl>
          <button class="btn white" type="button" data-add="">Add to bag</button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="h-and-m" style="--d:0.08s">
        <a class="art" href="gift-card.html?brand=h-and-m" tabindex="-1" aria-hidden="true">
          <div class="gc bone" role="img" aria-label="H&amp;M gift card, £60" data-code="CC092-GBP60">
            <svg class="logo" viewBox="-0.000 4.084 24.000 15.833" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:120.0em;height:79.2em;top:36.9em">
              <path d="M16.866 4.565c.871-.429 1.303-.372 1.313.061.012.565-.071 1.313-.131 1.857-.323 2.947-.864 5.356-.906 8.383 1.424-3.686 2.619-6.248 4.156-9.403.488-1.004.799-.818 1.2-.996 1.563-.695 1.622-.268 1.417.581-.758 3.15-2.695 13.068-2.992 14.595-.086.442-.566.255-.691.082-.556-.769-1.183-.781-1.112-1.293.348-2.546 1.603-8.934 1.93-10.439-1.669 3.42-3.398 7.694-4.286 10.118-.189.515-.531.477-.745.1-.3-.529-.883-.799-.979-1.424-.306-1.987.348-5.776.439-8.172-.908 2.618-2.433 7.701-3.101 9.997-.276.95-1.193.795-.949-.131 1.015-3.854 3.201-10.67 4.148-13.121.222-.576.805-.556 1.289-.795Zm-5.535-.474c.276.067.254.393.085.838-.499 1.314-1.19 3.04-1.981 5.076.497-.057.767-.076.767-.076.713-.088.846.269.645.648-.16.303-.353.101-1.02 1.096-.376.561-.99.709-1.332.784-.821 2.175-1.702 4.602-2.557 7.188-.125.377-.489.295-.598.142-.402-.562-.698-.58-1.01-1.034-.037-.074-.11-.173-.066-.354.229-.936.837-2.859 1.762-5.392-1.165.253-2.426.524-2.947.645-.624 1.651-1.234 3.308-1.811 4.944-.358 1.015-1.29.819-.963-.141.521-1.528 1.096-3.115 1.673-4.654-.646-.069-.864-.525-1.225-.906-.139-.147-.443-.126-.592-.332-.267-.371-.241-.536.377-.714.806-.233 1.617-.449 2.432-.649 1.044-2.694 1.987-5.006 2.49-6.239.388-.951 1.387-.862 1.008.075-.772 1.906-1.563 3.885-2.344 5.893.963-.217 1.931-.409 2.904-.576.713-1.831 1.462-3.648 2.247-5.449.055-.126.215-.304.381-.332.525-.09 1.379-.552 1.675-.481ZM9.543 16.426c.082-.05.163-.111.244-.178-.062-.183-.123-.366-.183-.55-.061.078-.12.157-.179.237-.349.479-.142.65.118.491Zm.465-2.275c.433-.489-.423-.693-.226.054.011.042.025.092.04.146.063-.065.125-.132.186-.2Zm.45 1.473c.429-.372.838-.003.414.624a6.955 6.955 0 0 1-.307.424c.045.128.091.255.14.381.219.562-.357.703-.542.237a7.29 7.29 0 0 1-.05-.129c-.35.31-.754.505-1.186.37-.711-.221-.892-1.222-.228-1.993.266-.309.466-.524.634-.695-.041-.133-.081-.267-.118-.401-.087-.312-.164-.675.148-1.046.586-.695 1.945-.078 1.257.992-.165.258-.359.501-.561.748.07.221.14.441.212.661.061-.06.123-.117.187-.173Z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£60</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#6B1A29"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#C9A467"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=h-and-m">H&amp;M</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£8.40</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:3">
            <button class="amt" type="button" data-code="CC092-GBP15" aria-pressed="false">£15</button>
            <button class="amt" type="button" data-code="CC092-GBP25" aria-pressed="false">£25</button>
            <button class="amt" type="button" data-code="CC092-GBP60" aria-pressed="true">£60</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£51.60</span>
            </b>
          </button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="adidas" style="--d:0.16s">
        <a class="art" href="gift-card.html?brand=adidas" tabindex="-1" aria-hidden="true">
          <div class="gc black" role="img" aria-label="adidas gift card, £75" data-code="CC002-GBP75">
            <svg class="logo" viewBox="-0.000 3.948 24.000 16.104" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:119.2em;height:80.0em;top:36.5em">
              <path d="M11.936 17.952c0-.644.517-1.16 1.162-1.16.644 0 1.16.516 1.16 1.16a1.157 1.157 0 01-1.16 1.161 1.157 1.157 0 01-1.162-1.16m4.724 0c0-.645.517-1.162 1.161-1.162s1.161.517 1.161 1.161-.517 1.161-1.16 1.161a1.157 1.157 0 01-1.162-1.16m-10.95 0c0-.645.517-1.162 1.161-1.162s1.16.517 1.16 1.161-.516 1.161-1.16 1.161a1.157 1.157 0 01-1.161-1.16m-4.724 0c0-.645.517-1.162 1.161-1.162s1.161.517 1.161 1.161a1.157 1.157 0 01-1.161 1.161 1.157 1.157 0 01-1.16-1.16m9.55-2.052h-1.01v4.063h1.01v-4.063zM3.3 19.964h1.01v-4.063H3.3v.326a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1 0 1.168.938 2.099 2.1 2.099.445 0 .858-.135 1.2-.374v.286zm15.674 0h1.01v-4.063h-1.01v.326a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1a2.092 2.092 0 002.1 2.099c.445 0 .858-.135 1.2-.374v.286zm1.384-1.32c.032.82.732 1.4 1.9 1.4.955 0 1.742-.414 1.742-1.328 0-.636-.358-1.01-1.185-1.17l-.644-.126c-.414-.08-.7-.16-.7-.406 0-.27.278-.39.628-.39.51 0 .716.255.732.557h1.018c-.056-.795-.692-1.328-1.718-1.328-1.057 0-1.686.58-1.686 1.336 0 .922.748 1.073 1.392 1.193l.533.095c.382.072.549.183.549.406 0 .199-.191.397-.645.397-.66 0-.874-.342-.882-.636h-1.034zM8.024 14.517v1.71a2.087 2.087 0 00-1.2-.374c-1.162 0-2.1.938-2.1 2.1 0 1.168.938 2.099 2.1 2.099.444 0 .858-.135 1.2-.374v.286h1.01v-5.447h-1.01zm6.226 0v1.71a2.087 2.087 0 00-1.2-.374c-1.161 0-2.1.938-2.1 2.1a2.092 2.092 0 002.1 2.099c.445 0 .858-.135 1.2-.374v.286h1.01v-5.447h-1.01zm-11.626-1.2l.684 1.2h4.716l-1.869-3.229-3.53 2.028zm7.913 2.21v-1.01h3.713l-3.96-6.855L6.751 9.69l2.776 4.827v1.01h1.01zm5.217-1.01h4.723L14.37 3.948l-3.531 2.036 4.915 8.533z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£75</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#E2BE84"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=adidas">adidas</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£12.75</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:4">
            <button class="amt" type="button" data-code="CC002-GBP50" aria-pressed="false">£50</button>
            <button class="amt" type="button" data-code="CC002-GBP75" aria-pressed="true">£75</button>
            <button class="amt" type="button" data-code="CC002-GBP150" aria-pressed="false">£150</button>
            <button class="amt" type="button" data-code="CC002-GBP200" aria-pressed="false">£200</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£62.25</span>
            </b>
          </button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="amazon" style="--d:0.00s">
        <a class="art" href="gift-card.html?brand=amazon" tabindex="-1" aria-hidden="true">
          <div class="gc brass" role="img" aria-label="Amazon gift card, £40" data-code="CC007-GBP40">
            <svg class="logo" viewBox="-0.000 1.102 24.000 21.797" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:74.9em;height:68.0em;top:42.5em">
              <path d="M.045 18.02c.072-.116.187-.124.348-.022 3.636 2.11 7.594 3.166 11.87 3.166 2.852 0 5.668-.533 8.447-1.595l.315-.14c.138-.06.234-.1.293-.13.226-.088.39-.046.525.13.12.174.09.336-.12.48-.256.19-.6.41-1.006.654-1.244.743-2.64 1.316-4.185 1.726a17.617 17.617 0 01-10.951-.577 17.88 17.88 0 01-5.43-3.35c-.1-.074-.151-.15-.151-.22 0-.047.021-.09.051-.13zm6.565-6.218c0-1.005.247-1.863.743-2.577.495-.71 1.17-1.25 2.04-1.615.796-.335 1.756-.575 2.912-.72.39-.046 1.033-.103 1.92-.174v-.37c0-.93-.105-1.558-.3-1.875-.302-.43-.78-.65-1.44-.65h-.182c-.48.046-.896.196-1.246.46-.35.27-.575.63-.675 1.096-.06.3-.206.465-.435.51l-2.52-.315c-.248-.06-.372-.18-.372-.39 0-.046.007-.09.022-.15.247-1.29.855-2.25 1.82-2.88.976-.616 2.1-.975 3.39-1.05h.54c1.65 0 2.957.434 3.888 1.29.135.15.27.3.405.48.12.165.224.314.283.45.075.134.15.33.195.57.06.254.105.42.135.51.03.104.062.3.076.615.01.313.02.493.02.553v5.28c0 .376.06.72.165 1.036.105.313.21.54.315.674l.51.674c.09.136.136.256.136.36 0 .12-.06.226-.18.314-1.2 1.05-1.86 1.62-1.963 1.71-.165.135-.375.15-.63.045a6.062 6.062 0 01-.526-.496l-.31-.347a9.391 9.391 0 01-.317-.42l-.3-.435c-.81.886-1.603 1.44-2.4 1.665-.494.15-1.093.227-1.83.227-1.11 0-2.04-.343-2.76-1.034-.72-.69-1.08-1.665-1.08-2.94l-.05-.076zm3.753-.438c0 .566.14 1.02.425 1.364.285.34.675.512 1.155.512.045 0 .106-.007.195-.02.09-.016.134-.023.166-.023.614-.16 1.08-.553 1.424-1.178.165-.28.285-.58.36-.91.09-.32.12-.59.135-.8.015-.195.015-.54.015-1.005v-.54c-.84 0-1.484.06-1.92.18-1.275.36-1.92 1.17-1.92 2.43l-.035-.02zm9.162 7.027c.03-.06.075-.11.132-.17.362-.243.714-.41 1.05-.5a8.094 8.094 0 011.612-.24c.14-.012.28 0 .41.03.65.06 1.05.168 1.172.33.063.09.099.228.099.39v.15c0 .51-.149 1.11-.424 1.8-.278.69-.664 1.248-1.156 1.68-.073.06-.14.09-.197.09-.03 0-.06 0-.09-.012-.09-.044-.107-.12-.064-.24.54-1.26.806-2.143.806-2.64 0-.15-.03-.27-.087-.344-.145-.166-.55-.257-1.224-.257-.243 0-.533.016-.87.046-.363.045-.7.09-1 .135-.09 0-.148-.014-.18-.044-.03-.03-.036-.047-.02-.077 0-.017.006-.03.02-.063v-.06z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£40</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#101010"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=amazon">Amazon</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£5.20</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:5">
            <button class="amt" type="button" data-code="CC007-GBP40" aria-pressed="true">£40</button>
            <button class="amt" type="button" data-code="CC007-GBP75" aria-pressed="false">£75</button>
            <button class="amt" type="button" data-code="CC007-GBP90" aria-pressed="false">£90</button>
            <button class="amt" type="button" data-code="CC007-GBP130" aria-pressed="false">£130</button>
            <button class="amt" type="button" data-code="CC007-GBP200" aria-pressed="false">£200</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£34.80</span>
            </b>
          </button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="starbucks" style="--d:0.08s">
        <a class="art" href="gift-card.html?brand=starbucks" tabindex="-1" aria-hidden="true">
          <div class="gc oxblood" role="img" aria-label="Starbucks gift card, £50" data-code="CC206-GBP50">
            <svg class="logo" viewBox="0.000 0.090 24.000 23.820" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:68.5em;height:68.0em;top:42.5em">
              <path d="M13.2072 5.2801c-.1052-.0188-.6126-.104-1.2072-.104s-1.102.0848-1.2072.104c-.0605.0108-.0837-.0484-.0377-.0828.0417-.0308 1.2445-.9463 1.2445-.9463l1.244.9463c.0469.0344.024.0936-.0364.0828zm-2.0783 5.9446s-.0636.0228-.0804.0788c.252.1937.4257.6343.9515.6343s.6995-.4406.9511-.6343c-.0164-.0564-.08-.0788-.08-.0788s-.3293.0776-.8711.0776c-.5418 0-.8711-.0776-.8711-.0776zM12 10.4832c-.146 0-.178-.0552-.2777-.0548-.0948.0004-.2789.076-.319.1453a.1542.1542 0 00.0413.0948c.2129.032.309.1505.5558.1505.2469 0 .3425-.1185.5558-.1505a.1579.1579 0 00.0412-.0948c-.0396-.0692-.224-.1445-.3193-.1453-.1-.0008-.1324.0548-.2781.0548zm11.9868 2.27a11.964 11.964 0 01-.076.8528c-1.359.2249-1.8447-.986-3.2368-.9252.0832.2954.1508.5963.2029.9036 1.148-.0008 1.6105 1.0724 2.8878.9143-.0672.3281-.148.6519-.2413.9708-1.01.0992-1.3657-.9044-2.5345-.8767.0096.1664.0148.3345.0148.5041l-.0048.2805 2.2696.866a12.04 12.04 0 01-.3965.9479c-.6823-.0376-.9175-.9127-1.9555-.8431a9.0882 9.0882 0 01-.118.665c.9015-.0632 1.0955.7667 1.7414.834a12.2317 12.2317 0 01-.5302.8767c-.3826-.205-.7143-.8231-1.4398-.8612a8.6035 8.6035 0 00.195-.6994c-.6435 0-1.3794-.2509-1.9964-.8127.2-1.1388-1.5674-2.2984-1.5674-3.1324 0-.9059.4582-1.4073.4582-2.6285 0-.9063-.4402-1.8895-1.104-2.5614a2.2175 2.2175 0 00-.4114-.3309c.6098.7547 1.078 1.6494 1.078 2.6858 0 1.15-.535 1.757-.535 2.8186 0 1.0612 1.5526 1.9796 1.5526 3.074 0 .4305-.1377.851-.5914 1.677.697.6962 1.605 1.076 2.1908 1.076.19 0 .292-.058.3601-.2073a9.0925 9.0925 0 00.1665-.391c.631.0245.9199.5979 1.2692.8268-.1916.2573-.393.5057-.6038.7462-.234-.2593-.5486-.6954-1.0092-.8167a9.2087 9.2087 0 01-.2613.473c.3966.108.6679.5082.878.7715a12.1305 12.1305 0 01-.7075.6754c-.1532-.2384-.3917-.541-.659-.7042a8.3639 8.3639 0 01-.3077.391c.2272.154.4277.4313.5586.6574-.2833.2272-.5763.443-.8796.6446-.1496-1.2192-1.8138-2.0548-1.3653-3.4693-.1472.2493-.3229.561-.3229.9364 0 1.024 1.0908 1.8366 1.1776 2.8542-.226.1353-.4573.2625-.693.383-.0392-1.1185-1.194-2.3425-1.194-3.2604 0-1.0248 1.342-2.054 1.342-3.2636 0-1.2105-1.5485-2.0484-1.5485-3.1112 0-1.062.6586-1.673.6586-3.0343 0-.9972-.4738-2.0063-1.2056-2.651-.1297-.1144-.2573-.2052-.4106-.2849.6903.828 1.0904 1.579 1.0904 2.7186 0 1.2801-.7546 1.9908-.7546 3.244 0 1.2537 1.5197 1.9507 1.5197 3.1192 0 1.1684-1.4145 2.1532-1.4145 3.3536 0 1.092 1.2468 2.182 1.2653 3.4777a11.7704 11.7704 0 01-.8327.3257c.1584-1.3089-1.245-2.659-1.245-3.727 0-1.1676 1.4674-2.1712 1.4674-3.43 0-1.2597-1.4917-1.8451-1.4917-3.138 0-1.292.9151-2.0075.9151-3.4352 0-1.1129-.5494-2.1136-1.352-2.7338l-.0509-.0385c-.0756-.056-.138.0116-.0844.078.5682.7095.8719 1.427.8719 2.4894 0 1.306-1.0512 2.3673-1.0512 3.6325 0 1.4934 1.4117 1.9203 1.4117 3.1456 0 1.2248-1.5137 2.2048-1.5137 3.5053 0 1.206 1.4325 2.5445 1.1868 3.9366a11.6645 11.6645 0 01-.8743.192c.2689-1.7334-1.1364-2.9782-1.1364-4.1122 0-1.2277 1.5677-2.322 1.5677-3.5217 0-1.1316-1.1252-1.5014-1.2732-2.659-.0204-.158-.1473-.2753-.3221-.2461-.2285.0416-.5214.192-.9816.192-.4602 0-.753-.1508-.982-.192-.1744-.0288-.3013.0884-.3217.246-.1476 1.1577-1.2736 1.527-1.2736 2.659 0 1.1997 1.5681 2.2937 1.5681 3.5218 0 1.134-1.4053 2.3788-1.1368 4.1123a12.1233 12.1233 0 01-.8743-.1921c-.2457-1.3921 1.1872-2.7306 1.1872-3.9366 0-1.3005-1.5141-2.2805-1.5141-3.5053 0-1.2253 1.412-1.6522 1.412-3.1456 0-1.2652-1.0515-2.326-1.0515-3.6325 0-1.062.3037-1.7795.8723-2.4893.0532-.0665-.0088-.134-.0848-.078l-.0504.0384c-.802.6186-1.351 1.6193-1.351 2.7322 0 1.4277.9152 2.1431.9152 3.4352 0 1.2925-1.4917 1.878-1.4917 3.138 0 1.2588 1.4673 2.2624 1.4673 3.43 0 1.0684-1.4033 2.4181-1.2445 3.727a11.8995 11.8995 0 01-.833-.3257c.0188-1.2957 1.2648-2.3861 1.2648-3.4777 0-1.2004-1.4137-2.1852-1.4137-3.3536 0-1.1685 1.519-1.8655 1.519-3.1192 0-1.2532-.7543-1.9639-.7543-3.244 0-1.1396.3997-1.8907 1.09-2.7186-.1537.0797-.281.1705-.4102.285-.7318.6446-1.2052 1.6537-1.2052 2.651 0 1.3612.6586 1.9722.6586 3.0342 0 1.0628-1.5485 1.9007-1.5485 3.1112 0 1.2096 1.342 2.2392 1.342 3.2636 0 .9183-1.1556 2.1423-1.1944 3.2604a11.8754 11.8754 0 01-.693-.383c.0872-1.0176 1.1776-1.8303 1.1776-2.8542 0-.3754-.1753-.687-.323-.9364.4486 1.4145-1.2156 2.25-1.3652 3.4693a12.1204 12.1204 0 01-.8796-.6446c.1305-.2257.331-.5034.5586-.6575a7.9134 7.9134 0 01-.3077-.391c-.2677.1633-.5066.4659-.6594.7043a12.2459 12.2459 0 01-.707-.6754c.21-.2633.4813-.6635.8779-.7715a9.0433 9.0433 0 01-.2613-.473c-.4606.1213-.7755.5574-1.0092.8167a12.141 12.141 0 01-.6038-.7462c.3493-.229.6382-.8027 1.2688-.8267.0529.1312.1085.2617.1669.3909.068.1493.1705.2073.3601.2073.5858 0 1.4934-.3798 2.1908-1.076-.4537-.826-.5914-1.2465-.5914-1.677 0-1.094 1.5526-2.0124 1.5526-3.074 0-1.0615-.535-1.6686-.535-2.8186 0-1.0364.4682-1.9311 1.078-2.6858a2.2175 2.2175 0 00-.4114.331c-.6638.6722-1.104 1.655-1.104 2.5613 0 1.2212.4586 1.7226.4586 2.6285 0 .834-1.7679 1.9936-1.5678 3.1324-.617.5618-1.3529.8127-1.9967.8127a9.305 9.305 0 00.1949.6994c-.7251.0385-1.0568.6567-1.4398.8612a12.0872 12.0872 0 01-.5302-.8768c.6455-.0672.84-.897 1.7419-.8339a9.1275 9.1275 0 01-.1185-.665c-1.038-.0696-1.2732.8059-1.9555.8431a12.04 12.04 0 01-.3965-.948l2.27-.8659-.0048-.2805c0-.1696.0052-.3377.0144-.5041-1.1688-.0273-1.5246.976-2.5345.8767a12.106 12.106 0 01-.241-.9708c1.2766.158 1.7395-.9151 2.888-.9143a8.7482 8.7482 0 01.2024-.9036c-1.392-.0604-1.8779 1.1505-3.2364.9252a11.7352 11.7352 0 01-.076-.8527c1.5794.1764 2.1716-1.122 3.6097-.9632a8.4303 8.4303 0 01.471-.9963c-1.803-.317-2.4153 1.1908-4.0935.9591C.1813 5.2805 5.4844.0898 12 .0898S23.8187 5.2805 24 11.753c-1.6786.2317-2.2908-1.2757-4.0935-.9591.1773.32.335.6526.471.9963 1.4373-.1592 2.0295 1.1396 3.6093.9632zm-17.147-5.035c-.884-.3613-1.954-.278-2.868.309-.1416-.8504-.603-1.6058-1.26-2.0616-.0908-.0628-.1853-.0032-.1769.102.1389 1.7967-.9115 3.3569-2.2032 4.7282 1.3313.4001 2.4645-1.3141 4.1912-.7159a9.0364 9.0364 0 012.3168-2.3617zM12 6.6314c-1.1144 0-2.048.6303-2.2924 1.4446-.0188.0624.0068.1028.0788.0704.2005-.09.4285-.1333.6762-.1333.4546 0 .8551.1669 1.092.4574.1049.3457.1137.8463-.0048 1.132-.1872-.042-.2545-.1868-.4373-.1868-.1829 0-.3245.1284-.6347.1284-.3097 0-.346-.1465-.5498-.1465-.2396 0-.2837.247-.2837.5254 0 1.2417 1.1413 2.9503 2.3553 2.9503 1.2136 0 2.3549-1.7086 2.3549-2.9503 0-.2785-.0573-.517-.3077-.5494-.1249.09-.2397.1705-.5254.1705-.3102 0-.3958-.1284-.5783-.1284-.2204 0-.1984.465-.4601.491-.1745-.4194-.1829-.9572-.038-1.4362.2373-.2905.6374-.4574 1.092-.4574.2477 0 .4773.0437.6758.1333.0724.0324.0976-.0084.0788-.0704-.244-.8143-1.1772-1.4446-2.2916-1.4446zm1.7743 1.7815c-.2673 0-.5807.082-.7775.3013-.0204.0596-.0204.1484.0084.2077.4845-.166.9119-.1725 1.1184.0584.11-.1.1452-.19.1452-.2945 0-.1613-.164-.273-.4945-.273zm-3.8979.5674c.2337-.234.7263-.224 1.238-.0352.0225-.2545-.4333-.5326-.8887-.5326-.3309 0-.4945.1116-.4945.2733 0 .1044.0352.1949.1452.2945zm7.6804-4.2031c-.8799.0628-1.6442.3649-2.2624.8683.2625-.7443.5958-1.3953 1.0184-2.0264-1.1204.1189-2.0572.5286-2.7406 1.2289l-.535-1.4025 1.1876-1.0488-1.5902-.1125L12 .8053l-.635 1.479-1.5902.1124 1.1876 1.0488-.5346 1.4025c-.6838-.7003-1.6206-1.11-2.7402-1.2289.4218.6315.7551 1.2825 1.0176 2.0264-.6178-.5038-1.3821-.806-2.262-.8683.5278.6786.9955 1.402 1.342 2.18.0393.0876.1233.1164.2141.0712 1.2053-.599 2.5634-.936 4.0003-.936 1.437 0 2.7946.3374 4.0007.936.0908.0452.1748.0164.2136-.0712.347-.778.8147-1.5014 1.343-2.18zm1.9211 5.3035c1.7259-.5982 2.8595 1.1156 4.1908.7159-1.2917-1.3713-2.3417-2.9315-2.2028-4.7282.0084-.1052-.0865-.1652-.1769-.102-.6574.4558-1.1188 1.2112-1.26 2.0615-.9144-.587-1.984-.6706-2.868-.3089a9.0431 9.0431 0 012.317 2.3617z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£50</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#E2BE84"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=starbucks">Starbucks</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£6.50</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:4">
            <button class="amt" type="button" data-code="CC206-GBP10" aria-pressed="false">£10</button>
            <button class="amt" type="button" data-code="CC206-GBP20" aria-pressed="false">£20</button>
            <button class="amt" type="button" data-code="CC206-GBP25" aria-pressed="false">£25</button>
            <button class="amt" type="button" data-code="CC206-GBP50" aria-pressed="true">£50</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£43.50</span>
            </b>
          </button>
        </div>
      </article>
      <aside class="sellt fx in" data-in="" style="--d:0.16s" aria-labelledby="sell-t">
        <div class="t">
          <h2 class="h4" id="sell-t">We buy gift cards too</h2>
          <p class="b-l bal">Fill in one form and we email you an offer. Say yes to it, or say no and keep the card.</p>
        </div>
        <a class="btn white" href="sell.html">Sell a gift card</a>
      </aside>
      <article class="ltile wide fx in" data-in="" data-slug="uber-eats" style="--d:0.00s">
        <a class="art lart" href="gift-card.html?brand=uber-eats" tabindex="-1" aria-hidden="true">
          <div class="gc brass" role="img" aria-label="Uber Eats gift card, $100" data-code="CC232-USD100">
            <svg class="logo" viewBox="0.000 2.865 24.000 18.271" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:89.3em;height:68.0em;top:42.5em">
              <path d="M0 2.8645v4.9972c0 1.8834 1.3315 3.1297 3.0835 3.1297a2.9652 2.9652 0 0 0 2.1502-.876v.7425H6.445V2.8645H5.223v4.9339c0 1.2642-.8696 2.1198-1.9954 2.122-1.1386-.0023-1.997-.834-1.997-2.122V2.8645zm7.3625 0v7.9934h1.163v-.7318a2.9915 2.9915 0 0 0 2.1177.876c1.714.048 3.1295-1.3283 3.1295-3.0429s-1.4155-3.091-3.1295-3.0429a2.9674 2.9674 0 0 0-2.107.876V2.8645zm9.8857 2.0561c-1.6752-.0074-3.0369 1.3492-3.0356 3.0245 0 1.7366 1.3732 3.0373 3.1537 3.0373a3.123 3.123 0 0 0 2.5578-1.2438l-.8495-.6177a2.0498 2.0498 0 0 1-1.7083.8585c-.9763.0126-1.8147-.6915-1.971-1.6553h4.818v-.379c0-1.734-1.254-3.0238-2.9638-3.0245zm6.1632.0667a1.5943 1.5943 0 0 0-1.376.7657v-.7186h-1.163v5.8235h1.1741V7.5465c0-.9023.5581-1.4847 1.3268-1.4847h.4949V4.9886c-.1576.0013-.3186-.0009-.4568-.0013zm-6.2034.944a1.844 1.844 0 0 1 1.8337 1.486H15.424a1.844 1.844 0 0 1 1.784-1.486zm-6.6589.0056c1.1223-.0084 2.0365.8992 2.0364 2.0215-.0026 1.1203-.914 2.0258-2.0343 2.021a2.0151 2.0151 0 0 1-1.4159-.5987A2.0152 2.0152 0 0 1 8.55 7.9592a2.0152 2.0152 0 0 1 .5838-1.422 2.0152 2.0152 0 0 1 1.4153-.6003zM0 12.9864v7.9716h5.7222v-1.3666H1.5458v-1.971h4.0647v-1.314H1.5458v-1.9556h4.1764v-1.3644zm14.5608.4097v1.6861h-1.1519v1.338h1.1545v3.143c0 .7927.5712 1.4209 1.6005 1.4209h1.6425L17.8 19.646h-1.1412c-.3482 0-.5714-.1509-.5714-.464v-2.7683H17.8v-1.3316h-1.7062v-1.686zm-5.2974 1.5275c-1.7348-.0103-3.141 1.4035-3.1214 3.1382.0196 1.7346 1.4575 3.1163 3.1915 3.0668a2.9915 2.9915 0 0 0 1.912-.6655v.532h1.5175v-5.9129h-1.509v.5257a3.0047 3.0047 0 0 0-1.9205-.6835c-.0244-.0007-.0492-.0006-.0701-.0008zm11.771.0077c-1.5855 0-2.7002.6437-2.7002 1.8854 0 .8607.6132 1.4213 1.936 1.695l1.4478.3286c.5694.1095.7224.2585.7224.4906 0 .3701-.438.6022-1.1279.6022-.876 0-1.3774-.1907-1.5723-.8477h-1.533c.219 1.2307 1.1563 2.05 3.0484 2.05h.0022c1.752 0 2.7422-.819 2.7422-1.9534 0-.8059-.5847-1.4084-1.8089-1.6668l-1.2943-.2605c-.7511-.1358-.988-.2738-.988-.5454 0-.357.3616-.5757 1.0295-.5757.7227 0 1.2527.1925 1.406.8473h1.5175c-.0854-1.2286-.9899-2.0497-2.8273-2.0497zM9.467 16.1815c1.0092.0096 1.8188.8369 1.8067 1.8461.0014 1.0046-.8198 1.816-1.8243 1.8025-1.0075-.0048-1.8203-.8256-1.8155-1.833.0048-1.0076.8255-1.8204 1.833-1.8156z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">$100</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#101010"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="ldet">
          <div class="lhead">
            <h3>
              <a href="gift-card.html?brand=uber-eats">Uber Eats</a>
            </h3>
            <div class="amts dark" role="group" aria-label="Amount" style="--n:2">
              <button class="amt" type="button" data-code="CC232-USD50" aria-pressed="false">$50</button>
              <button class="amt" type="button" data-code="CC232-USD100" aria-pressed="true">$100</button>
            </div>
          </div>
          <dl class="lfig">
            <hr>
            <div>
              <dt>Card value</dt>
              <dd class="rl end" data-k="value">
                <span>$100.00</span>
              </dd>
            </div>
            <hr>
            <div>
              <dt>You pay</dt>
              <dd class="rl end" data-k="pay">
                <span>£68.73</span>
              </dd>
            </div>
            <hr>
            <div>
              <dt>You save</dt>
              <dd class="rl end gold" data-k="save">
                <span>£10.27</span>
              </dd>
            </div>
          </dl>
          <button class="btn white" type="button" data-add="">Add to bag</button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="itunes" style="--d:0.08s">
        <a class="art" href="gift-card.html?brand=itunes" tabindex="-1" aria-hidden="true">
          <div class="gc oxblood" role="img" aria-label="iTunes gift card, £80" data-code="CC103-GBP80">
            <svg class="logo" viewBox="0.048 -0.001 23.903 24.000" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:67.7em;height:68.0em;top:42.5em">
              <path d="M11.977 23.999c-2.483 0-4.898-.777-6.954-2.262a11.928 11.928 0 01-4.814-7.806A11.954 11.954 0 012.3 4.994 11.85 11.85 0 0110.08.159a11.831 11.831 0 018.896 2.104 11.933 11.933 0 014.815 7.807 11.958 11.958 0 01-2.091 8.937 11.855 11.855 0 01-7.78 4.835 12.17 12.17 0 01-1.943.157zm-6.474-2.926a11.022 11.022 0 008.284 1.96 11.044 11.044 0 007.246-4.504c3.583-5.003 2.445-12.003-2.538-15.603a11.022 11.022 0 00-8.284-1.96A11.046 11.046 0 002.966 5.47C-.618 10.474.521 17.473 5.503 21.073zm10.606-3.552a2.08 2.08 0 001.458-1.468l.062-.216.008-5.786c.006-4.334 0-5.814-.024-5.895a.535.535 0 00-.118-.214.514.514 0 00-.276-.073c-.073 0-.325.035-.56.078-1.041.19-7.176 1.411-7.281 1.45a.786.786 0 00-.399.354l-.065.128s-.031 9.07-.078 9.172a.7.7 0 01-.376.35 9.425 9.425 0 01-.609.137c-1.231.245-1.688.421-2.075.801-.22.216-.382.51-.453.82-.067.294-.045.736.051 1.005.1.281.262.521.473.71.192.148.419.258.674.324.563.144 1.618-.016 2.158-.328a2.36 2.36 0 00.667-.629c.06-.089.15-.268.2-.399.176-.456.181-8.581.204-8.683a.44.44 0 01.32-.344c.147-.04 6.055-1.207 6.222-1.23.146-.02.284.027.36.12a.29.29 0 01.109.096c.048.07.051.213.058 2.785.008 2.96.012 2.892-.149 3.079-.117.136-.263.189-.864.31-.914.188-1.226.276-1.576.447-.437.213-.679.446-.867.835a1.58 1.58 0 00-.182.754c.001.49.169.871.55 1.245.035.034.069.066.104.097.192.148.387.238.633.294.37.082 1.124.025 1.641-.126z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">£80</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#E2BE84"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=itunes">iTunes</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£11.20</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:4">
            <button class="amt" type="button" data-code="CC103-GBP20" aria-pressed="false">£20</button>
            <button class="amt" type="button" data-code="CC103-GBP50" aria-pressed="false">£50</button>
            <button class="amt" type="button" data-code="CC103-GBP80" aria-pressed="true">£80</button>
            <button class="amt" type="button" data-code="CC103-GBP150" aria-pressed="false">£150</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£68.80</span>
            </b>
          </button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="nike" style="--d:0.16s">
        <a class="art" href="gift-card.html?brand=nike" tabindex="-1" aria-hidden="true">
          <div class="gc bone" role="img" aria-label="Nike gift card, €100" data-code="CC157-EUR100">
            <svg class="logo" viewBox="0.000 7.800 24.000 8.401" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:120.0em;height:42.0em;top:55.5em">
              <path d="M24 7.8L6.442 15.276c-1.456.616-2.679.925-3.668.925-1.12 0-1.933-.392-2.437-1.177-.317-.504-.41-1.143-.28-1.918.13-.775.476-1.6 1.036-2.478.467-.71 1.232-1.643 2.297-2.8a6.122 6.122 0 00-.784 1.848c-.28 1.195-.028 2.072.756 2.632.373.261.886.392 1.54.392.522 0 1.11-.084 1.764-.252L24 7.8z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">€100</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#6B1A29"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#C9A467"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=nike">Nike</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£9.45</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:3">
            <button class="amt" type="button" data-code="CC157-EUR25" aria-pressed="false">€25</button>
            <button class="amt" type="button" data-code="CC157-EUR50" aria-pressed="false">€50</button>
            <button class="amt" type="button" data-code="CC157-EUR100" aria-pressed="true">€100</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£76.42</span>
            </b>
          </button>
        </div>
      </article>
      <article class="scard fx in" data-in="" data-slug="argos" style="--d:0.00s">
        <a class="art" href="gift-card.html?brand=argos" tabindex="-1" aria-hidden="true">
          <div class="gc black" role="img" aria-label="Argos gift card, €50" data-code="CC012-EUR50">
            <svg class="logo" viewBox="0.000 1.738 24.000 20.524" preserveAspectRatio="xMinYMid meet" aria-hidden="true" style="width:79.5em;height:68.0em;top:42.5em">
              <path d="M0 1.738v20.524h24V1.738zm5.93 5.546c.178 0 .434 0 .638.026.23 0 .307.077.333.281.051.792.23 4.217.256 4.907 0 .18-.103.23-.23.23H6.21c-.179 0-.256-.102-.256-.23 0-.255-.026-.92-.026-.92H3.987c-.204.358-.434.767-.537.946-.076.153-.178.179-.306.179h-.818c-.18 0-.23-.128-.153-.281C3.272 10.428 4.677 8.255 5.29 7.54c.178-.23.383-.23.638-.256zM5.831 8.48a.095.095 0 0 0-.03.032c-.46.562-1.048 1.483-1.38 2.122h1.507S5.88 9.15 5.853 8.51c0 0 0-.043-.021-.032zm14.666.237c.614 0 1.125.28 1.355.664.102.154.076.255-.077.332a3.512 3.512 0 0 1-.434.205c-.128.025-.23.025-.333-.102-.434-.512-1.047-.333-1.073-.051-.026.255.256.357.639.46.588.178 1.252.485 1.048 1.277-.205.818-.997 1.227-1.917 1.227-.588 0-1.253-.178-1.508-.792-.051-.128-.026-.23.077-.28.153-.103.307-.18.46-.231.128-.026.23 0 .306.102.18.256.384.384.716.384.307 0 .639-.129.613-.41-.025-.255-.408-.357-.613-.409-.383-.102-1.176-.28-1.176-.92 0-.792.741-1.38 1.917-1.456zm-3.834.076c1.227 0 1.79.818 1.534 1.994-.23 1.176-1.15 1.993-2.377 1.993-1.227 0-1.789-.817-1.533-1.993.255-1.176 1.15-1.994 2.376-1.994zm-4.421.026c.562 0 .869.332.945.46 0 .025.026.025.026 0 .025-.077.051-.128.051-.153.026-.128.128-.23.307-.23h.51c.154 0 .282.102.231.306a96.306 96.306 0 0 1-.741 3.067c-.384 1.482-1.15 2.224-2.3 2.224-.46 0-1.227-.128-1.56-.664-.076-.103-.102-.205.077-.333.154-.102.332-.153.486-.205.153-.05.204-.05.357.052a.906.906 0 0 0 .563.179c.409 0 .946-.23 1.201-1.1.026-.05 0-.05-.025-.025-.18.23-.563.383-.997.383-.537-.025-.869-.204-1.074-.536-.23-.358-.204-.997-.025-1.56.28-.894.971-1.865 1.968-1.865zm-3.86.026h.614c.127 0 .179.101.153.204-.025.102-.051.179-.051.204 0 .026.025.026.025.026.46-.41 1.049-.409 1.688-.409.102 0 .153.102.076.179-.23.23-.358.409-.511.639-.102.153-.18.204-.358.204-.409.026-.613.102-.767.205-.153.102-.307.434-.383.818a48.306 48.306 0 0 1-.332 1.61.224.224 0 0 1-.23.179h-.742c-.102 0-.178-.077-.153-.18.128-.715.64-3.117.716-3.475.026-.154.128-.204.256-.204zm8.205.792c-.69 0-.971.562-1.15 1.15-.154.588-.23 1.15.46 1.15.69 0 .97-.562 1.15-1.15.179-.588.23-1.15-.46-1.15zm-4.217.025c-.512-.025-.87.384-1.1 1.15-.127.41-.153 1.023.384 1.1.537.025.895-.358 1.099-1.1.128-.485.256-1.124-.383-1.15zM2.338 13.958a.32.32 0 0 1 .09.023c3.68 1.508 6.058 2.07 9.406 2.07 3.348 0 5.725-.562 9.43-2.07.256-.102.41.153.155.306-1.457.92-4.805 2.812-9.585 2.812-4.78 0-8.153-1.892-9.56-2.812-.223-.134-.133-.346.064-.329z"></path>
            </svg>
            <span class="tag">Gift card</span>
            <span class="val">€50</span>
            <svg class="mark" viewBox="0 0 72 48" aria-hidden="true">
              <path d="M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z" fill="#E2BE84"></path>
              <path d="M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z" fill="#FFFFFF"></path>
            </svg>
          </div>
        </a>
        <div class="det">
          <div class="nm">
            <h3>
              <a href="gift-card.html?brand=argos">Argos</a>
            </h3>
            <p class="sv">You save <span class="rl end" data-k="save">
                <span>£6.01</span>
              </span>
            </p>
          </div>
          <div class="amts" role="group" aria-label="Amount" style="--n:3">
            <button class="amt" type="button" data-code="CC012-EUR10" aria-pressed="false">€10</button>
            <button class="amt" type="button" data-code="CC012-EUR20" aria-pressed="false">€20</button>
            <button class="amt" type="button" data-code="CC012-EUR50" aria-pressed="true">€50</button>
          </div>
          <button class="addb" type="button" data-add="">
            <span>Add to bag</span>
            <b class="rl end" data-k="pay">
              <span>£36.92</span>
            </b>
          </button>
        </div>
      </article>
    </div>
    <nav class="pager" id="pager" aria-label="Pages">
      <div class="pages">
        <button class="pn tap" type="button" data-page="0" aria-current="page" aria-label="Page 1 of 27">1</button>
        <button class="pn tap" type="button" data-page="1" aria-label="Page 2 of 27">2</button>
        <button class="pn tap" type="button" data-page="2" aria-label="Page 3 of 27">3</button>
        <button class="pn tap" type="button" data-page="3" aria-label="Page 4 of 27">4</button>
        <button class="pn tap" type="button" data-page="4" aria-label="Page 5 of 27">5</button>
        <span class="pgap" aria-hidden="true">…</span>
        <button class="pn tap" type="button" data-page="26" aria-label="Page 27 of 27">27</button>
      </div>
      <div class="pmove">
        <button class="btn" type="button" data-page="1">Next page</button>
      </div>
    </nav>
  </section>
</div>
<div class="pop fdr" id="filter" role="dialog" aria-modal="true" aria-labelledby="filter-t">
  <div class="card">
    <div class="top">
      <h2 class="h4" id="filter-t">Filter</h2>
    </div>
    <div class="fbody">
      <fieldset id="f-region">
        <legend>Region</legend>
        <p class="b-s muted">The currency on the card sets its region. Pick one or several.</p>
        <div class="frows">
          <label class="tick fo">
            <input type="checkbox" name="region" value="">
            <i aria-hidden="true"></i>
            <span>All regions</span>
          </label>
          <label class="tick fo">
            <input type="checkbox" name="region" value="GBP">
            <i aria-hidden="true"></i>
            <span>United Kingdom</span>
            <em>GBP £</em>
          </label>
          <label class="tick fo">
            <input type="checkbox" name="region" value="EUR">
            <i aria-hidden="true"></i>
            <span>Eurozone</span>
            <em>EUR €</em>
          </label>
          <label class="tick fo">
            <input type="checkbox" name="region" value="USD">
            <i aria-hidden="true"></i>
            <span>United States</span>
            <em>USD $</em>
          </label>
          <label class="tick fo">
            <input type="checkbox" name="region" value="AUD">
            <i aria-hidden="true"></i>
            <span>Australia</span>
            <em>AUD A$</em>
          </label>
          <label class="tick fo">
            <input type="checkbox" name="region" value="CAD">
            <i aria-hidden="true"></i>
            <span>Canada</span>
            <em>CAD C$</em>
          </label>
        </div>
      </fieldset>
      <fieldset id="f-cat">
        <legend>Category</legend>
        <div class="fcols">
          <label class="tick fo one">
            <input type="radio" name="category" value="All">
            <i aria-hidden="true"></i>
            <span>All</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Fashion">
            <i aria-hidden="true"></i>
            <span>Fashion</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Health and beauty">
            <i aria-hidden="true"></i>
            <span>Health and beauty</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Restaurants and bars">
            <i aria-hidden="true"></i>
            <span>Restaurants and bars</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Food and drink">
            <i aria-hidden="true"></i>
            <span>Food and drink</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Home and garden">
            <i aria-hidden="true"></i>
            <span>Home and garden</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Sport and outdoors">
            <i aria-hidden="true"></i>
            <span>Sport and outdoors</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Kids and toys">
            <i aria-hidden="true"></i>
            <span>Kids and toys</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="Gifts">
            <i aria-hidden="true"></i>
            <span>Gifts</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="More/Leisure">
            <i aria-hidden="true"></i>
            <span>Leisure</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="More/Technology and Electrical">
            <i aria-hidden="true"></i>
            <span>Technology</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="More/Music, Books, Games and Movies">
            <i aria-hidden="true"></i>
            <span>Music and games</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="More/Travel">
            <i aria-hidden="true"></i>
            <span>Travel</span>
          </label>
          <label class="tick fo one">
            <input type="radio" name="category" value="More/General">
            <i aria-hidden="true"></i>
            <span>General</span>
          </label>
        </div>
      </fieldset>
    </div>
    <div class="ffoot">
      <button class="btn light" type="button" id="filter-clear">Clear all</button>
      <button class="btn" type="button" id="filter-show" data-close="">Show gift cards</button>
    </div>
    <button class="x" type="button" data-close="" aria-label="Close">
      <svg viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
        <path d="M6.5 6.5l13 13M19.5 6.5l-13 13"></path>
      </svg>
    </button>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
