(function() {
    var VERSION = 'v2.2',
        BUILT = '2026-12-22';
    var KEY = 'cc-state',
        CONSENT_KEY = 'cc-consent';
    var query = new URLSearchParams(location.search);
    var still = matchMedia('(prefers-reduced-motion: reduce)').matches || query.has('still');
    var reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    var page = document.body.dataset.page || 'home';
    if (still) document.documentElement.classList.add('still');

    /* small helpers */
    var $ = function(s, r) {
        return (r || document).querySelector(s);
    };
    var $$ = function(s, r) {
        return [].slice.call((r || document).querySelectorAll(s));
    };
    var clamp = function(v, a, b) {
        return v < a ? a : v > b ? b : v;
    };
    var span = function(t, a, b) {
        return clamp((t - a) / (b - a), 0, 1);
    };
    var ease = function(t) {
        return t < .5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
    };
    // easing runs on elapsed time, so a 60Hz and a 120Hz screen move at the same speed
    var tick = {
        last: 0,
        dt: 1 / 120
    };
    var per = function(k) {
        return 1 - Math.pow(1 - k, tick.dt * 120);
    };

    function glide(o, to, w) {
        var x = o.f - to,
            c = o.v + w * x,
            e = Math.exp(-w * tick.dt);
        o.f = to + (x + c * tick.dt) * e;
        o.v = (o.v - w * c * tick.dt) * e;
        if (Math.abs(o.f - to) < .0005 && Math.abs(o.v) < .005) {
            o.f = to;
            o.v = 0;
        }
    }
    // the same curve as --easy: slow away, slow to arrive
    var easy = function(x) {
        if (x <= 0) return 0;
        if (x >= 1) return 1;
        var a = 0,
            b = 1,
            t = x;
        for (var i = 0; i < 18; i++) {
            var u = 1 - t,
                px = 1.5 * u * u * t + .75 * u * t * t + t * t * t;
            if (px < x) a = t;
            else b = t;
            t = (a + b) / 2;
        }
        return 3 * (1 - t) * t * t + t * t * t;
    };
    var esc = function(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };

    /* money: a gift card is fixed in value and in currency; the picked currency is only what the visitor pays in.
       Fixed demo rates, every line converted and rounded to the penny, then added */
    var RATES = {
        USD: 1,
        EUR: .92,
        GBP: .79,
        AUD: 1.54,
        CAD: 1.38
    };
    // what a visitor can pay in
    var CURRENCIES = [{
            code: 'GBP',
            sign: '£',
            name: 'Pounds'
        },
        {
            code: 'USD',
            sign: '$',
            name: 'US dollars'
        },
        {
            code: 'EUR',
            sign: '€',
            name: 'Euros'
        },
        {
            code: 'AUD',
            sign: 'A$',
            name: 'Australian dollars'
        }
    ];
    // what cards are issued in, in the order a brand offers them
    var ORDER = ['GBP', 'USD', 'EUR', 'AUD', 'CAD'];
    var SIGN = {
        GBP: '£',
        USD: '$',
        EUR: '€',
        AUD: 'A$',
        CAD: 'C$'
    };
    // a region is the currency a card is issued in, nothing more: a GBP card is a United Kingdom card
    var REGIONS = [
        ['GBP', 'United Kingdom'],
        ['EUR', 'Eurozone'],
        ['USD', 'United States'],
        ['AUD', 'Australia'],
        ['CAD', 'Canada']
    ];
    var CODE = {
        name: 'CUCKOO5',
        rate: .05
    };
    // round half up to the penny, working in whole pennies so binary fractions cannot tip it
    function penny(n) {
        return Math.round(n * 100 + (n >= 0 ? 1e-7 : -1e-7)) / 100;
    }

    function conv(n, from, to) {
        return from === to ? penny(n) : penny(n / RATES[from] * RATES[to]);
    }

    function money(n, cur) {
        var s = Math.abs(n).toLocaleString('en-GB', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        return (n < 0 ? '−' : '') + SIGN[cur || state.cur] + s;
    }
    // the card value, always in the card's own currency: short on the art and the buttons, with pence beside the prices
    function face(card) {
        return SIGN[card.cur] + card.value;
    }

    function cardValue(card) {
        return money(card.value, card.cur);
    }

    function cardName(card) {
        return BY_SLUG[card.slug].name;
    }
    // what a card costs and saves in the picked currency; value is the converted card value, for the saving and for totals only
    function figures(card, cur) {
        cur = cur || state.cur;
        var value = conv(card.value, card.cur, cur),
            pay = conv(card.price, card.cur, cur);
        return {
            value: value,
            pay: pay,
            save: penny(value - pay)
        };
    }

    /* catalogue */
    var CAT = window.CATALOGUE || [],
        LOGOS = window.LOGOS || {};
    var BY_CODE = {},
        BRANDS = [],
        BY_SLUG = {};
    CAT.forEach(function(c) {
        BY_CODE[c.code] = c;
        if (!BY_SLUG[c.slug]) {
            BY_SLUG[c.slug] = {
                slug: c.slug,
                name: c.brand,
                cat: c.cat,
                sub: c.sub,
                finish: c.finish,
                logo: c.logo,
                cards: []
            };
            BRANDS.push(BY_SLUG[c.slug]);
        }
        BY_SLUG[c.slug].cards.push(c);
    });
    BRANDS.forEach(function(b) {
        b.cards.sort(function(x, y) {
            return ORDER.indexOf(x.cur) - ORDER.indexOf(y.cur) || x.value - y.value;
        });
    });
    // brands with a real logo come first in every list
    var RANK = {
        icon: 0,
        file: 0,
        none: 1
    };
    BRANDS.sort(function(a, b) {
        return RANK[a.logo] - RANK[b.logo] || a.name.localeCompare(b.name, 'en', {
            sensitivity: 'base'
        });
    });
    // the currencies a brand issues cards in, GBP first, then USD, EUR, AUD, CAD
    function cardCurrencies(slug) {
        var b = BY_SLUG[slug];
        return b ? ORDER.filter(function(cur) {
            return b.cards.some(function(c) {
                return c.cur === cur;
            });
        }) : [];
    }
    // a brand's cards in one of its currencies, the first when none is given; the picked currency never changes them
    function cardsFor(slug, cur) {
        var b = BY_SLUG[slug];
        if (!b) return [];
        cur = cur || cardCurrencies(slug)[0];
        return b.cards.filter(function(c) {
            return c.cur === cur;
        });
    }
    // the amount with the highest discount, the smaller card on a tie
    function best(slug, cur) {
        return cardsFor(slug, cur).slice().sort(function(a, b) {
            return b.off - a.off || a.value - b.value;
        })[0];
    }
    // a brand's card at a face value when it has one, otherwise its best
    function pick(slug, value, cur) {
        var list = cardsFor(slug, cur);
        return list.filter(function(c) {
            return c.value === value;
        })[0] || best(slug, cur);
    }

    /* one state for auth, bag and currency, kept for the visit */
    var ACCOUNT = {
        name: 'John Smith',
        email: 'john@example.com',
        phone: '+44 7700 900123',
        dob: '12 / 05 / 1990',
        address: '14 Birch Lane',
        city: 'Bristol',
        postcode: 'BS1 4DJ',
        country: 'United Kingdom'
    };
    var RECIPIENT = {
        name: 'Sam Carter',
        email: 'sam@example.com',
        msg: 'Happy new home, Sam. Put this towards the sofa, and when it turns up send me a photo of the pair of you asleep on it.'
    };
    var DEMO_BAG = [{
            code: 'CC102-USD100',
            mode: 'gift',
            to: {
                name: RECIPIENT.name,
                email: RECIPIENT.email,
                msg: RECIPIENT.msg
            }
        },
        {
            code: 'CC092-GBP60',
            mode: 'me'
        }
    ];
    var ORDER_NO = 'CC20517',
        ORDER_DATE = '15 December 2026';
    var OLD_ORDERS = [{
            no: 'CC20388',
            date: '28 November 2026',
            cur: 'GBP',
            code: null,
            lines: [{
                code: 'CC206-GBP50',
                mode: 'me'
            }]
        },
        {
            no: 'CC20164',
            date: '6 September 2026',
            cur: 'GBP',
            code: null,
            lines: [{
                code: 'CC002-GBP75',
                mode: 'gift',
                to: {
                    name: RECIPIENT.name,
                    email: RECIPIENT.email
                }
            }]
        }
    ];
    var SELLS = [{
            no: 'SR2164',
            slug: 'ikea',
            brand: 'IKEA',
            cur: 'GBP',
            balance: 50,
            ask: 40,
            date: '12 December 2026',
            status: 'pending'
        },
        {
            no: 'SR2098',
            slug: 'm-and-s',
            brand: 'M&S',
            cur: 'GBP',
            balance: 30,
            ask: 24,
            date: '24 November 2026',
            status: 'accepted'
        },
        {
            no: 'SR2051',
            slug: 'costa',
            brand: 'Costa',
            cur: 'GBP',
            balance: 20,
            ask: 15,
            date: '3 November 2026',
            status: 'declined'
        }
    ];
    var memory = null,
        NAME_TAG = 'cc-state:';

    function load() {
        var s = null,
            n = null;
        try {
            s = JSON.parse(sessionStorage.getItem(KEY));
        } catch (e) {}
        // opened from the disk a fast page change can read storage before the last write lands; the tab's own name carries a stamped copy, and the newer wins
        try {
            if (window.name.indexOf(NAME_TAG) === 0) n = JSON.parse(window.name.slice(NAME_TAG.length));
        } catch (e) {}
        if (n && (!s || (n.t || 0) > (s.t || 0))) s = n;
        s = s || memory || {};
        return {
            auth: s.auth || null,
            cur: CURRENCIES.some(function(c) {
                return c.code === s.cur;
            }) ? s.cur : 'GBP',
            bag: Array.isArray(s.bag) ? s.bag.filter(function(l) {
                return BY_CODE[l.code];
            }) : [],
            code: s.code === undefined ? null : s.code,
            paid: s.paid || null,
            sells: s.sells || [],
            seen: s.seen || {}
        };
    }
    var state = load();

    function save() {
        memory = state;
        state.t = Date.now();
        var text = JSON.stringify(state);
        try {
            sessionStorage.setItem(KEY, text);
        } catch (e) {}
        try {
            window.name = NAME_TAG + text;
        } catch (e) {}
    }

    function emit(what) {
        document.dispatchEvent(new CustomEvent('cc:change', {
            detail: what
        }));
    }

    /* the bag */
    function lineFigures(line, cur) {
        return figures(BY_CODE[line.code], cur);
    }
    // card value, total at checkout, the code, total today and the saving, all in one currency
    function totals(lines, cur, code) {
        cur = cur || state.cur;
        lines = lines || state.bag;
        code = code === undefined ? state.code : code;
        var t = {
            cur: cur,
            value: 0,
            pay: 0,
            save: 0,
            count: lines.length
        };
        lines.forEach(function(l) {
            var f = lineFigures(l, cur);
            t.value = penny(t.value + f.value);
            t.pay = penny(t.pay + f.pay);
            t.save = penny(t.save + f.save);
        });
        t.off = code ? penny(t.pay * CODE.rate) : 0;
        t.today = penny(t.pay - t.off);
        t.saveAll = penny(t.save + t.off);
        t.code = code;
        return t;
    }

    function setBag(bag, quiet) {
        state.bag = bag;
        save();
        paintCount(!quiet);
        emit('bag');
    }

    function addLine(line, from) {
        state.bag = state.bag.concat([line]);
        save();
        if (from && !still) flyToBag(from, function() {
            paintCount(true);
            emit('bag');
        });
        else {
            paintCount(true);
            emit('bag');
        }
    }

    function applyCode(text) {
        var ok = String(text || '').trim().toUpperCase() === CODE.name;
        if (ok) {
            state.code = CODE.name;
            save();
            emit('bag');
        }
        return ok;
    }

    function dropCode() {
        state.code = null;
        save();
        emit('bag');
    }

    /* orders: a paid order keeps the currency it was paid in */
    function demoOrder() {
        return {
            no: ORDER_NO,
            date: ORDER_DATE,
            cur: 'GBP',
            code: CODE.name,
            lines: DEMO_BAG
        };
    }

    function orders() {
        return [state.paid || demoOrder()].concat(OLD_ORDERS);
    }

    function order(no) {
        return orders().filter(function(o) {
            return o.no === no;
        })[0] || null;
    }

    function pay(ok) {
        if (ok === false) {
            go('payment-failed.html');
            return;
        }
        var lines = state.bag.length ? state.bag : DEMO_BAG;
        state.paid = {
            no: ORDER_NO,
            date: ORDER_DATE,
            cur: state.cur,
            code: state.code,
            lines: lines
        };
        state.bag = [];
        state.seen.invoice = 0;
        save();
        go('payment-complete.html');
    }

    function sells() {
        return state.sells.concat(SELLS);
    }

    function addSell(r) {
        state.sells = [r].concat(state.sells);
        save();
        emit('sells');
    }

    /* auth */
    function signIn(name, email) {
        state.auth = {
            name: name || ACCOUNT.name,
            email: email || ACCOUNT.email
        };
        save();
        paintNav();
        emit('auth');
    }

    function signOut() {
        state.auth = null;
        save();
        go('index.html');
    }
    // account pages opened directly sign John in without a word
    function requireAuth() {
        if (!state.auth) {
            state.auth = {
                name: ACCOUNT.name,
                email: ACCOUNT.email
            };
            save();
        }
    }
    // where a log in or sign up returns to
    function nextPage(fallback) {
        var n = query.get('next') || '';
        return /^[a-z0-9-]+\.html([?#][\w=&.%-]*)?$/i.test(n) ? n : fallback;
    }

    /* currency */
    function setCurrency(code) {
        if (!CURRENCIES.some(function(c) {
                return c.code === code;
            })) return state.cur;
        state.cur = code;
        save();
        paintNav();
        paintMoney();
        emit('currency');
        return code;
    }

    /* drawing: the gift card */
    var MARK = {
        card: 'M5 0H52.5L42.5 48H5a5 5 0 0 1-5-5V5a5 5 0 0 1 5-5Z',
        slice: 'M58.5 0H67a5 5 0 0 1 5 5V43a5 5 0 0 1-5 5H48.5L58.5 0Z',
        dark: ['#E2BE84', '#FFFFFF'],
        oxblood: ['#E2BE84', '#FFFFFF'],
        black: ['#E2BE84', '#FFFFFF'],
        bone: ['#6B1A29', '#C9A467'],
        brass: ['#101010', '#FFFFFF'],
        light: ['#6B1A29', '#C9A467']
    };

    function markSvg(ground, cls) {
        var c = MARK[ground] || MARK.dark;
        return '<svg class="' + (cls || 'mark') + '" viewBox="0 0 72 48" aria-hidden="true"><path d="' + MARK.card + '" fill="' + c[0] + '"/><path d="' + MARK.slice + '" fill="' + c[1] + '"/></svg>';
    }
    // logos sit as the design draws them on the 600 card: up to 120 wide and 80 high, compact marks 68 high, centred where a square logo sits;
    // the brands' own wordmarks are thin, so they may run to 200 wide
    var LOGO_W = 120,
        WORD_W = 200,
        LOGO_H = 80,
        MARK_H = 68,
        MARK_RATIO = 1.4,
        LOGO_MID = 76.5;
    // a logo may carry a second drawing for the dark finishes, such as IKEA's white oval with the letters cut out
    var DARK_FINISH = {
        oxblood: 1,
        black: 1
    };

    function logoSvg(slug, cls, finish) {
        var d = LOGOS[slug];
        if (!d) return '';
        if (d.dark && DARK_FINISH[finish || (BY_SLUG[slug] && BY_SLUG[slug].finish)]) d = d.dark;
        var box = d.box.split(' '),
            ratio = box[2] / box[3];
        var h = Math.min(ratio < MARK_RATIO ? MARK_H : LOGO_H, (d.word ? WORD_W : LOGO_W) / ratio),
            w = h * ratio;
        var size = cls ? '' : ' style="width:' + w.toFixed(1) + 'em;height:' + h.toFixed(1) + 'em;top:' + (LOGO_MID - h / 2).toFixed(1) + 'em"';
        return '<svg class="' + (cls || 'logo') + '" viewBox="' + d.box + '" preserveAspectRatio="xMinYMid meet" aria-hidden="true"' + size + '><path' + (d.rule ? ' fill-rule="' + d.rule + '"' : '') + ' d="' + d.d + '"/></svg>';
    }
    // a card's art; the face value names the card, so it never converts
    function cardHtml(card, o) {
        o = o || {};
        var b = BY_SLUG[card.slug];
        var brand = LOGOS[card.slug] ? logoSvg(card.slug, '', b.finish) : '<span class="name">' + esc(b.name) + '</span>';
        return '<div class="gc ' + b.finish + (o.cls ? ' ' + o.cls : '') + '"' + (o.w ? ' style="--w:' + o.w + '"' : '') + ' role="img" aria-label="' + esc(b.name + ' gift card, ' + face(card)) + '" data-code="' + card.code + '">' +
            brand + '<span class="tag">Gift card</span><span class="val">' + esc(face(card)) + '</span>' + markSvg(b.finish) +
            (o.glare ? '<i class="glare"></i>' : '') + (o.dim ? '<i class="dim"></i>' : '') + '</div>';
    }

    /* figures written into the page from the catalogue, never typed */
    // data-code="CC092-GBP60" with data-f="value|pay|save|face|brand", or data-brand="slug" data-value="100"
    function cardOf(el) {
        if (el.dataset.code) return BY_CODE[el.dataset.code];
        if (el.dataset.brand) return pick(el.dataset.brand, el.dataset.value ? +el.dataset.value : null);
        return null;
    }

    function paintMoney(root) {
        $$('[data-f]', root).forEach(function(el) {
            var host = el.closest('[data-code],[data-brand]');
            var card = host && cardOf(host);
            if (!card) return;
            var f = figures(card),
                k = el.dataset.f,
                t;
            if (k === 'face') t = face(card);
            else if (k === 'facex' || k === 'value') t = cardValue(card);
            else if (k === 'brand') t = BY_SLUG[card.slug].name;
            else if (k === 'name') t = cardName(card);
            else t = money(f[k]);
            if (el.dataset.pre) t = el.dataset.pre + t;
            if (el.dataset.post) t = t + el.dataset.post;
            if (el.querySelector('.roll')) rollTo(el.querySelector('.roll'), t);
            else el.textContent = t;
        });
    }
    // figures roll: the new value rises in as the old one leaves
    function rollTo(box, text, delay) {
        var old = box.lastElementChild;
        if (old && old.textContent === text) return;
        var s = document.createElement('span');
        s.textContent = text;
        box.appendChild(s);
        if (!old || still) {
            if (old) old.remove();
            return;
        }
        s.style.transform = 'translateY(110%)';
        void s.offsetWidth;
        s.style.transitionDelay = old.style.transitionDelay = (delay || 0) + 'ms';
        s.style.transform = 'none';
        old.style.transform = 'translateY(-110%)';
        setTimeout(function() {
            while (box.childElementCount > 1 && box.firstElementChild !== s) box.firstElementChild.remove();
        }, 950);
    }
    // figures that count up as they arrive
    function count(el, from, to, ms, cur) {
        if (still) {
            el.textContent = money(to, cur);
            return;
        }
        var t0 = performance.now();
        (function step(now) {
            var k = 1 - Math.pow(1 - clamp((now - t0) / ms, 0, 1), 4);
            el.textContent = money(from + (to - from) * k, cur);
            if (k < 1) requestAnimationFrame(step);
        })(t0);
    }

    /* icons */
    var ICON = {
        filter: '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M2.5 6.25h8.25M15.25 6.25h2.25M2.5 13.75h2.25M9.25 13.75h8.25"/><circle cx="13" cy="6.25" r="2.25"/><circle cx="7" cy="13.75" r="2.25"/></svg>',
        bag: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 8V6.5a3 3 0 0 1 6 0V8M6 8h12l1 12H5L6 8Z"/></svg>',
        right: '<svg viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.375" aria-hidden="true"><path d="M4.583 11h12.834M11 17.417 17.417 11 11 4.583"/></svg>',
        left: '<svg viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.375" aria-hidden="true"><path d="M17.417 11H4.583M11 4.583 4.583 11 11 17.417"/></svg>',
        close: '<svg viewBox="0 0 26 26" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6.5 6.5l13 13M19.5 6.5l-13 13"/></svg>',
        chev: '<svg class="chev" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.3" aria-hidden="true"><path d="M3.5 6 8 10.5 12.5 6"/></svg>',
        eye: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>',
        eyeOff: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path d="M4 20 20 4"/></svg>',
        // the payment marks: Mastercard first, then Visa, as they sit in the footer and on checkout
        pay: '<svg class="mc" viewBox="0 0 127 19.8" role="img" aria-label="Mastercard"><path d="M11.6622 2.11154H20.306V17.6331H11.6622V2.11154Z" fill="#FF5F00"/><path d="M12.2111 9.87239C12.2111 6.71876 13.6929 3.92152 15.9704 2.11154C14.2966 0.795248 12.1838 0 9.87875 0C4.41787 0 0 4.41509 0 9.87239C0 15.3297 4.41787 19.7448 9.87862 19.7448C12.1836 19.7448 14.2965 18.9495 15.9704 17.6331C13.6929 15.8506 12.2111 13.026 12.2111 9.87239Z" fill="#EB001B"/><path d="M31.9683 9.87239C31.9683 15.3296 27.5504 19.7448 22.0896 19.7448C19.7846 19.7448 17.6718 18.9495 15.9979 17.6331C18.3029 15.8233 19.7572 13.026 19.7572 9.87239C19.7572 6.71876 18.2754 3.92152 15.9979 2.11154C17.6716 0.795248 19.7846 0 22.0896 0C27.5504 0 31.9683 4.44257 31.9683 9.87239Z" fill="#F79E1B"/><path transform="translate(36 3.8)" d="M16.5435 11.748V7.0607C16.5435 5.2635 15.4508 4.09194 13.5778 4.09194C12.6415 4.09194 11.627 4.4044 10.9246 5.42009C10.3786 4.56063 9.59837 4.09194 8.42781 4.09194C7.6472 4.09194 6.8673 4.32611 6.24274 5.18556V4.24817H4.60403V11.748H6.24274V7.60734C6.24274 6.27955 6.94515 5.65426 8.03786 5.65426C9.12986 5.65426 9.67657 6.35749 9.67657 7.60734V11.748H11.3153V7.60734C11.3153 6.27955 12.0952 5.65426 13.1097 5.65426C14.2024 5.65426 14.7484 6.35749 14.7484 7.60734V11.748H16.5435ZM40.8117 4.24817H38.1589V1.98262H36.5201V4.24817H35.0375V5.7322H36.5198V9.17002C36.5198 10.8889 37.2222 11.9043 39.0952 11.9043C39.7976 11.9043 40.5775 11.6701 41.1242 11.3576L40.6557 9.95118C40.1875 10.2636 39.6415 10.3419 39.2512 10.3419C38.471 10.3419 38.1589 9.87324 38.1589 9.09173V5.7322H40.8117V4.24817ZM54.702 4.09158C53.7657 4.09158 53.1415 4.56063 52.7512 5.18556V4.24817H51.1125V11.748H52.7512V7.5294C52.7512 6.27954 53.2972 5.57632 54.3117 5.57632C54.6238 5.57632 55.0141 5.65462 55.3262 5.73255L55.7944 4.17023C55.4823 4.09194 55.0141 4.09194 54.702 4.09194M33.7109 4.87345C32.9303 4.32646 31.8379 4.09229 30.6674 4.09229C28.7947 4.09229 27.5463 5.02969 27.5463 6.51407C27.5463 7.76429 28.4826 8.46715 30.1214 8.70168L30.9016 8.77998C31.7601 8.93585 32.2282 9.17038 32.2282 9.56113C32.2282 10.1078 31.604 10.4985 30.5113 10.4985C29.4186 10.4985 28.5605 10.1078 28.0141 9.71737L27.2339 10.9672C28.0923 11.5922 29.2629 11.9046 30.4331 11.9046C32.6182 11.9046 33.8669 10.8893 33.8669 9.48284C33.8669 8.15469 32.8524 7.45146 31.2916 7.21729L30.5113 7.139C29.8089 7.06071 29.2629 6.90483 29.2629 6.43613C29.2629 5.88914 29.8089 5.57668 30.6674 5.57668C31.604 5.57668 32.5403 5.96708 33.0085 6.2016L33.7109 4.87345ZM77.254 4.09229C76.3174 4.09229 75.6932 4.56099 75.3029 5.18592V4.24853H73.6641V11.7484H75.3029V7.52976C75.3029 6.2799 75.8492 5.57668 76.8634 5.57668C77.1758 5.57668 77.5661 5.65497 77.8782 5.73291L78.3464 4.17058C78.0343 4.09229 77.5661 4.09229 77.254 4.09229ZM56.3407 7.99846C56.3407 10.264 57.9012 11.9046 60.3206 11.9046C61.4129 11.9046 62.1932 11.6705 62.9734 11.0455L62.1932 9.71737C61.569 10.1861 60.9448 10.4202 60.2424 10.4202C58.9157 10.4202 57.9794 9.48284 57.9794 7.99846C57.9794 6.59237 58.9157 5.65461 60.2424 5.57668C60.9448 5.57668 61.569 5.81085 62.1932 6.2799L62.9734 4.95175C62.1932 4.32646 61.4129 4.09229 60.3206 4.09229C57.9012 4.09229 56.3407 5.73291 56.3407 7.99846ZM71.4794 7.99846V4.24853H69.8407V5.18592C69.2944 4.48305 68.5141 4.09229 67.4996 4.09229C65.3927 4.09229 63.754 5.73291 63.754 7.99846C63.754 10.264 65.3927 11.9046 67.4996 11.9046C68.592 11.9046 69.3726 11.5142 69.8407 10.811V11.7484H71.4794V7.99846ZM65.4706 7.99846C65.4706 6.67031 66.329 5.57668 67.7335 5.57668C69.0601 5.57668 69.9968 6.59237 69.9968 7.99846C69.9968 9.32661 69.0601 10.4202 67.7335 10.4202C66.329 10.3419 65.4706 9.32661 65.4706 7.99846ZM45.8843 4.09229C43.6992 4.09229 42.1383 5.65462 42.1383 7.99846C42.1383 10.3423 43.6988 11.9046 45.9621 11.9046C47.0545 11.9046 48.1472 11.5922 49.0056 10.8893L48.225 9.71737C47.6008 10.1861 46.8206 10.4985 46.0403 10.4985C45.0258 10.4985 44.0113 10.0298 43.777 8.70132H49.3177V8.07675C49.3959 5.65462 47.9915 4.09229 45.8843 4.09229ZM45.8839 5.49838C46.8981 5.49838 47.6008 6.12367 47.7565 7.29559H43.8549C44.0109 6.2799 44.7133 5.49838 45.8839 5.49838ZM86.5396 7.99846V1.27975H84.9009V5.18592C84.3545 4.48305 83.5743 4.09229 82.5598 4.09229C80.4529 4.09229 78.8142 5.73291 78.8142 7.99846C78.8142 10.264 80.4529 11.9046 82.5598 11.9046C83.6525 11.9046 84.4327 11.5142 84.9009 10.811V11.7484H86.5396V7.99846ZM80.5311 7.99846C80.5311 6.67031 81.3892 5.57668 82.794 5.57668C84.1206 5.57668 85.0569 6.59237 85.0569 7.99846C85.0569 9.32661 84.1206 10.4202 82.794 10.4202C81.3892 10.3419 80.5311 9.32661 80.5311 7.99846ZM25.7509 7.99846V4.24853H24.1122V5.18592C23.5658 4.48305 22.7855 4.09229 21.771 4.09229C19.6642 4.09229 18.0255 5.73291 18.0255 7.99846C18.0255 10.264 19.6642 11.9046 21.771 11.9046C22.8637 11.9046 23.644 11.5142 24.1122 10.811V11.7484H25.7509V7.99846ZM19.6642 7.99846C19.6642 6.67031 20.5226 5.57668 21.9271 5.57668C23.2537 5.57668 24.1904 6.59237 24.1904 7.99846C24.1904 9.32661 23.2537 10.4202 21.9271 10.4202C20.5226 10.3419 19.6642 9.32661 19.6642 7.99846Z" fill="#101010"/></svg><svg class="vi" viewBox="0 0 49 15.9" role="img" aria-label="Visa"><path d="M25.3416 5.06271C25.3137 7.26879 27.306 8.49979 28.8068 9.23177C30.3488 9.98271 30.8667 10.4643 30.8606 11.1359C30.8491 12.1637 29.6306 12.6173 28.4904 12.6349C26.5012 12.6658 25.3445 12.0974 24.425 11.6675L23.7083 15.0236C24.6309 15.4491 26.3392 15.8201 28.1107 15.8364C32.269 15.8364 34.9894 13.782 35.0042 10.5969C35.0205 6.55444 29.4174 6.33069 29.4557 4.52384C29.4689 3.97596 29.9913 3.3913 31.1359 3.24264C31.7024 3.16755 33.2664 3.11008 35.0396 3.9273L35.7355 0.680252C34.782 0.332751 33.5564 0 32.0305 0C28.1166 0 25.3638 2.08232 25.3416 5.06271ZM42.4229 0.279686C41.6636 0.279686 41.0237 0.72297 40.7381 1.40322L34.7982 15.5979H38.9535L39.7803 13.3108H44.858L45.3376 15.5979H49L45.8041 0.279686H42.4229ZM43.0042 4.41771L44.2034 10.1699H40.9192L43.0042 4.41771ZM20.3036 0.279878L17.0283 15.5977H20.9879L24.2617 0.279495L20.3036 0.279878ZM14.446 0.279878L10.3246 10.7059L8.6575 1.84076C8.46188 0.851129 7.68936 0.279686 6.83148 0.279686H0.0943633L0 0.724503C1.3831 1.02488 2.95455 1.50935 3.9066 2.02773C4.48924 2.34439 4.65538 2.6212 4.84679 3.37367L8.00442 15.5979H12.1888L18.6039 0.279686L14.446 0.279878Z" fill="#1434CB"/></svg>'
    };
    var WORDMARK = 'M5.76 22.912C4.032 22.912 2.63467 22.3893 1.568 21.344C0.522667 20.2773 0 18.8693 0 17.12V5.76C0 4.01067 0.522667 2.61333 1.568 1.568C2.63467 0.522666 4.032 0 5.76 0C7.50933 0 8.90667 0.522666 9.952 1.568C11.0187 2.61333 11.552 4.01067 11.552 5.76V6.272C11.552 6.48533 11.4453 6.592 11.232 6.592L8.8 6.72C8.58667 6.72 8.48 6.61333 8.48 6.4V5.568C8.48 4.69333 8.224 3.98933 7.712 3.456C7.22133 2.92267 6.57067 2.656 5.76 2.656C4.94933 2.656 4.29867 2.92267 3.808 3.456C3.31733 3.98933 3.072 4.69333 3.072 5.568V17.344C3.072 18.2187 3.31733 18.9227 3.808 19.456C4.29867 19.9893 4.94933 20.256 5.76 20.256C6.57067 20.256 7.22133 19.9893 7.712 19.456C8.224 18.9227 8.48 18.2187 8.48 17.344V16.512C8.48 16.2987 8.58667 16.192 8.8 16.192L11.232 16.32C11.4453 16.32 11.552 16.4267 11.552 16.64V17.12C11.552 18.8693 11.0187 20.2773 9.952 21.344C8.90667 22.3893 7.50933 22.912 5.76 22.912Z M24.7727 22.912C23.0234 22.912 21.6154 22.3787 20.5487 21.312C19.4821 20.2453 18.9487 18.8267 18.9487 17.056V5.888C18.9487 4.11733 19.4821 2.69867 20.5487 1.632C21.6154 0.544 23.0234 0 24.7727 0C26.5434 0 27.9621 0.544 29.0287 1.632C30.1168 2.69867 30.6608 4.11733 30.6608 5.888V17.056C30.6608 18.8267 30.1168 20.2453 29.0287 21.312C27.9621 22.3787 26.5434 22.912 24.7727 22.912ZM24.7727 20.256C25.6261 20.256 26.3088 19.9787 26.8207 19.424C27.3328 18.848 27.5888 18.1013 27.5888 17.184V5.728C27.5888 4.81067 27.3328 4.07467 26.8207 3.52C26.3088 2.944 25.6261 2.656 24.7727 2.656C23.9408 2.656 23.2687 2.944 22.7568 3.52C22.2661 4.07467 22.0208 4.81067 22.0208 5.728V17.184C22.0208 18.1013 22.2661 18.848 22.7568 19.424C23.2687 19.9787 23.9408 20.256 24.7727 20.256Z M44.29 22.912C42.5407 22.912 41.1327 22.336 40.066 21.184C39.0207 20.0107 38.498 18.4747 38.498 16.576V0.575998C38.498 0.362665 38.6047 0.255999 38.818 0.255999H41.25C41.4633 0.255999 41.57 0.362665 41.57 0.575998V16.896C41.57 17.8987 41.8153 18.7093 42.306 19.328C42.818 19.9467 43.4793 20.256 44.29 20.256C45.122 20.256 45.7833 19.9467 46.274 19.328C46.786 18.7093 47.042 17.8987 47.042 16.896V0.575998C47.042 0.362665 47.1487 0.255999 47.362 0.255999H49.794C50.0073 0.255999 50.114 0.362665 50.114 0.575998V16.576C50.114 18.4747 49.5807 20.0107 48.514 21.184C47.4473 22.336 46.0393 22.912 44.29 22.912Z M64.0602 0.223999C65.7029 0.223999 67.0256 0.821332 68.0283 2.016C69.0523 3.18933 69.5642 4.736 69.5642 6.656C69.5642 8.53333 69.0736 10.048 68.0922 11.2C67.1109 12.352 65.8203 12.928 64.2203 12.928H61.2122C61.1269 12.928 61.0842 12.9707 61.0842 13.056V22.336C61.0842 22.5493 60.9776 22.656 60.7642 22.656H58.3322C58.1189 22.656 58.0122 22.5493 58.0122 22.336V0.543999C58.0122 0.330666 58.1189 0.223999 58.3322 0.223999H64.0602ZM63.5802 10.464C64.4549 10.464 65.1589 10.1333 65.6923 9.472C66.2256 8.78933 66.4922 7.872 66.4922 6.72C66.4922 5.54667 66.2256 4.61867 65.6923 3.936C65.1589 3.232 64.4549 2.88 63.5802 2.88H61.2122C61.1269 2.88 61.0842 2.92267 61.0842 3.008V10.336C61.0842 10.4213 61.1269 10.464 61.2122 10.464H63.5802Z M82.3377 22.912C80.5884 22.912 79.1804 22.3787 78.1137 21.312C77.0471 20.2453 76.5137 18.8267 76.5137 17.056V5.888C76.5137 4.11733 77.0471 2.69867 78.1137 1.632C79.1804 0.544 80.5884 0 82.3377 0C84.1084 0 85.5271 0.544 86.5938 1.632C87.6817 2.69867 88.2257 4.11733 88.2257 5.888V17.056C88.2257 18.8267 87.6817 20.2453 86.5938 21.312C85.5271 22.3787 84.1084 22.912 82.3377 22.912ZM82.3377 20.256C83.1911 20.256 83.8737 19.9787 84.3857 19.424C84.8978 18.848 85.1537 18.1013 85.1537 17.184V5.728C85.1537 4.81067 84.8978 4.07467 84.3857 3.52C83.8737 2.944 83.1911 2.656 82.3377 2.656C81.5057 2.656 80.8337 2.944 80.3217 3.52C79.8311 4.07467 79.5857 4.81067 79.5857 5.728V17.184C79.5857 18.1013 79.8311 18.848 80.3217 19.424C80.8337 19.9787 81.5057 20.256 82.3377 20.256Z M105.247 0.575998C105.247 0.362665 105.354 0.255999 105.567 0.255999H107.967C108.18 0.255999 108.287 0.362665 108.287 0.575998V22.336C108.287 22.5493 108.18 22.656 107.967 22.656H105.215C105.044 22.656 104.927 22.5707 104.863 22.4L99.423 7.776C99.4017 7.73333 99.3697 7.72267 99.327 7.744C99.2843 7.744 99.263 7.76533 99.263 7.808L99.295 22.336C99.295 22.5493 99.1883 22.656 98.975 22.656H96.543C96.3297 22.656 96.223 22.5493 96.223 22.336V0.575998C96.223 0.362665 96.3297 0.255999 96.543 0.255999H99.263C99.4337 0.255999 99.551 0.341332 99.615 0.511999L105.087 15.136C105.108 15.2 105.14 15.232 105.183 15.232C105.226 15.2107 105.247 15.168 105.247 15.104V0.575998Z M122.046 22.912C120.318 22.912 118.921 22.3893 117.854 21.344C116.809 20.2773 116.286 18.8693 116.286 17.12V5.76C116.286 4.01067 116.809 2.61333 117.854 1.568C118.921 0.522666 120.318 0 122.046 0C123.796 0 125.193 0.522666 126.238 1.568C127.305 2.61333 127.838 4.01067 127.838 5.76V6.272C127.838 6.48533 127.732 6.592 127.518 6.592L125.086 6.72C124.873 6.72 124.766 6.61333 124.766 6.4V5.568C124.766 4.69333 124.51 3.98933 123.998 3.456C123.508 2.92267 122.857 2.656 122.046 2.656C121.236 2.656 120.585 2.92267 120.094 3.456C119.604 3.98933 119.358 4.69333 119.358 5.568V17.344C119.358 18.2187 119.604 18.9227 120.094 19.456C120.585 19.9893 121.236 20.256 122.046 20.256C122.857 20.256 123.508 19.9893 123.998 19.456C124.51 18.9227 124.766 18.2187 124.766 17.344V16.512C124.766 16.2987 124.873 16.192 125.086 16.192L127.518 16.32C127.732 16.32 127.838 16.4267 127.838 16.64V17.12C127.838 18.8693 127.305 20.2773 126.238 21.344C125.193 22.3893 123.796 22.912 122.046 22.912Z M141.315 22.912C139.566 22.912 138.158 22.336 137.091 21.184C136.046 20.0107 135.523 18.4747 135.523 16.576V0.575998C135.523 0.362665 135.63 0.255999 135.843 0.255999H138.275C138.488 0.255999 138.595 0.362665 138.595 0.575998V16.896C138.595 17.8987 138.84 18.7093 139.331 19.328C139.843 19.9467 140.504 20.256 141.315 20.256C142.147 20.256 142.808 19.9467 143.299 19.328C143.811 18.7093 144.067 17.8987 144.067 16.896V0.575998C144.067 0.362665 144.174 0.255999 144.387 0.255999H146.819C147.032 0.255999 147.139 0.362665 147.139 0.575998V16.576C147.139 18.4747 146.606 20.0107 145.539 21.184C144.472 22.336 143.064 22.912 141.315 22.912Z M160.537 22.912C158.809 22.912 157.412 22.3893 156.345 21.344C155.3 20.2773 154.777 18.8693 154.777 17.12V5.76C154.777 4.01067 155.3 2.61333 156.345 1.568C157.412 0.522666 158.809 0 160.537 0C162.287 0 163.684 0.522666 164.729 1.568C165.796 2.61333 166.329 4.01067 166.329 5.76V6.272C166.329 6.48533 166.223 6.592 166.009 6.592L163.577 6.72C163.364 6.72 163.257 6.61333 163.257 6.4V5.568C163.257 4.69333 163.001 3.98933 162.49 3.456C161.999 2.92267 161.348 2.656 160.537 2.656C159.727 2.656 159.076 2.92267 158.585 3.456C158.095 3.98933 157.85 4.69333 157.85 5.568V17.344C157.85 18.2187 158.095 18.9227 158.585 19.456C159.076 19.9893 159.727 20.256 160.537 20.256C161.348 20.256 161.999 19.9893 162.49 19.456C163.001 18.9227 163.257 18.2187 163.257 17.344V16.512C163.257 16.2987 163.364 16.192 163.577 16.192L166.009 16.32C166.223 16.32 166.329 16.4267 166.329 16.64V17.12C166.329 18.8693 165.796 20.2773 164.729 21.344C163.684 22.3893 162.287 22.912 160.537 22.912Z M174.494 22.656C174.281 22.656 174.174 22.5493 174.174 22.336V0.575998C174.174 0.362665 174.281 0.255999 174.494 0.255999H176.926C177.14 0.255999 177.246 0.362665 177.246 0.575998V10.176C177.246 10.24 177.268 10.2827 177.31 10.304C177.353 10.304 177.385 10.272 177.406 10.208L182.846 0.48C182.953 0.330666 183.081 0.255999 183.23 0.255999H185.854C185.982 0.255999 186.068 0.298665 186.11 0.383999C186.153 0.447999 186.142 0.533333 186.078 0.639999L181.15 9.536C181.129 9.6 181.129 9.664 181.15 9.728L186.494 22.272L186.526 22.4C186.526 22.5707 186.43 22.656 186.238 22.656H183.582C183.412 22.656 183.294 22.5707 183.23 22.4L179.07 12.416C179.049 12.3093 178.996 12.2987 178.91 12.384L177.278 14.976C177.257 14.9973 177.246 15.0507 177.246 15.136V22.336C177.246 22.5493 177.14 22.656 176.926 22.656H174.494Z M198.53 22.912C196.781 22.912 195.373 22.3787 194.306 21.312C193.24 20.2453 192.706 18.8267 192.706 17.056V5.888C192.706 4.11733 193.24 2.69867 194.306 1.632C195.373 0.544 196.781 0 198.53 0C200.301 0 201.72 0.544 202.786 1.632C203.874 2.69867 204.418 4.11733 204.418 5.888V17.056C204.418 18.8267 203.874 20.2453 202.786 21.312C201.72 22.3787 200.301 22.912 198.53 22.912ZM198.53 20.256C199.384 20.256 200.066 19.9787 200.578 19.424C201.09 18.848 201.346 18.1013 201.346 17.184V5.728C201.346 4.81067 201.09 4.07467 200.578 3.52C200.066 2.944 199.384 2.656 198.53 2.656C197.698 2.656 197.026 2.944 196.514 3.52C196.024 4.07467 195.778 4.81067 195.778 5.728V17.184C195.778 18.1013 196.024 18.848 196.514 19.424C197.026 19.9787 197.698 20.256 198.53 20.256Z M217.792 22.912C216.042 22.912 214.634 22.3787 213.568 21.312C212.501 20.2453 211.967 18.8267 211.967 17.056V5.888C211.967 4.11733 212.501 2.69867 213.568 1.632C214.634 0.544 216.042 0 217.792 0C219.562 0 220.981 0.544 222.048 1.632C223.135 2.69867 223.68 4.11733 223.68 5.888V17.056C223.68 18.8267 223.135 20.2453 222.048 21.312C220.981 22.3787 219.562 22.912 217.792 22.912ZM217.792 20.256C218.645 20.256 219.327 19.9787 219.839 19.424C220.351 18.848 220.607 18.1013 220.607 17.184V5.728C220.607 4.81067 220.351 4.07467 219.839 3.52C219.327 2.944 218.645 2.656 217.792 2.656C216.96 2.656 216.287 2.944 215.775 3.52C215.285 4.07467 215.04 4.81067 215.04 5.728V17.184C215.04 18.1013 215.285 18.848 215.775 19.424C216.287 19.9787 216.96 20.256 217.792 20.256Z M240.701 0.575998C240.701 0.362665 240.807 0.255999 241.021 0.255999H243.421C243.634 0.255999 243.741 0.362665 243.741 0.575998V22.336C243.741 22.5493 243.634 22.656 243.421 22.656H240.669C240.498 22.656 240.381 22.5707 240.317 22.4L234.877 7.776C234.855 7.73333 234.823 7.72267 234.781 7.744C234.738 7.744 234.717 7.76533 234.717 7.808L234.749 22.336C234.749 22.5493 234.642 22.656 234.429 22.656H231.997C231.783 22.656 231.677 22.5493 231.677 22.336V0.575998C231.677 0.362665 231.783 0.255999 231.997 0.255999H234.717C234.887 0.255999 235.005 0.341332 235.069 0.511999L240.541 15.136C240.562 15.2 240.594 15.232 240.637 15.232C240.679 15.2107 240.701 15.168 240.701 15.104V0.575998Z';

    function wordmark() {
        return '<svg viewBox="0 0 243.741 22.912" role="img" aria-label="CouponCuckoon"><path d="' + WORDMARK + '"/></svg>';
    }

    /* chrome: nav, menu, currency, footer and cookies, the same on every page */
    var LINKS = [
        ['index.html', 'Home', 'home'],
        ['gift-cards.html', 'Shop gift cards', 'gift-cards'],
        ['sell.html', 'Sell a gift card', 'sell'],
        ['about.html', 'About', 'about'],
        ['faq.html', 'FAQ', 'faq'],
        ['contact.html', 'Contact', 'contact']
    ];
    var ADDRESS = '20 Example Street, London, EC1A 1BB',
        EMAIL = 'hello@couponcuckoon.co';

    function buildChrome() {
        var nav = document.createElement('header');
        nav.className = 'nav';
        nav.id = 'nav';
        nav.innerHTML =
            '<button class="burger" type="button" aria-expanded="false" aria-controls="menu"><i aria-hidden="true"></i><b>Menu</b><span class="hd">Open the menu</span></button>' +
            '<a class="wm" href="index.html" aria-label="CouponCuckoon home">' + wordmark() + '</a>' +
            '<div class="act"><button class="lk" type="button" data-cur-open aria-expanded="false" aria-controls="currency"></button><a class="lk" data-acct href="log-in.html"></a>' +
            '<a class="bagl" href="bag.html" aria-label="Bag">' + ICON.bag + '<span data-count>0</span></a></div>';
        var menu = document.createElement('div');
        menu.className = 'drop';
        menu.id = 'menu';
        menu.setAttribute('aria-hidden', 'true');
        menu.innerHTML =
            '<div class="menu-body"><nav class="menu-links" aria-label="Main">' + LINKS.map(function(l, i) {
                return '<a class="mi" style="--d:' + i + '" href="' + l[0] + '"' + (l[2] === page ? ' aria-current="page"' : '') + '>' + l[1] + '<i aria-hidden="true">' + ICON.right + '</i></a>';
            }).join('') + '</nav><div class="menu-pic mi"><img src="assets/img/menu.webp" width="1728" height="1074" alt="A woman in an oxblood coat and hat on a city street"></div></div>' +
            '<div class="menu-acct mi" style="--d:6"><a class="lk" data-acct href="log-in.html"></a><button class="lk" type="button" data-cur-open aria-controls="currency"></button></div>' +
            '<div class="menu-foot"><span class="mi lbl" style="--d:7;color:var(--black)">Get in touch</span><span class="mi" style="--d:8">' + EMAIL + '</span><span class="mi" style="--d:9">' + ADDRESS + '</span></div>';
        var cur = document.createElement('div');
        cur.className = 'drop';
        cur.id = 'currency';
        cur.setAttribute('aria-hidden', 'true');
        cur.innerHTML = '<div class="cur-body"><div class="mi"><h2 class="h4">Pick your currency</h2><p class="b-r muted">This is what you pay in. The card itself stays in the currency it was issued in.</p></div>' +
            '<div class="cur-opts" role="radiogroup" aria-label="Currency">' + CURRENCIES.map(function(c, i) {
                return '<button class="cur-opt mi" style="--d:' + (i + 1) + '" type="button" role="radio" aria-checked="false" data-cur="' + c.code + '"><b>' + c.sign + '</b><div><span>' + c.code + '</span><small>' + c.name + '</small></div></button>';
            }).join('') + '</div></div>';
        var shade = document.createElement('div');
        shade.className = 'shade';
        shade.setAttribute('data-close-sheet', '');
        var foot = document.createElement('footer');
        foot.className = 'foot';
        foot.setAttribute('data-tone', 'dark');
        foot.innerHTML =
            '<div class="foot-top"><a class="wm" href="index.html" aria-label="CouponCuckoon home">' + wordmark() + '</a><div class="foot-cols">' +
            '<div><h2>Get in touch</h2><span>' + EMAIL + '</span><span>' + ADDRESS + '</span></div>' +
            '<div><h2>Shop</h2><a href="gift-cards.html">Gift cards</a><a href="sell.html">Sell a gift card</a><a href="about.html#how-it-works">How it works</a></div>' +
            '<div><h2>Company</h2><a href="about.html">About</a><a href="faq.html">FAQ</a><a href="contact.html">Contact</a></div>' +
            '<div><h2>Legal</h2><a href="terms.html">Terms and conditions</a><a href="privacy.html">Privacy policy</a><button type="button" data-cookies>Cookie settings</button></div>' +
            '</div></div><div class="foot-base"><hr><div class="foot-row"><span>© 2026 CouponCuckoon.Co</span><div class="pay"><em>We take</em><span class="marks">' + ICON.pay + '</span></div></div></div>';
        var tip = document.createElement('div');
        tip.className = 'tip';
        tip.id = 'tip';
        tip.setAttribute('role', 'status');
        var body = document.body,
            main = $('main');
        body.insertBefore(nav, body.firstChild);
        body.insertBefore(shade, nav.nextSibling);
        body.insertBefore(menu, shade.nextSibling);
        body.insertBefore(cur, menu.nextSibling);
        if (main) main.after(foot);
        else body.appendChild(foot);
        body.appendChild(tip);
        buildCookies();
    }

    function paintNav() {
        var c = CURRENCIES.filter(function(x) {
            return x.code === state.cur;
        })[0];
        $$('[data-cur-open]').forEach(function(b) {
            b.textContent = c.code + ' ' + c.sign;
        });
        $$('[data-acct]').forEach(function(a) {
            a.textContent = state.auth ? 'Account' : 'Log in';
            a.href = state.auth ? 'details.html' : 'log-in.html' + (/^(bag|checkout)$/.test(page) ? '?next=' + page + '.html' : '');
        });
        $$('.cur-opt').forEach(function(b) {
            b.setAttribute('aria-checked', String(b.dataset.cur === state.cur));
        });
        paintCount(false);
    }

    function paintCount(bump) {
        $$('[data-count]').forEach(function(c) {
            c.textContent = state.bag.length;
            if (!bump) return;
            var host = c.closest('a');
            host.classList.remove('bump');
            void host.offsetWidth;
            host.classList.add('bump');
        });
    }

    // the sheets drop from the top; the currency closes on a pick
    var openSheet = null,
        lastFocus = null;

    function setSheet(id) {
        var nav = $('#nav');
        if (id === openSheet) id = null;
        if (openSheet) {
            var old = $('#' + openSheet);
            old.classList.remove('on');
            old.setAttribute('aria-hidden', 'true');
        }
        openSheet = id;
        document.body.classList.toggle('sheet-open', !!id);
        nav.classList.toggle('sheet', !!id);
        nav.classList.toggle('cur', id === 'currency');
        $('.burger', nav).setAttribute('aria-expanded', String(id === 'menu'));
        $('.burger .hd', nav).textContent = id ? 'Close' : 'Open the menu';
        $$('[data-cur-open]').forEach(function(b) {
            b.setAttribute('aria-expanded', String(id === 'currency'));
        });
        if (id) {
            lastFocus = document.activeElement;
            var s = $('#' + id);
            s.classList.add('on');
            s.setAttribute('aria-hidden', 'false');
            wheel.on = false;
            setTimeout(function() {
                var f = $(id === 'currency' ? '.cur-opt[aria-checked="true"]' : '.menu-links a', s);
                if (f) f.focus({
                    preventScroll: true
                });
            }, 60);
        } else if (lastFocus && lastFocus.focus) lastFocus.focus({
            preventScroll: true
        });
        tone();
    }

    /* cookies: nothing optional runs before a yes, and nothing ever does after Reject all */
    var KINDS = ['analytics'],
        waiting = [],
        consent = null,
        ckTimer;
    try {
        consent = JSON.parse(sessionStorage.getItem(CONSENT_KEY));
    } catch (e) {}
    if (query.has('nocookies') && !consent) consent = {
        analytics: false
    };

    function runWaiting() {
        waiting = waiting.filter(function(w) {
            if (!consent || !consent[w[0]]) return true;
            w[1]();
            return false;
        });
    }

    function buildCookies() {
        var ck = document.createElement('section');
        ck.className = 'ck';
        ck.id = 'ck';
        ck.setAttribute('aria-label', 'Cookies');
        ck.inert = true;
        ck.innerHTML = '<div class="piece"><div class="copy"><div><h2>Cookies, before you shop</h2><p>The shop needs a few cookies to hold your bag and take you through checkout. We would also like to count visits, and that one is up to you. Read the <a href="cookie-policy.html">cookie policy</a>.</p></div>' +
            '<div class="two"><button class="btn white" type="button" data-all="1">Accept all</button><button class="btn white" type="button" data-all="0">Reject all</button></div></div></div>' +
            '<button class="slice" type="button" data-cookies>' + ICON.right + '<b>Manage settings</b></button>';
        var cks = document.createElement('div');
        cks.className = 'pop cks';
        cks.id = 'cookie-settings';
        cks.setAttribute('role', 'dialog');
        cks.setAttribute('aria-modal', 'true');
        cks.setAttribute('aria-labelledby', 'cks-t');
        cks.innerHTML = '<div class="card"><div class="side"><div><h2 class="h4" id="cks-t">Cookie settings</h2><p>Pick what we may use, then save it. The link at the foot of every page brings you back.</p></div><a href="cookie-policy.html">Read the cookie policy</a></div>' +
            '<div class="rows"><div><div class="row"><div class="t"><h3 class="hs">Strictly necessary</h3><span class="tog locked"><span>Always on</span><i aria-hidden="true"></i></span></div><p class="b-s muted">These hold your bag and your currency, keep you logged in and see you through checkout.</p></div><hr class="rule" style="margin:24px 0">' +
            '<div class="row"><div class="t"><h3 class="hs" id="ck-analytics">Analytics</h3><button class="tog" type="button" role="switch" aria-checked="false" aria-labelledby="ck-analytics" data-kind="analytics"><span>Off</span><i aria-hidden="true"></i></button></div><p class="b-s muted">These count visits and show us which pages need work. They do not tell us who you are.</p></div></div>' +
            '<div class="btns"><button class="btn" type="button" data-save>Save my choices</button><button class="btn light" type="button" data-all="1">Accept all</button><button class="btn light" type="button" data-all="0">Reject all</button></div></div>' +
            '<button class="x" type="button" data-close aria-label="Close">' + ICON.close + '</button></div>';
        document.body.insertBefore(ck, document.body.firstChild);
        document.body.appendChild(cks);
        cks.addEventListener('cc:closed', function() {
            document.body.classList.remove('ck-hold');
        });
        $$('.tog[data-kind]', cks).forEach(function(t) {
            t.addEventListener('click', function() {
                setTog(t, t.getAttribute('aria-checked') !== 'true');
            });
        });
        $('[data-save]', cks).addEventListener('click', function() {
            var c = {};
            $$('.tog[data-kind]', cks).forEach(function(t) {
                c[t.dataset.kind] = t.getAttribute('aria-checked') === 'true';
            });
            choose(c);
        });
        $$('[data-all]').forEach(function(b) {
            b.addEventListener('click', function() {
                choose(all(b.dataset.all === '1'));
            });
        });
    }

    function setTog(t, on) {
        t.setAttribute('aria-checked', String(on));
        t.firstElementChild.textContent = on ? 'On' : 'Off';
    }

    function all(v) {
        var c = {};
        KINDS.forEach(function(k) {
            c[k] = v;
        });
        return c;
    }

    function placeBanner() {
        var ck = $('#ck');
        if (!ck) return;
        var wide = innerWidth <= 760;
        if (!wide) {
            var words = $('[data-hero-words]');
            if (words) {
                var r = words.getBoundingClientRect();
                wide = r.left < 56 + 600 + 24 && r.bottom > innerHeight - 56 - 268 - 24;
            }
        }
        ck.classList.toggle('wide', wide);
    }

    function showBanner(on) {
        var ck = $('#ck');
        if (!ck) return;
        if (on) {
            placeBanner();
            ck.classList.remove('go');
            ck.classList.add('on');
            ck.inert = false;
        } else if (ck.classList.contains('on')) {
            ck.classList.add('go');
            ck.inert = true;
            setTimeout(function() {
                ck.classList.remove('on', 'go');
            }, still ? 0 : 1100);
        }
    }

    function offerCookies() {
        clearTimeout(ckTimer);
        if (consent) return;
        ckTimer = setTimeout(function() {
            showBanner(true);
        }, still ? 0 : 2800);
    }

    function choose(c) {
        consent = c;
        clearTimeout(ckTimer);
        try {
            sessionStorage.setItem(CONSENT_KEY, JSON.stringify(c));
        } catch (e) {}
        runWaiting();
        showBanner(false);
        popup.close('cookie-settings');
    }

    function openCookieSettings() {
        $$('#cookie-settings .tog[data-kind]').forEach(function(t) {
            setTog(t, !!(consent && consent[t.dataset.kind]));
        });
        document.body.classList.add('ck-hold');
        popup.open('cookie-settings');
    }

    /* popups: over the live page, focus trapped, closed by the cross, Escape or a click outside */
    var popup = (function() {
        var stack = [],
            back = [];

        function focusables(el) {
            return $$('a[href],button:not([disabled]),input:not([type=hidden]):not([disabled]),select,textarea,[tabindex]:not([tabindex="-1"])', el).filter(function(x) {
                return x.offsetParent !== null;
            });
        }

        function open(id) {
            var el = document.getElementById(id);
            if (!el || el.classList.contains('on')) return;
            back.push(document.activeElement);
            stack.push(el);
            wheel.on = false;
            el.classList.add('on');
            el.removeAttribute('aria-hidden');
            document.documentElement.style.overflow = 'hidden';
            setTimeout(function() {
                var f = focusables($('.card', el) || el);
                if (f[0]) f[0].focus({
                    preventScroll: true
                });
            }, 80);
        }

        function close(id) {
            var el = id ? document.getElementById(id) : stack[stack.length - 1];
            if (!el || !el.classList.contains('on')) return;
            el.classList.remove('on');
            el.setAttribute('aria-hidden', 'true');
            var i = stack.indexOf(el);
            stack.splice(i, 1);
            var f = back.splice(i, 1)[0];
            if (!stack.length) document.documentElement.style.overflow = '';
            el.dispatchEvent(new CustomEvent('cc:closed'));
            if (f && f.focus) f.focus({
                preventScroll: true
            });
        }
        document.addEventListener('click', function(e) {
            var top = stack[stack.length - 1];
            if (!top) return;
            if (e.target === top || e.target.closest('[data-close]')) close();
        });
        document.addEventListener('keydown', function(e) {
            var top = stack[stack.length - 1];
            if (!top) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                close();
                return;
            }
            if (e.key !== 'Tab') return;
            var f = focusables($('.card', top) || top);
            if (!f.length) return;
            if (e.shiftKey && document.activeElement === f[0]) {
                e.preventDefault();
                f[f.length - 1].focus();
            } else if (!e.shiftKey && document.activeElement === f[f.length - 1]) {
                e.preventDefault();
                f[0].focus();
            }
        });
        return {
            open: open,
            close: close,
            top: function() {
                return stack[stack.length - 1];
            }
        };
    })();

    /* smooth wheel: mouse wheels only, trackpads and touch stay native */
    var wheel = {
        on: false,
        y: 0
    };
    addEventListener('wheel', function(e) {
        if (reduced || e.ctrlKey || e.defaultPrevented || openSheet || popup.top()) return;
        if (e.target.closest && e.target.closest('[data-own-wheel]')) return;
        var notch = e.deltaMode === 1 || (Math.abs(e.deltaY) >= 50 && Math.abs(e.deltaY) % 1 === 0 && !e.deltaX);
        if (!notch) {
            wheel.on = false;
            return;
        }
        e.preventDefault();
        if (!wheel.on) {
            wheel.y = scrollY;
            wheel.on = true;
        }
        wheel.y = clamp(wheel.y + e.deltaY * (e.deltaMode === 1 ? 36 : 1), 0, document.documentElement.scrollHeight - innerHeight);
    }, {
        passive: false
    });
    addEventListener('keydown', function() {
        wheel.on = false;
    });
    addEventListener('pointerdown', function() {
        wheel.on = false;
    });

    /* the nav takes its tone from the section beneath it */
    function tone() {
        var nav = $('#nav');
        if (!nav) return;
        if (openSheet) {
            nav.classList.remove('light', 'dim');
            return;
        }
        var bar = nav.offsetHeight / 2,
            now = 'light';
        var phone = innerWidth <= 760;
        $$('[data-tone],[data-tone-m]').forEach(function(s) {
            var r = s.getBoundingClientRect(),
                t = (phone && s.dataset.toneM) || s.dataset.tone;
            if (!t) return;
            if (t === 'pic' && r.top < -8) t = 'dark';
            if (r.top <= bar && r.bottom > bar) now = t;
        });
        nav.classList.toggle('light', now === 'light');
        nav.classList.toggle('dim', now === 'dark');
    }

    /* a small copy of the card travels to the bag on an arc */
    function flyToBag(node, done) {
        var bag = $('#nav .bagl'),
            a = node.getBoundingClientRect(),
            b = bag.getBoundingClientRect();
        var c = node.cloneNode(true);
        c.removeAttribute('id');
        c.classList.add('fly');
        c.style.cssText += ';left:' + a.left + 'px;top:' + a.top + 'px;width:' + a.width + 'px;height:' + a.height + 'px;--w:' + a.width + 'px;transform-origin:50% 50%';
        document.body.appendChild(c);
        var dx = b.left + b.width / 2 - a.left - a.width / 2,
            dy = b.top + b.height / 2 - a.top - a.height / 2,
            frames = [];
        for (var i = 0; i <= 24; i++) {
            var t = i / 24,
                lift = Math.sin(t * Math.PI) * -110;
            frames.push({
                transform: 'translate(' + dx * t + 'px,' + (dy * t * t + lift * (1 - t)) + 'px) rotate(' + (-12 * t) + 'deg) scale(' + (1 - .94 * t) + ')',
                opacity: t > .92 ? 0 : 1
            });
        }
        c.animate(frames, {
            duration: 1100,
            easing: 'cubic-bezier(.45,0,.25,1)'
        }).onfinish = function() {
            c.remove();
            done();
        };
    }

    /* reveals, image fades and pictures that drift in their frames */
    var io = 'IntersectionObserver' in window ? new IntersectionObserver(function(list) {
        list.forEach(function(e) {
            if (!e.isIntersecting) return;
            e.target.classList.add('in');
            io.unobserve(e.target);
            e.target.dispatchEvent(new CustomEvent('cc:in'));
        });
    }, {
        threshold: 0,
        rootMargin: '0px 0px -12% 0px'
    }) : null;

    function watch(root) {
        $$('[data-in]', root).forEach(function(el) {
            if (still || !io) el.classList.add('in');
            else io.observe(el);
        });
        $$('img.ldimg', root).forEach(function(img) {
            var on = function() {
                img.classList.add('on');
            };
            if (img.complete && img.naturalWidth) on();
            else {
                img.addEventListener('load', on, {
                    once: true
                });
                img.addEventListener('error', on, {
                    once: true
                });
            }
        });
    }
    var drifts = [];

    function collectDrifts() {
        drifts = $$('.par[data-par]').map(function(p) {
            return {
                p: p,
                box: p.parentNode,
                k: +p.dataset.par
            };
        });
    }

    function drift() {
        drifts.forEach(function(q) {
            var r = q.box.getBoundingClientRect();
            if (r.bottom < -80 || r.top > innerHeight + 80) return;
            var room = r.height * .075,
                y = clamp((r.top + r.height / 2 - innerHeight / 2) * q.k, -room, room);
            q.p.style.transform = 'translate3d(0,' + y.toFixed(1) + 'px,0)';
        });
    }

    /* forms: the eye on every password, errors under the field */
    function wireForms(root) {
        $$('input[type=password]', root).forEach(function(inp) {
            if (inp.dataset.eye) return;
            inp.dataset.eye = '1';
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'eye';
            b.setAttribute('aria-label', 'Show password');
            b.innerHTML = ICON.eye;
            b.addEventListener('click', function() {
                var show = inp.type === 'password';
                inp.type = show ? 'text' : 'password';
                b.innerHTML = show ? ICON.eyeOff : ICON.eye;
                b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
            inp.after(b);
        });
        $$('.input select', root).forEach(function(s) {
            if (!s.nextElementSibling) s.insertAdjacentHTML('afterend', ICON.chev);
        });
    }

    function fieldError(field, text) {
        var f = field.closest('.field,.tick');
        if (!f) return;
        f.classList.toggle('err', !!text);
        var m = $('.msg', f);
        if (!m && text) {
            m = document.createElement('p');
            m.className = 'msg';
            m.id = (field.id || 'f' + Math.random().toString(36).slice(2)) + '-msg';
            f.appendChild(m);
        }
        if (m) {
            m.textContent = text || '';
            if (text) field.setAttribute('aria-describedby', m.id);
            else field.removeAttribute('aria-describedby');
        }
        field.setAttribute('aria-invalid', String(!!text));
    }

    /* links: page changes crossfade; a fallback where the browser cannot */
    var hasVT = 'onpagereveal' in window && location.protocol !== 'file:';
    // each page opts in from its head, before the first paint: a crossfade where the browser allows it, a fade out and in opened from the disk
    function go(href) {
        if (hasVT || reduced) {
            location.href = href;
            return;
        }
        document.documentElement.classList.add('leave');
        setTimeout(function() {
            location.href = href;
        }, 300);
    }
    addEventListener('pageshow', function() {
        document.documentElement.classList.remove('leave');
        requestAnimationFrame(function() {
            document.documentElement.classList.add('shown');
        });
    });
    var tipT;

    function showTip(el, text) {
        var tip = $('#tip');
        tip.textContent = text;
        tip.classList.add('on');
        var r = el.getBoundingClientRect(),
            top = r.top - tip.offsetHeight - 10;
        if (top < 8) top = r.bottom + 10;
        tip.style.left = clamp(r.left + r.width / 2 - tip.offsetWidth / 2, 8, innerWidth - tip.offsetWidth - 8) + 'px';
        tip.style.top = top + 'px';
        clearTimeout(tipT);
        tipT = setTimeout(function() {
            tip.classList.remove('on');
        }, 1600);
    }
    document.addEventListener('click', function(e) {
        var t = e.target;
        if (t.closest('.burger')) {
            setSheet(openSheet === 'currency' && innerWidth <= 760 ? 'currency' : 'menu');
            return;
        }
        if (t.closest('[data-cur-open]')) {
            e.preventDefault();
            setSheet('currency');
            return;
        }
        if (t.closest('[data-close-sheet]')) {
            setSheet(null);
            return;
        }
        var opt = t.closest('.cur-opt');
        if (opt) {
            setCurrency(opt.dataset.cur);
            setTimeout(function() {
                setSheet(null);
            }, still ? 0 : 260);
            return;
        }
        if (t.closest('[data-cookies]')) {
            e.preventDefault();
            openCookieSettings();
            return;
        }
        if (t.closest('[data-logout]')) {
            e.preventDefault();
            signOut();
            return;
        }
        var a = t.closest('a[href]');
        if (!a) return;
        if (a.hasAttribute('data-unbuilt')) {
            e.preventDefault();
            showTip(a, a.dataset.unbuilt || 'Not part of the prototype');
            return;
        }
        var href = a.getAttribute('href');
        if (/^(mailto|tel):/.test(href)) {
            e.preventDefault();
            showTip(a, 'Email opens in the live site');
            return;
        }
        if (href.charAt(0) === '#' || a.target || e.metaKey || e.ctrlKey || e.shiftKey || e.button) return;
        var here = location.pathname.split('/').pop() || 'index.html';
        if (href.split('#')[0] === here && href.indexOf('#') > -1) {
            if (openSheet) setSheet(null);
            return;
        }
        if (openSheet) setSheet(null);
        if (!hasVT && !reduced) {
            e.preventDefault();
            go(href);
        }
    });
    addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && openSheet && !popup.top()) setSheet(null);
    });

    /* one loop for everything that follows the scroll */
    var frames = [];

    function onFrame(fn) {
        frames.push(fn);
    }
    (function loop(now) {
        now = now || performance.now();
        tick.dt = clamp((now - tick.last) / 1000, .001, .05);
        tick.last = now;
        if (wheel.on) {
            var d = wheel.y - scrollY;
            if (Math.abs(d) < .6) wheel.on = false;
            else {
                var by = d * per(CC.tune.smooth);
                scrollTo(0, scrollY + (Math.abs(by) < 1 ? Math.sign(d) : by));
            }
        }
        tone();
        if (!still) drift();
        frames.forEach(function(f) {
            f(now);
        });
        requestAnimationFrame(loop);
    })();
    addEventListener('resize', function() {
        placeBanner();
    });

    /* the console */
    var CC = window.CC = {
        version: function() {
            return VERSION + ' ' + BUILT;
        },
        state: function() {
            return JSON.parse(JSON.stringify(state));
        },
        currency: function(code) {
            return code ? setCurrency(String(code).toUpperCase()) : state.cur;
        },
        pay: pay,
        consent: {
            get: function() {
                return consent;
            },
            run: function(kind, fn) {
                waiting.push([kind, fn]);
                runWaiting();
            },
            reset: function() {
                consent = null;
                try {
                    sessionStorage.removeItem(CONSENT_KEY);
                } catch (e) {}
                offerCookies();
            }
        },
        tune: {
            smooth: .1,
            inset: 34,
            scale: .96,
            range: 500,
            radius: 14,
            tilt: 9,
            lift: .34,
            open: 2600,
            glide: .5
        },
        // shared with the pages
        $: $,
        $$: $$,
        clamp: clamp,
        span: span,
        ease: ease,
        easy: easy,
        glide: glide,
        per: per,
        tick: tick,
        esc: esc,
        still: still,
        reduced: reduced,
        query: query,
        RATES: RATES,
        CURRENCIES: CURRENCIES,
        REGIONS: REGIONS,
        SIGN: SIGN,
        CODE: CODE,
        ACCOUNT: ACCOUNT,
        RECIPIENT: RECIPIENT,
        DEMO_BAG: DEMO_BAG,
        ORDER_NO: ORDER_NO,
        penny: penny,
        conv: conv,
        money: money,
        face: face,
        cardValue: cardValue,
        figures: figures,
        cardName: cardName,
        brands: BRANDS,
        brand: function(s) {
            return BY_SLUG[s] || null;
        },
        card: function(c) {
            return BY_CODE[c] || null;
        },
        cardCurrencies: cardCurrencies,
        cardsFor: cardsFor,
        best: best,
        pick: pick,
        cardHtml: cardHtml,
        markSvg: markSvg,
        logoSvg: logoSvg,
        wordmark: wordmark,
        icon: ICON,
        bag: function() {
            return state.bag.slice();
        },
        setBag: setBag,
        addLine: addLine,
        totals: totals,
        lineFigures: lineFigures,
        applyCode: applyCode,
        dropCode: dropCode,
        orders: orders,
        order: order,
        sells: sells,
        addSell: addSell,
        auth: function() {
            return state.auth;
        },
        signIn: signIn,
        signOut: signOut,
        requireAuth: requireAuth,
        nextPage: nextPage,
        seen: function(k, v) {
            if (v === undefined) return state.seen[k];
            state.seen[k] = v;
            save();
        },
        paintMoney: paintMoney,
        rollTo: rollTo,
        count: count,
        watch: watch,
        wireForms: wireForms,
        fieldError: fieldError,
        collectDrifts: collectDrifts,
        popup: popup,
        sheet: setSheet,
        tip: showTip,
        go: go,
        onFrame: onFrame,
        flyToBag: flyToBag,
        placeBanner: placeBanner
    };

    /* start */
    if (/^(details|orders|sell-requests|payment-complete|payment-failed)$/.test(page)) requireAuth();
    if (page === 'checkout' && query.get('pay') === 'fail') {
        location.replace('payment-failed.html');
        return;
    }
    if (page === 'checkout' && !state.auth) {
        location.replace('log-in.html?next=checkout.html');
        return;
    }
    // a printed document such as the invoice carries no chrome
    if (document.body.dataset.chrome !== 'none')
        //buildChrome();
        paintNav();
    paintMoney();
    wireForms();
    watch();
    collectDrifts();
    document.dispatchEvent(new CustomEvent('cc:ready'));
    offerCookies();
    console.log('CC ' + CC.version());
})();