(function () {
  'use strict';
  var header = document.getElementById('siteHeader');
  if (header) {
    var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 30); };
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();
  }
  var toggle = document.getElementById('navToggle'), nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') nav.classList.remove('open'); });
  }
  // Reveal on scroll
  var io = ('IntersectionObserver' in window) ? new IntersectionObserver(function (entries) {
    entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
  }, { threshold: 0.12 }) : null;
  document.querySelectorAll('.reveal').forEach(function (el) { io ? io.observe(el) : el.classList.add('in'); });
  // FAQ accordion
  document.querySelectorAll('.faq-item').forEach(function (item) {
    var q = item.querySelector('.faq-q'), a = item.querySelector('.faq-a');
    if (!q || !a) return;
    q.addEventListener('click', function () {
      var open = item.classList.toggle('open');
      a.style.maxHeight = open ? a.scrollHeight + 'px' : '0px';
    });
  });
  // Gallery lightbox
  var lb = document.createElement('div'); lb.className = 'lightbox';
  lb.innerHTML = '<img alt="Vehicle photo enlarged">';
  document.body.appendChild(lb);
  lb.addEventListener('click', function () { lb.classList.remove('open'); });
  document.querySelectorAll('.gallery figure img').forEach(function (img) {
    img.addEventListener('click', function () {
      lb.querySelector('img').src = img.src; lb.classList.add('open');
    });
  });
  // Booking: package price + return date auto-calc
  var pkg = document.getElementById('packageSelect');
  if (pkg) {
    var pickup = document.getElementById('pickupDate'),
        ret = document.getElementById('returnDate'),
        total = document.getElementById('totalPrice'),
        perDay = document.getElementById('perDayNote');
    var fmt = function (n) { return 'NPR ' + Number(n).toLocaleString('en-IN'); };
    var today = new Date(); today.setHours(0, 0, 0, 0);
    var iso = function (d) { return d.toISOString().slice(0, 10); };
    if (pickup) { pickup.min = iso(today); if (!pickup.value) pickup.value = iso(today); }
    var update = function () {
      var opt = pkg.options[pkg.selectedIndex];
      var price = parseFloat(opt.dataset.price || '0'), days = parseInt(opt.dataset.days || '1', 10);
      if (total) total.textContent = fmt(price);
      if (perDay) perDay.textContent = fmt(Math.round(price / days)) + ' effective per day · ' + days + (days > 1 ? ' days' : ' day');
      if (pickup && ret && pickup.value) {
        var d = new Date(pickup.value + 'T00:00:00');
        d.setDate(d.getDate() + days);
        ret.value = iso(d); ret.min = iso(d);
      }
    };
    pkg.addEventListener('change', update);
    if (pickup) pickup.addEventListener('change', update);
    update();
  }
})();
