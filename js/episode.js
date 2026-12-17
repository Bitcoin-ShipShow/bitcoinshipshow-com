/* episode.js — click-to-load player for /episodes/eNNN/.
   The page ships a still and a YouTube link, never an iframe. On click (the
   still, a chapter, or a guest still) this swaps in the youtube-nocookie
   player at that timestamp. Without JS the links open YouTube instead. */
(function () {
  var box = document.querySelector('[data-yt]');
  if (!box) return;
  var id = box.getAttribute('data-yt');

  function play(t) {
    var f = document.createElement('iframe');
    f.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(id) +
      '?autoplay=1&rel=0&modestbranding=1' + (t ? '&start=' + t : '');
    f.title = box.getAttribute('data-title') || 'Bitcoin Shipshow recording';
    f.setAttribute('allow', 'autoplay; encrypted-media; picture-in-picture; fullscreen');
    f.setAttribute('allowfullscreen', '');
    f.setAttribute('referrerpolicy', 'strict-origin-when-cross-origin');
    box.innerHTML = '';
    box.appendChild(f);
    box.classList.add('is-playing');
    box.removeAttribute('href');
  }

  box.addEventListener('click', function (e) {
    if (box.classList.contains('is-playing')) return;
    e.preventDefault();
    play(0);
  });

  var jumps = document.querySelectorAll('[data-t]');
  for (var i = 0; i < jumps.length; i++) {
    jumps[i].addEventListener('click', function (e) {
      e.preventDefault();
      play(parseInt(this.getAttribute('data-t'), 10) || 0);
      box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
  }
})();
