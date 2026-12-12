(function () {
  var d = document, root = d.documentElement, body = d.body;
  root.classList.add('js');

  // Mobile menu
  var toggle = d.querySelector('.nav-toggle');
  if (toggle) {
    toggle.addEventListener('click', function () {
      var open = body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.querySelector('.label').textContent = open ? 'Close' : 'Menu';
    });
    d.querySelectorAll('.primary-nav a').forEach(function (a) {
      a.addEventListener('click', function () {
        body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.querySelector('.label').textContent = 'Menu';
      });
    });
  }

  // Header border on scroll
  var header = d.querySelector('.site-header');
  var onScroll = function () { header && header.classList.toggle('is-scrolled', window.scrollY > 8); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  if (!('IntersectionObserver' in window)) {
    d.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
    return;
  }

  // Gentle reveal
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -8% 0px' });
  d.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

  // Chapter sub-navigation highlight
  var links = d.querySelectorAll('.subnav a');
  if (links.length) {
    var map = {};
    links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
    var so = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting && map[e.target.id]) {
          links.forEach(function (a) { a.classList.remove('is-active'); });
          var a = map[e.target.id]; a.classList.add('is-active');
          var ol = a.closest('ol'), ar = a.getBoundingClientRect(), or = ol.getBoundingClientRect();
          ol.scrollBy({ left: (ar.left + ar.width / 2) - (or.left + or.width / 2), behavior: 'smooth' });
        }
      });
    }, { rootMargin: '-40% 0px -55% 0px' });
    Object.keys(map).forEach(function (id) { var s = d.getElementById(id); s && so.observe(s); });
  }
})();
