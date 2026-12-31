(function() {
    var C = window.CC,
        $ = C.$,
        $$ = C.$$,
        esc = C.esc,
        still = C.still,
        clamp = C.clamp;
    var mobile = function() {
        return innerWidth <= 760;
    };

    var FALLBACK = 'ikea',
        SETTLE_MS = 2200;
    var MORE = ['h-and-m', 'adidas', 'amazon', 'starbucks', 'nike', 'ikea'];
    // one photo per category, shared by every brand in it: the file, its place on desktop (x, y) and on a phone (x), and its words
    var PHOTOS = {
        'Home and garden': ['home-and-garden', 50, 50, 100, 'A lit floor lamp and a leather armchair against an oxblood wall'],
        'Fashion': ['fashion', 50, 40, 100, 'A navy jacket over a cream jumper on a shop mannequin'],
        'Food and drink': ['food-and-drink', 50, 44, 100, 'A glass of red wine beside cheese, olives and crackers'],
        'Restaurants and bars': ['restaurants-and-bars', 50, 6, 100, 'A red gerbera in a glass bottle on a laid restaurant table'],
        'Health and beauty': ['health-and-beauty', 50, 20, 100, 'A red glass perfume bottle with a tall stopper'],
        'Sport and outdoors': ['sport-and-outdoors', 50, 14, 100, 'A pair of white boxing gloves in the dark'],
        'Kids and toys': ['kids-and-toys', 50, 14, 100, 'A painted wooden toy robot'],
        'Gifts': ['gifts', 50, 10, 50, 'Hands tying a white ribbon around an oxblood gift box'],
        'More': ['more', 50, 66, 100, 'A pair of red headphones on a polished table']
    };
    // where a card can be spent: the line under the title, and the same thing in the preview further down
    var SPEND = {
        'costa': ['Spend it at Costa shops', 'Costa shops'],
        'starbucks': ['Spend it at Starbucks shops', 'Starbucks shops'],
        'redbubble': ['Spend it on the Redbubble website', 'The Redbubble website'],
        'amazon': ['Spend it on the Amazon website', 'The Amazon website'],
        'charlotte-tilbury': ['Spend it in its shops or on its website', 'Its shops or its website']
    };
    var ERR = {
        name: 'Add their name so we know who it is for.',
        email: 'Add their email so the card has somewhere to go.',
        end: 'The end of this email is missing. It should look like sam@example.com.',
        shape: 'This email does not look right. It should look like sam@example.com.'
    };

    /* which brand, and whether a bag line is being changed */
    var brand = C.brand(C.query.get('brand')) || C.brand(FALLBACK);
    var editing = null;
    if (C.query.has('line')) {
        var n = parseInt(C.query.get('line'), 10),
            bag = C.bag();
        if (bag[n] && C.card(bag[n].code)) {
            editing = {
                n: n,
                line: bag[n]
            };
            brand = C.brand(C.card(bag[n].code).slug);
        }
    }
    var slug = brand.slug;
    // a link can name the exact card it shows; otherwise the page opens on the brand's best
    var asked = C.card(C.query.get('card'));
    var card = editing ? C.card(editing.line.code) : asked && asked.slug === slug ? asked : C.best(slug);
    // how many of a brand's amounts go in the first row: all of them up to five, then half of them, rounded up
    var ONE_ROW = 5;

    function perRow(n) {
        return n <= ONE_ROW ? n : Math.ceil(n / 2);
    }
    // the card currency is picked on this page, never by the nav: the nav only changes what you pay
    var issued = C.cardCurrencies(slug),
        cardCur = card.cur;
    var mode = editing ? editing.line.mode : 'gift';

    /* the words that name the brand */
    var catName = brand.cat,
        spend = SPEND[slug] || ['Spend it at ' + brand.name + ' shops and website', brand.name + ' shops and website'];
    document.title = brand.name + ' gift card | CouponCuckoon';
    $('#title').textContent = brand.name + ' gift card';
    $('#crumb-brand').textContent = brand.name;
    var crumbCat = $('#crumb-cat');
    crumbCat.textContent = catName;
    crumbCat.href = 'gift-cards.html?cat=' + encodeURIComponent(catName);
    $('#spend').textContent = spend[0];
    $('#pv-where').textContent = spend[1];
    $('#note').textContent = brand.name + ' decides what a card can buy, and what happens to anything that is left on it, so read its own terms first.';
    $$('[data-wordmark]').forEach(function(s) {
        s.innerHTML = C.wordmark();
    });
    var QS = [
        ['Where can I spend it?', 'Use it anywhere ' + brand.name + ' takes its own gift cards, in the shop or on its website. ' + brand.name + ' decides what a card can buy, so read its own terms before you spend it.'],
        ['Must I spend it all at once?', 'That is up to ' + brand.name + '. Its own terms say what happens to anything left on the card after the first visit, so read those before you go.'],
        ['Can I change who it goes to?', 'Yes, until you pay. Open your bag and change the name or the email. The card and your message then go to the new person, not the old one.'],
        ['Can I buy one for myself?', 'Yes. Pick For me at the top of this page. The code comes to the email address on your account, with no name and no message to fill in.']
    ];
    $('#qs-list').innerHTML = QS.map(function(q, i) {
        return '<li style="--d:' + (i * .1) + 's"><h3 class="h6 fx" style="--d:' + (.15 + i * .1) + 's">' + esc(q[0]) + '</h3><p class="b-r muted fx pretty" style="--d:' + (.2 + i * .1) + 's">' + esc(q[1]) + '</p></li>';
    }).join('');

    /* the typed values: a gift starts filled as the design shows it; a bag line brings its own */
    var nameIn = $('#to-name'),
        emailIn = $('#to-email'),
        msgIn = $('#to-msg');
    // the IKEA message from the design belongs to the IKEA card only; every other brand starts with an empty message
    var SAMPLE_MSG = 'Happy new home, Sam. Put this towards the sofa, and when it turns up send me a photo of the pair of you asleep on it.';
    // the message box is one line high on desktop, so it shows the short one
    var SAMPLE_SHORT = 'Happy new home, Sam. Put this towards the sofa.';

    function sample() {
        if (slug === 'ikea') msgIn.placeholder = mobile() ? SAMPLE_MSG : SAMPLE_SHORT;
    }
    sample();
    addEventListener('resize', sample);
    if (editing && editing.line.mode === 'gift' && editing.line.to) {
        nameIn.value = editing.line.to.name || '';
        emailIn.value = editing.line.to.email || '';
        msgIn.value = editing.line.to.msg || '';
    }
    if (editing) $('#add-l').textContent = 'Update bag';

    /* the stage card and the mail card */
    var hold = $('#hold');
    hold.innerHTML = C.cardHtml(card, {
        glare: true
    });
    var gc = $('.gc', hold);

    function setArt(el, animate) {
        var box = document.createElement('div');
        box.innerHTML = C.cardHtml(card, {
            glare: el === gc
        });
        var fresh = box.firstChild;
        el.innerHTML = fresh.innerHTML;
        el.dataset.code = card.code;
        el.setAttribute('aria-label', fresh.getAttribute('aria-label'));
        if (animate && !still) $('.val', el).animate([{
            transform: 'translateY(28%)',
            opacity: 0
        }, {
            transform: 'none',
            opacity: 1
        }], {
            duration: 700,
            easing: 'cubic-bezier(.19,1,.22,1)'
        });
    }
    $$('[data-mail-card]').forEach(function(m) {
        m.innerHTML = C.cardHtml(card);
    });

    /* card currency, for a brand that issues cards in more than one */
    var curs = $('#curs');
    $('#cur-g').hidden = issued.length < 2;
    curs.style.setProperty('--n', issued.length);
    curs.innerHTML = issued.map(function(c) {
        return '<button class="amt" type="button" data-cur="' + c + '" aria-pressed="' + (c === cardCur) + '">' + c + '</button>';
    }).join('');
    curs.addEventListener('click', function(e) {
        var b = e.target.closest('.amt');
        if (!b || b.dataset.cur === cardCur) return;
        cardCur = b.dataset.cur;
        card = C.pick(slug, card.value, cardCur);
        $$('.amt', curs).forEach(function(x) {
            x.setAttribute('aria-pressed', String(x === b));
        });
        drawAmounts();
        setArt(gc, true);
        paint(true);
    });

    /* amounts */
    var amts = $('#amts');

    function drawAmounts() {
        var l = C.cardsFor(slug, cardCur);
        amts.style.setProperty('--n', perRow(l.length));
        amts.innerHTML = l.map(function(c) {
            return '<button class="amt" type="button" data-code="' + c.code + '" aria-pressed="' + (c === card) + '">' + esc(C.face(c)) + '</button>';
        }).join('');
    }
    // the figures: the card value names the card and stays in its own currency; what you pay and save follow the picked one
    function paint(roll) {
        var f = C.figures(card),
            now = {
                value: C.cardValue(card),
                pay: C.money(f.pay),
                save: C.money(f.save)
            };
        $$('[data-k]').forEach(function(box, i) {
            if (!roll) box.innerHTML = '';
            C.rollTo(box, now[box.dataset.k], i * 45);
        });
        $$('[data-mail-card] .gc').forEach(function(m) {
            setArt(m, roll);
        });
        preview();
    }
    amts.addEventListener('click', function(e) {
        var b = e.target.closest('.amt');
        if (!b || b.dataset.code === card.code) return;
        card = C.card(b.dataset.code);
        $$('.amt', amts).forEach(function(x) {
            x.setAttribute('aria-pressed', String(x === b));
        });
        setArt(gc, true);
        paint(true);
    });

    /* a gift or for me: the fields and the preview swap, typed values stay */
    function setMode(m, animate) {
        mode = m;
        $$('[data-mode]', $('#form')).forEach(function(b) {
            b.setAttribute('aria-pressed', String(b.dataset.mode === m));
        });
        $('#f-gift').classList.toggle('off', m !== 'gift');
        $('#f-me').classList.toggle('off', m !== 'me');
        $('#prev').setAttribute('aria-labelledby', m === 'gift' ? 'pv-gift-t' : 'pv-me-t');
        $$('.pv').forEach(function(p) {
            var on = p.dataset.mode === m;
            p.hidden = !on;
            if (on && animate && !still) p.animate([{
                opacity: 0,
                transform: 'translateY(16px)'
            }, {
                opacity: 1,
                transform: 'none'
            }], {
                duration: 900,
                easing: 'cubic-bezier(.19,1,.22,1)'
            });
            if (on) $$('[data-in]', p).forEach(function(el) {
                if ($('#prev').getBoundingClientRect().top < innerHeight) el.classList.add('in');
            });
        });
        preview();
    }
    $('#form').addEventListener('click', function(e) {
        var b = e.target.closest('[data-mode]');
        if (b && b.dataset.mode !== mode) setMode(b.dataset.mode, true);
    });

    /* the preview repeats what is typed */
    function who() {
        return C.auth() || {
            name: C.ACCOUNT.name,
            email: C.ACCOUNT.email
        };
    }

    function first(name) {
        return String(name).split(' ')[0];
    }

    function preview() {
        var me = who(),
            face = C.face(card),
            name = nameIn.value.trim(),
            email = emailIn.value.trim(),
            msg = msgIn.value.trim();
        var to = [name, email].filter(Boolean).join(', ');
        $('#pv-to').innerHTML = to ? esc(to) : '<span class="blank">Their name, their email</span>';
        $$('[data-from]').forEach(function(d) {
            d.textContent = me.name;
        });
        $('#pv-msg').textContent = msg;
        $('#pv-msg').classList.toggle('blank', !msg);
        var signed = C.auth();
        $('#me-box').textContent = signed ? signed.email : 'The email on your account';
        $('#me-note').textContent = signed ? 'This is the email on your account. You can change it in your account details.' : 'Log in or sign up at checkout and the code goes there.';
        $('#pv-me-to').textContent = signed ? signed.name + ', ' + signed.email : 'The email on your account';
        $('#pv-me-subject').textContent = 'Your ' + face + ' to spend at ' + brand.name;
        $('#pv-me-msg').textContent = 'Here is your card, ' + first(me.name) + ', and your code will be sent to you shortly. Type it in online, or show it when you are at the till.';
    }
    // the message box grows with the words, so nothing hides behind a scroll bar
    function grow() {
        msgIn.style.height = 'auto';
        msgIn.style.height = msgIn.value ? msgIn.scrollHeight + 'px' : '';
    }
    msgIn.addEventListener('input', grow);
    addEventListener('resize', grow);
    [nameIn, emailIn, msgIn].forEach(function(i) {
        i.addEventListener('input', function() {
            preview();
            if (i.closest('.field').classList.contains('err')) C.fieldError(i, '');
        });
    });

    /* add to the bag, or update the line being changed */
    function check() {
        var ok = true,
            name = nameIn.value.trim(),
            email = emailIn.value.trim();
        C.fieldError(nameIn, name ? '' : ERR.name);
        if (!name) ok = false;
        var e = '';
        if (!email) e = ERR.email;
        else if (/^[^\s@]+@[^\s@.]+$/.test(email)) e = ERR.end;
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) e = ERR.shape;
        C.fieldError(emailIn, e);
        if (e) ok = false;
        if (!ok)(name ? emailIn : nameIn).focus();
        return ok;
    }
    $('#form').addEventListener('submit', function(e) {
        e.preventDefault();
        if (mode === 'gift' && !check()) return;
        var line = mode === 'gift' ? {
            code: card.code,
            mode: 'gift',
            to: {
                name: nameIn.value.trim(),
                email: emailIn.value.trim(),
                msg: msgIn.value.trim()
            }
        } : {
            code: card.code,
            mode: 'me'
        };
        if (editing) {
            var lines = C.bag();
            lines[editing.n] = line;
            C.setBag(lines);
            C.go('bag.html');
            return;
        }
        C.addLine(line, gc);
    });

    /* more gift cards: the store's card, swipes on mobile */
    var sel = {};

    function cardOf(s) {
        var l = C.cardsFor(s),
            now = sel[s] && C.card(sel[s]);
        if (!now || l.indexOf(now) < 0) {
            now = C.best(s);
            sel[s] = now.code;
        }
        return now;
    }

    function smallHtml(b, i) {
        var c = cardOf(b.slug),
            l = C.cardsFor(b.slug),
            href = 'gift-card.html?brand=' + b.slug;
        return '<article class="scard fx" style="--d:' + (i * .1) + 's" data-slug="' + b.slug + '">' +
            '<a class="art" href="' + href + '" tabindex="-1" aria-hidden="true">' + C.cardHtml(c) + '</a>' +
            '<div class="det"><div class="nm"><h3><a href="' + href + '">' + esc(b.name) + '</a></h3><p class="sv">You save <span class="rl end" data-s="save"></span></p></div>' +
            '<div class="amts" role="group" aria-label="Amount" style="--n:' + Math.min(l.length, 5) + '">' + l.map(function(x) {
                return '<button class="amt" type="button" data-code="' + x.code + '" aria-pressed="' + (x === c) + '">' + esc(C.face(x)) + '</button>';
            }).join('') + '</div>' +
            '<button class="addb" type="button" data-add><span>Add to bag</span><b class="rl end" data-s="pay"></b></button></div></article>';
    }

    function smallFigures(tile, roll) {
        var f = C.figures(cardOf(tile.dataset.slug)),
            now = {
                pay: C.money(f.pay),
                save: C.money(f.save)
            };
        $$('[data-s]', tile).forEach(function(box, i) {
            if (!roll) box.innerHTML = '';
            C.rollTo(box, now[box.dataset.s], i * 45);
        });
    }
    var row = $('#more-row');

    function drawMore() {
        var picks = MORE.filter(function(s) {
            return s !== slug && C.brand(s);
        }).slice(0, 3).map(C.brand);
        row.innerHTML = picks.map(smallHtml).join('');
        $$('.scard', row).forEach(function(t) {
            smallFigures(t, false);
        });
    }
    row.setAttribute('data-in', '');
    row.addEventListener('click', function(e) {
        var amt = e.target.closest('.amt'),
            tile = e.target.closest('[data-slug]');
        if (!tile) return;
        if (amt) {
            if (sel[tile.dataset.slug] === amt.dataset.code) return;
            sel[tile.dataset.slug] = amt.dataset.code;
            $$('.amt', tile).forEach(function(b) {
                b.setAttribute('aria-pressed', String(b === amt));
            });
            var old = $('.gc', tile),
                box = document.createElement('div');
            box.innerHTML = C.cardHtml(cardOf(tile.dataset.slug));
            var fresh = box.firstChild;
            old.replaceWith(fresh);
            if (!still) $('.val', fresh).animate([{
                transform: 'translateY(28%)',
                opacity: 0
            }, {
                transform: 'none',
                opacity: 1
            }], {
                duration: 700,
                easing: 'cubic-bezier(.19,1,.22,1)'
            });
            smallFigures(tile, true);
            return;
        }
        if (e.target.closest('[data-add]')) C.addLine({
            code: cardOf(tile.dataset.slug).code,
            mode: 'me'
        }, $('.gc', tile));
    });

    /* the card settles onto its stage, then follows the pointer lightly */
    var stage = $('#stage'),
        pose = {
            t0: 0,
            mx: 0,
            my: 0,
            tx: 0,
            ty: 0,
            over: false,
            gx: 30,
            gy: 0,
            go: 0
        };
    stage.addEventListener('pointermove', function(e) {
        if (e.pointerType !== 'mouse') return;
        var r = stage.getBoundingClientRect(),
            g = gc.getBoundingClientRect();
        pose.tx = (e.clientX - r.left) / r.width - .5;
        pose.ty = (e.clientY - r.top) / r.height - .5;
        pose.over = true;
        pose.gx = (e.clientX - g.left) / g.width * 100;
        pose.gy = (e.clientY - g.top) / g.height * 100;
    });
    stage.addEventListener('pointerleave', function() {
        pose.tx = pose.ty = 0;
        pose.over = false;
    });

    function frameStage(now) {
        if (still) {
            gc.style.transform = '';
            gc.style.opacity = '';
            return;
        }
        if (!pose.t0) {
            gc.style.opacity = 0;
            return;
        }
        var age = clamp((now - pose.t0) / SETTLE_MS, 0, 1),
            k = C.easy(age);
        var r = stage.getBoundingClientRect();
        if (r.bottom < 0 && age === 1) return;
        pose.mx += (pose.tx - pose.mx) * C.per(.05);
        pose.my += (pose.ty - pose.my) * C.per(.05);
        var x = pose.mx * 16 * k,
            y = -54 * (1 - k) + pose.my * 10 * k;
        var rx = 16 * (1 - k) - pose.my * 8 * k,
            ry = -10 * (1 - k) + pose.mx * 10 * k;
        gc.style.transform = 'translate3d(' + x.toFixed(2) + 'px,' + y.toFixed(2) + 'px,0) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) scale(' + (.94 + .06 * k).toFixed(4) + ')';
        gc.style.opacity = C.easy(clamp(age / .45, 0, 1));
        pose.go += ((pose.over ? .8 : .25) * k - pose.go) * C.per(.06);
        gc.style.setProperty('--go', pose.go.toFixed(3));
        gc.style.setProperty('--gx', pose.gx.toFixed(1) + '%');
        gc.style.setProperty('--gy', pose.gy.toFixed(1) + '%');
    }
    C.onFrame(frameStage);

    /* the photo of the brand's category; only the one this page needs is loaded */
    var photo = PHOTOS[brand.cat] || PHOTOS.More,
        room = $('#room');
    room.innerHTML = '<img class="ldimg" src="./assets/site-assest/img/gift-card-' + photo[0] + '.webp" width="1920" height="1600" alt="' + esc(photo[4]) + '" fetchpriority="high">';
    var img = $('img', room);
    img.style.setProperty('--x', photo[1] + '%');
    img.style.setProperty('--y', photo[2]);
    img.style.setProperty('--xm', photo[3] + '%');
    C.watch(room);
    // it drifts up a little slower than the page, inside the tenth it has to give
    var DRIFT = .04;

    function frameRoom() {
        if (still || mobile()) {
            img.style.transform = '';
            return;
        }
        if (scrollY > stage.offsetHeight + 200) return;
        img.style.transform = 'translate3d(0,' + (-Math.min(scrollY * DRIFT, stage.offsetHeight * .09)).toFixed(1) + 'px,0)';
    }
    C.onFrame(frameRoom);

    /* a title too wide for its space steps down one size, then wraps; a long trail on a phone drops its first step */
    var title = $('#title'),
        ttl = $('#ttl'),
        crumb = $('#crumb');

    function textWidth(el) {
        var r = document.createRange();
        r.selectNodeContents(el);
        el.style.whiteSpace = 'nowrap';
        var w = r.getBoundingClientRect().width;
        el.style.whiteSpace = '';
        return w;
    }
    // where a pale subject starts in its photo, as a share of the width; a longer title than that takes the shade with it
    var PALE = {
            'Fashion': 68,
            'Sport and outdoors': 65,
            'Home and garden': 65,
            'Kids and toys': 80
        },
        LEAN = 1.18,
        FADE = 22;

    function shade() {
        room.style.removeProperty('--flat');
        room.style.removeProperty('--clear');
        var from = PALE[brand.cat];
        if (!from) return;
        if (innerWidth <= 1020) from *= LEAN;
        var end = (title.getBoundingClientRect().left + Math.max(Math.min(textWidth(title), title.clientWidth), textWidth($('#spend')))) / stage.offsetWidth * 100;
        if (end <= from) return;
        room.style.setProperty('--flat', (end + 1).toFixed(1) + '%');
        room.style.setProperty('--clear', (end + 1 + FADE).toFixed(1) + '%');
    }

    function fit() {
        title.className = 'h2';
        ttl.classList.remove('two');
        crumb.classList.remove('short', 'tight');
        if (mobile()) {
            var last = $('#crumb-brand');
            if (crumb.scrollWidth > crumb.clientWidth || last.scrollWidth > last.clientWidth) crumb.classList.add('short');
            // the longest names close up a little as well
            if (last.scrollWidth > last.clientWidth) crumb.classList.add('tight');
            // the photo ends where the words do
            room.style.setProperty('--photo', $('#lead').offsetHeight + 'px');
            return;
        }
        if (textWidth(title) > title.clientWidth) title.className = 'h3';
        if (textWidth(title) > title.clientWidth) ttl.classList.add('two');
        shade();
    }
    addEventListener('resize', fit);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);

    /* currency and log in change the figures and the words */
    document.addEventListener('cc:change', function(e) {
        if (e.detail === 'currency') {
            paint(true);
            $$('.scard', row).forEach(function(t) {
                smallFigures(t, true);
            });
        }
        if (e.detail === 'auth') preview();
    });

    /* start */
    fit();
    drawAmounts();
    paint(false);
    setMode(mode, false);
    drawMore();
    C.watch(row.parentNode);
    grow();
    var ready = img.decode ? img.decode().catch(function() {}) : Promise.resolve(),
        PANEL_AFTER = 1300;
    if (still) $('#form').classList.add('in');
    Promise.race([ready, new Promise(function(ok) {
        setTimeout(ok, 900);
    })]).then(function() {
        pose.t0 = performance.now() + 150;
        setTimeout(function() {
            $('#form').classList.add('in');
        }, still ? 0 : PANEL_AFTER);
    });
})();