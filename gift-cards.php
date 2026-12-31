<?php include 'includes/header.php'; ?>

  <section class="shero" id="hero" data-tone="pic" aria-labelledby="page-t">
    <div class="pic"><div class="par" data-par=".04"><img class="cover ldimg" src="assets/site-assest/img/gift-cards-hero.webp" width="2560" height="853" alt="A woman walking past rails of dark coats in a shop with oxblood walls"></div></div>
    <div class="copy" id="hero-copy" data-hero-words>
      <h1 class="h1" id="page-t"><span class="ln" style="--d:.2s"><span>The gift cards</span></span></h1>
      <p class="b-l fx bal" style="--d:.45s">Pick an amount and you see what you pay. The card still spends in full at the till.</p>
    </div>
  </section>

  <section class="find" data-tone="light" aria-label="Find a gift card">
    <form class="search" id="search" role="search" data-in>
      <label class="hd" for="q">Which shop are you going to?</label>
      <input id="q" type="search" name="q" placeholder="Which shop are you going to?" autocomplete="off" spellcheck="false" class="fx">
      <button type="submit" aria-label="Search" class="fx" style="--d:.1s"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.75"/><path d="m12.75 12.75 4.5 4.5"/></svg></button>
    </form>
    <div class="cats-wrap">
      <div class="crow" id="crow" role="group" aria-label="Categories"></div>
      <div class="mlist" id="mlist" role="group" aria-label="More categories"></div>
    </div>
    <div class="fbar">
      <button class="btn fbtn" type="button" id="filter-btn" aria-haspopup="dialog" aria-controls="filter"></button>
      <p class="fnow" aria-live="polite"><span>Region</span> <b id="region-now">All regions</b></p>
      <button class="lk lbl-r fclear" type="button" id="region-clear" hidden>Clear</button>
    </div>
  </section>

  <!-- Cards start -->
  <section class="shop" id="shop" data-tone="light" aria-label="All gift cards">
    <div id="nores"></div>
    <div class="grid" id="grid"></div>
    <nav class="pager" id="pager" aria-label="Pages"></nav>
  </section>
  <!-- cardss end -->
<div class="pop fdr" id="filter" role="dialog" aria-modal="true" aria-labelledby="filter-t" aria-hidden="true">
  <div class="card">
    <div class="top"><h2 class="h4" id="filter-t">Filter</h2></div>
    <div class="fbody">
      <fieldset id="f-region"><legend>Region</legend><p class="b-s muted">The currency on the card sets its region. Pick one or several.</p><div class="frows"></div></fieldset>
      <fieldset id="f-cat"><legend>Category</legend><div class="fcols"></div></fieldset>
    </div>
    <div class="ffoot"><button class="btn light" type="button" id="filter-clear">Clear all</button><button class="btn" type="button" id="filter-show" data-close>Show gift cards</button></div>
    <button class="x" type="button" data-close aria-label="Close"></button>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<script>
        (function () {
        var C = window.CC, $ = C.$, $$ = C.$$, esc = C.esc, still = C.still;
        var mobile = function () { return innerWidth <= 760; };

        /* the categories as the homepage names them; More opens the catalogue's own groups under shorter names */
        var CATS = ['Fashion', 'Health and beauty', 'Restaurants and bars', 'Food and drink', 'Home and garden', 'Sport and outdoors', 'Kids and toys', 'Gifts'];
        var SUBS = [['Leisure', 'Leisure'], ['Technology', 'Technology and Electrical'], ['Music and games', 'Music, Books, Games and Movies'], ['Travel', 'Travel'], ['General', 'General']];
        var ALL = 'All', MORE = 'More';
        // the brands that lead a list, as the store is drawn; everything else follows in catalogue order, logo brands first
        var LEAD = {
            All: ['ikea', 'h-and-m', 'adidas', 'amazon', 'starbucks', 'uber-eats', 'itunes', 'nike', 'argos'],
            'Restaurants and bars': ['starbucks', 'just-eat', 'uber-eats', 'doordash']
        };
        var NO_RESULTS = ['h-and-m', 'adidas', 'nike'];
        var PAGE_DESKTOP = 9, PAGE_MOBILE = 6, MAX_AMOUNTS = 10, SELL_DESKTOP = 5, SELL_MOBILE = 3, WIDE = [0, 5];

        var view = { cat: ALL, sub: '', q: '', regions: [], page: 0 };
        var sel = {};
        var grid = $('#grid'), pager = $('#pager'), nores = $('#nores'), crow = $('#crow'), mlist = $('#mlist'), input = $('#q');

        /* reading the address: ?cat=Fashion, ?cat=Travel, ?q=zara, ?region=GBP,AUD, ?page=2 */
        function readQuery() {
            var cat = (C.query.get('cat') || '').trim().toLowerCase();
            if (cat) {
            CATS.concat([MORE]).forEach(function (c) { if (c.toLowerCase() === cat) { view.cat = c; } });
            SUBS.forEach(function (s) { if (s[0].toLowerCase() === cat || s[1].toLowerCase() === cat) { view.cat = MORE; view.sub = s[1]; } });
            }
            view.q = (C.query.get('q') || '').trim();
            if (view.q) { view.cat = ALL; view.sub = ''; input.value = view.q; }
            setRegions((C.query.get('region') || '').toUpperCase().split(','));
            view.page = Math.max(0, (parseInt(C.query.get('page'), 10) || 1) - 1);
        }
        function writeQuery() {
            var p = new URLSearchParams();
            if (view.q) p.set('q', view.q);
            else if (view.sub) p.set('cat', subName(view.sub));
            else if (view.cat !== ALL) p.set('cat', view.cat);
            if (view.regions.length) p.set('region', view.regions.join(','));
            if (view.page) p.set('page', view.page + 1);
            var s = p.toString().replace(/%2C/g, ',');
            try { history.replaceState(null, '', location.pathname + (s ? '?' + s : '')); } catch (e) {}
        }
        function subName(v) { var s = SUBS.filter(function (x) { return x[1] === v; })[0]; return s ? s[0] : v; }

        /* the list for the current view */
        function norm(s) { return String(s).toLowerCase().replace(/&/g, 'and').replace(/[^a-z0-9]/g, ''); }
        function ordered(list, lead) {
            lead = lead || [];
            var first = lead.map(function (s) { return list.filter(function (b) { return b.slug === s; })[0]; }).filter(Boolean);
            return first.concat(list.filter(function (b) { return lead.indexOf(b.slug) < 0; }));
        }
        function brands() {
            var q = norm(view.q), all = C.brands.filter(inRegion);
            if (q) return ordered(all.filter(function (b) { return norm(b.name).indexOf(q) > -1; }), LEAD.All);
            if (view.cat === ALL) return ordered(all, LEAD.All);
            return ordered(all.filter(function (b) { return b.cat === view.cat && (!view.sub || b.sub === view.sub); }), LEAD[view.cat]);
        }

        /* regions: a region is the currency a card is issued in. None picked, or every one, is the same as All regions */
        function setRegions(codes) {
            view.regions = C.REGIONS.map(function (r) { return r[0]; }).filter(function (code) { return codes.indexOf(code) > -1; });
            if (view.regions.length === C.REGIONS.length) view.regions = [];
        }
        function regionNames() { return C.REGIONS.filter(function (r) { return view.regions.indexOf(r[0]) > -1; }).map(function (r) { return r[1]; }); }
        function inRegion(b) { return !view.regions.length || b.cards.some(function (c) { return view.regions.indexOf(c.cur) > -1; }); }
        // the cards a tile offers: the brand's first currency, or every card in the picked regions
        function offered(slug) {
            if (!view.regions.length) return C.cardsFor(slug);
            return C.brand(slug).cards.filter(function (c) { return view.regions.indexOf(c.cur) > -1; });
        }
        // two rows of amounts at most; past that the last place opens the gift card page
        function shown(slug) { var list = offered(slug); return list.length > MAX_AMOUNTS ? list.slice(0, MAX_AMOUNTS - 1) : list; }
        // with a region picked, the gift card page opens on the very card the tile shows
        function hrefOf(slug) { return 'gift-card.html?brand=' + slug + (view.regions.length ? '&card=' + cardOf(slug).code : ''); }

        /* a brand's picked card: the highest discount first, kept while it is on offer */
        function cardOf(slug) {
            var list = shown(slug), now = sel[slug] && C.card(sel[slug]);
            if (!now || list.indexOf(now) < 0) {
            now = list.slice().sort(function (a, b) { return b.off - a.off || a.value - b.value; })[0];
            sel[slug] = now.code;
            }
            return now;
        }

        /* drawing the tiles */
        function amountsHtml(slug, dark) {
            var list = shown(slug), now = cardOf(slug), more = offered(slug).length > list.length;
            return '<div class="amts' + (dark ? ' dark' : '') + '" role="group" aria-label="Amount" style="--n:' + Math.min(list.length, 5) + '">' + list.map(function (c) {
            return '<button class="amt" type="button" data-code="' + c.code + '" aria-pressed="' + (c === now) + '">' + esc(C.face(c)) + '</button>';
            }).join('') + (more ? '<a class="amt all" href="' + hrefOf(slug) + '">More</a>' : '') + '</div>';
        }
        function smallHtml(b, d) {
            var c = cardOf(b.slug), href = hrefOf(b.slug);
            return '<article class="scard fx" data-in data-slug="' + b.slug + '" style="--d:' + d + 's">' +
            '<a class="art" href="' + href + '" tabindex="-1" aria-hidden="true">' + C.cardHtml(c) + '</a>' +
            '<div class="det"><div class="nm"><h3><a href="' + href + '">' + esc(b.name) + '</a></h3><p class="sv">You save <span class="rl end" data-k="save"></span></p></div>' +
            amountsHtml(b.slug) +
            '<button class="addb" type="button" data-add><span>Add to bag</span><b class="rl end" data-k="pay"></b></button></div></article>';
        }
        function largeHtml(b, d) {
            var c = cardOf(b.slug), href = hrefOf(b.slug);
            return '<article class="ltile wide fx" data-in data-slug="' + b.slug + '" style="--d:' + d + 's">' +
            '<a class="art lart" href="' + href + '" tabindex="-1" aria-hidden="true">' + C.cardHtml(c) + '</a>' +
            '<div class="ldet"><div class="lhead"><h3><a href="' + href + '">' + esc(b.name) + '</a></h3>' + amountsHtml(b.slug, true) + '</div>' +
            '<dl class="lfig"><hr><div><dt>Card value</dt><dd class="rl end" data-k="value"></dd></div><hr><div><dt>You pay</dt><dd class="rl end" data-k="pay"></dd></div><hr><div><dt>You save</dt><dd class="rl end gold" data-k="save"></dd></div></dl>' +
            '<button class="btn white" type="button" data-add>Add to bag</button></div></article>';
        }
        function sellHtml(d) {
            return '<aside class="sellt fx" data-in style="--d:' + d + 's" aria-labelledby="sell-t"><div class="t"><h2 class="h4" id="sell-t">We buy gift cards too</h2><p class="b-l bal">Fill in one form and we email you an offer. Say yes to it, or say no and keep the card.</p></div>' +
            '<a class="btn white" href="sell.html">Sell a gift card</a></aside>';
        }
        // figures for one tile; they roll when an amount changes. The card value names the card, so it stays in the card's own currency
        function figures(tile, roll) {
            var c = cardOf(tile.dataset.slug), f = C.figures(c), now = { value: C.cardValue(c), pay: C.money(f.pay), save: C.money(f.save) };
            $$('[data-k]', tile).forEach(function (box, i) {
            if (!roll) box.innerHTML = '';
            C.rollTo(box, now[box.dataset.k], i * 45);
            });
        }

        /* nothing found: say why, then offer cards from the same regions */
        function noResultsHtml() {
            var subject = view.q || (view.sub ? subName(view.sub) : view.cat), regions = view.regions.length;
            var words = regions ? 'Nothing here for ' + listWords(regionNames()) + '. Try another region, or start again with every gift card.' :
            'Check the spelling and try again. If you are after clothes, these shops sell them too, and their cards are ready to buy.';
            return '<div class="nores" data-in><div class="t"><h2 class="h3 ln"><span>No cards for ' + esc(subject) + '</span></h2><p class="b-l muted fx pretty" style="--d:.15s">' + esc(words) + '</p></div>' +
            '<div class="fx" style="--d:.25s"><button class="btn" type="button" data-clear>See all gift cards</button></div></div>';
        }
        function listWords(names) { return names.length < 2 ? names.join('') : names.slice(0, -1).join(', ') + ' or ' + names[names.length - 1]; }
        function suggestions() {
            if (!view.regions.length) return NO_RESULTS.map(C.brand).filter(Boolean);
            return ordered(C.brands.filter(inRegion), LEAD.All).slice(0, NO_RESULTS.length);
        }

        /* one page of the grid */
        function render(opts) {
            opts = opts || {};
            var list = brands(), size = mobile() ? PAGE_MOBILE : PAGE_DESKTOP, pages = Math.max(1, Math.ceil(list.length / size));
            view.page = Math.min(view.page, pages - 1);
            var none = !list.length;
            nores.innerHTML = none ? noResultsHtml() : '';
            var items = none ? suggestions() : list.slice(view.page * size, view.page * size + size);
            var full = items.length === size && !none, at = full ? (mobile() ? SELL_MOBILE : SELL_DESKTOP) : items.length, html = [];
            items.forEach(function (b, i) {
            var d = ((html.length % 3) * .08).toFixed(2);
            if (i === at && !none) html.push(sellHtml(d)), d = ((html.length % 3) * .08).toFixed(2);
            html.push(!none && WIDE.indexOf(i) > -1 ? largeHtml(b, d) : smallHtml(b, d));
            });
            if (at >= items.length && !none) html.push(sellHtml(((html.length % 3) * .08).toFixed(2)));
            grid.innerHTML = html.join('');
            $$('.scard,.ltile', grid).forEach(function (t) { figures(t, false); });
            if (opts.instant) $$('[data-in]', grid).forEach(function (el) { el.classList.add('in'); });
            pager.innerHTML = none || pages < 2 ? '' : pagerHtml(pages);
            pager.hidden = none || pages < 2;
            C.watch(nores); C.watch(grid);
            paintCats();
            paintFilter();
            writeQuery();
        }
        // standard pagination: the first page, four pages around the current one, the last page, and an ellipsis wherever pages are skipped
        var WINDOW = 4;
        function pageList(p, pages) {
            if (pages <= WINDOW + 2) return Array.from({ length: pages }, function (_, i) { return i; });
            var from = Math.max(1, Math.min(p - 1, pages - 1 - WINDOW)), to = from + WINDOW - 1, list = [0];
            if (from > 1) list.push('gap');
            for (var i = from; i <= to; i++) list.push(i);
            if (to < pages - 2) list.push('gap');
            list.push(pages - 1);
            return list;
        }
        function pagerHtml(pages) {
            var p = view.page;
            return '<div class="pages">' + pageList(p, pages).map(function (i) {
            if (i === 'gap') return '<span class="pgap" aria-hidden="true">…</span>';
            return '<button class="pn tap" type="button" data-page="' + i + '"' + (i === p ? ' aria-current="page"' : '') + ' aria-label="Page ' + (i + 1) + ' of ' + pages + '">' + (i + 1) + '</button>';
            }).join('') + '</div><div class="pmove">' +
            (p > 0 ? '<button class="btn light" type="button" data-page="' + (p - 1) + '">Previous page</button>' : '') +
            (p < pages - 1 ? '<button class="btn" type="button" data-page="' + (p + 1) + '">Next page</button>' : '') + '</div>';
        }

        /* categories: in place, no reload; on mobile the picked one moves next to All */
        function catButton(name, on) { return '<button class="cf" type="button" data-cat="' + esc(name) + '" aria-pressed="' + on + '">' + esc(name) + '</button>'; }
        function paintCats() {
            var picked = view.q ? ALL : view.cat, order = CATS.slice();
            var moreOn = picked === MORE;
            var moreBtn = '<button class="cf more" type="button" id="more-btn" aria-pressed="' + moreOn + '" aria-expanded="' + mlist.classList.contains('on') + '" aria-controls="mlist"><span>' + (view.sub && moreOn ? esc(subName(view.sub)) : MORE) + '</span>' + C.icon.chev + '</button>';
            var parts = [catButton(ALL, picked === ALL)];
            if (mobile() && picked !== ALL) {
            if (moreOn) parts.push(moreBtn);
            else { parts.push(catButton(picked, true)); order = order.filter(function (c) { return c !== picked; }); }
            }
            order.forEach(function (c) { parts.push(catButton(c, c === picked)); });
            if (!(mobile() && moreOn)) parts.push(moreBtn);
            crow.innerHTML = parts.join('');
            mlist.innerHTML = SUBS.map(function (s) { return '<button class="tap" type="button" data-sub="' + esc(s[1]) + '" aria-pressed="' + (moreOn && view.sub === s[1]) + '">' + esc(s[0]) + '</button>'; }).join('');
        }
        // the list sits under More, right aligned, and never leaves the window
        function placeList() {
            var b = $('#more-btn'); if (!b) return;
            var wrap = crow.parentNode.getBoundingClientRect(), r = b.getBoundingClientRect(), w = mlist.offsetWidth;
            var x = Math.max(8, Math.min(r.right - w, innerWidth - 8 - w));
            mlist.style.left = (x - wrap.left) + 'px';
        }
        function openList(on) {
            mlist.classList.toggle('on', on);
            var b = $('#more-btn'); if (b) b.setAttribute('aria-expanded', String(on));
            if (on) placeList();
        }
        function pick(cat, sub) {
            view.cat = cat; view.sub = sub || ''; view.q = ''; view.page = 0; input.value = '';
            openList(false); render();
            if (mobile()) crow.scrollTo({ left: 0, behavior: still ? 'auto' : 'smooth' });
        }
        crow.addEventListener('click', function (e) {
            var b = e.target.closest('button'); if (!b) return;
            if (b.id === 'more-btn') { openList(!mlist.classList.contains('on')); return; }
            pick(b.dataset.cat);
        });
        mlist.addEventListener('click', function (e) { var b = e.target.closest('[data-sub]'); if (b) pick(MORE, b.dataset.sub); });
        document.addEventListener('click', function (e) { if (mlist.classList.contains('on') && !e.target.closest('#mlist,#more-btn')) openList(false); });
        addEventListener('keydown', function (e) { if (e.key === 'Escape' && mlist.classList.contains('on')) { openList(false); var b = $('#more-btn'); if (b) b.focus(); } });
        crow.addEventListener('scroll', function () { if (mlist.classList.contains('on')) placeList(); }, { passive: true });

        /* the filter drawer: every tick filters the grid behind it at once */
        var filterBtn = $('#filter-btn'), drawer = $('#filter'), regionClear = $('#region-clear');
        function option(type, name, value, label, note) {
            return '<label class="tick fo' + (type === 'radio' ? ' one' : '') + '"><input type="' + type + '" name="' + name + '" value="' + esc(value) + '"><i aria-hidden="true"></i><span>' + esc(label) + '</span>' + (note ? '<em>' + note + '</em>' : '') + '</label>';
        }
        function buildFilter() {
            $('.x', drawer).innerHTML = C.icon.close;
            $('.frows', drawer).innerHTML = option('checkbox', 'region', '', 'All regions') +
            C.REGIONS.map(function (r) { return option('checkbox', 'region', r[0], r[1], r[0] + ' ' + C.SIGN[r[0]]); }).join('');
            $('.fcols', drawer).innerHTML = [ALL].concat(CATS).map(function (c) { return option('radio', 'category', c, c); }).join('') +
            SUBS.map(function (s) { return option('radio', 'category', MORE + '/' + s[1], s[0]); }).join('');
        }
        function paintFilter() {
            var cat = view.q ? ALL : view.sub ? MORE + '/' + view.sub : view.cat, picked = view.regions.length + (cat === ALL ? 0 : 1);
            $$('[name="region"]', drawer).forEach(function (box) { box.checked = box.value ? view.regions.indexOf(box.value) > -1 : !view.regions.length; });
            $$('[name="category"]', drawer).forEach(function (box) { box.checked = box.value === cat; });
            filterBtn.innerHTML = C.icon.filter + '<span>Filter</span>' + (picked ? '<b><span class="hd">, picked: </span>' + picked + '</b>' : '');
            $('#region-now').textContent = regionNames().join(', ') || 'All regions';
            regionClear.hidden = !view.regions.length;
        }
        function pickRegions(codes) { setRegions(codes); view.page = 0; render({ instant: true }); }
        filterBtn.addEventListener('click', function () { C.popup.open('filter'); });
        regionClear.addEventListener('click', function () { pickRegions([]); filterBtn.focus({ preventScroll: true }); });
        $('#f-region').addEventListener('change', function (e) {
            var code = e.target.value;
            if (!code) pickRegions([]);
            else pickRegions(e.target.checked ? view.regions.concat(code) : view.regions.filter(function (r) { return r !== code; }));
        });
        $('#f-cat').addEventListener('change', function (e) { var v = e.target.value.split('/'); pick(v[0], v[1]); });
        $('#filter-clear').addEventListener('click', function () { setRegions([]); pick(ALL); });
        $('#filter-show').addEventListener('click', function () { scrollToGrid(); });

        /* search: the grid filters as you type */
        input.addEventListener('input', function () {
            view.q = input.value.trim(); view.cat = ALL; view.sub = ''; view.page = 0; render();
        });
        $('#search').addEventListener('submit', function (e) { e.preventDefault(); input.focus(); });

        /* picking an amount, adding to the bag, the pager */
        function scrollToGrid() {
            var top = $('#shop').getBoundingClientRect().top + scrollY - (mobile() ? 72 : $('#nav').offsetHeight) - 24;
            if (Math.abs(top - scrollY) > 4) scrollTo({ top: top, behavior: still ? 'auto' : 'smooth' });
        }
        document.addEventListener('click', function (e) {
            var t = e.target;
            var amt = t.closest('.amt');
            if (amt && grid.contains(amt)) {
            var tile = amt.closest('[data-slug]'), slug = tile.dataset.slug;
            if (sel[slug] === amt.dataset.code) return;
            sel[slug] = amt.dataset.code;
            $$('.amt', tile).forEach(function (b) { b.setAttribute('aria-pressed', String(b === amt)); });
            swapArt(tile); figures(tile, true);
            $$('.art,h3 a,.amt.all', tile).forEach(function (a) { a.href = hrefOf(slug); });
            return;
            }
            var add = t.closest('[data-add]');
            if (add && grid.contains(add)) {
            var tl = add.closest('[data-slug]');
            C.addLine({ code: cardOf(tl.dataset.slug).code, mode: 'me' }, $('.gc', tl));
            return;
            }
            var pg = t.closest('[data-page]');
            if (pg && pager.contains(pg)) { view.page = +pg.dataset.page; render(); scrollToGrid(); return; }
            if (t.closest('[data-clear]')) { setRegions([]); pick(ALL); input.focus({ preventScroll: true }); }
        });
        // the art changes with the amount: the new face value rises into place
        function swapArt(tile) {
            var old = $('.gc', tile), box = document.createElement('div');
            box.innerHTML = C.cardHtml(cardOf(tile.dataset.slug));
            var gc = box.firstChild; old.replaceWith(gc);
            if (still) return;
            var val = $('.val', gc);
            val.animate([{ transform: 'translateY(28%)', opacity: 0 }, { transform: 'none', opacity: 1 }], { duration: 700, easing: 'cubic-bezier(.19,1,.22,1)' });
        }

        /* the page size follows the window; a currency pick rolls every price and leaves the cards as they are */
        var wasMobile = mobile();
        addEventListener('resize', function () {
            if (mlist.classList.contains('on')) placeList();
            if (mobile() !== wasMobile) { wasMobile = mobile(); render({ instant: true }); }
        });
        document.addEventListener('cc:change', function (e) { if (e.detail === 'currency') $$('.scard,.ltile', grid).forEach(function (t) { figures(t, true); }); });

        /* start */
        buildFilter();
        readQuery();
        render();
        var hero = $('#hero'), img = $('img', hero);
        var ready = img.decode ? img.decode().catch(function () {}) : Promise.resolve();
        Promise.race([ready, new Promise(function (ok) { setTimeout(ok, 1200); })]).then(function () {
            requestAnimationFrame(function () { hero.classList.add('run'); $('#hero-copy').classList.add('in'); });
        });
        if (still) { hero.classList.add('run'); $('#hero-copy').classList.add('in'); }
        })();
      </script>
