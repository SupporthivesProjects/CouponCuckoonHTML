(function () {
  var C = window.CC, $ = C.$;
  var PAY_AFTER = 800, PAY_MS = 2000;
  var cut = $('#cut'), payEl = $('#cut-pay'), shown = false;
  // each count runs in a box of its own, so a change of currency part way through leaves the old one behind
  function countTo(n) { var box = document.createElement('span'); box.className = 'n'; payEl.textContent = ''; payEl.appendChild(box); C.count(box, 0, n, PAY_MS); }
  function pay() { return C.figures(C.priceOf(cut)).pay; }

  // before it is seen the price waits at nothing
  payEl.textContent = C.money(C.still ? pay() : 0);
  // the pieces arrive in turn; the price counts as its own piece comes in
  cut.addEventListener('cc:in', function () {
    if (C.still) return;
    setTimeout(function () { shown = true; countTo(pay()); }, PAY_AFTER);
  });
  // the price follows the currency in the nav; the two card values never do
  document.addEventListener('cc:change', function (e) {
    if (e.detail === 'currency') payEl.textContent = C.money(shown || C.still ? pay() : 0);
  });
})();
