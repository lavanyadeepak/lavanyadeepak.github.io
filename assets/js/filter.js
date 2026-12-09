/* Client-side filter for temple lists. Without JavaScript the full list simply stays visible. */
(function () {
  var box = document.querySelector('[data-filter-box]');
  var input = document.querySelector('[data-filter]');
  if (!box || !input) { return; }
  var cards = [].slice.call(document.querySelectorAll('[data-search]'));
  var out = document.querySelector('[data-filter-count]');
  box.hidden = false;

  function run() {
    var q = input.value.trim().toLowerCase();
    var shown = 0;
    cards.forEach(function (card) {
      var match = !q || card.getAttribute('data-search').indexOf(q) > -1;
      card.hidden = !match;
      if (match) { shown++; }
    });
    if (out) { out.textContent = q ? shown + ' of ' + cards.length + ' shown' : cards.length + ' entries'; }
  }

  input.addEventListener('input', run);
  run();
})();
