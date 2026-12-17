/*
 * Bixtron theme script (no dependencies): header menu, cover animation, share buttons,
 * scroll-to-top and scroll-in animations.
 */
(function () {
  'use strict';
  var d = document;
  var REDUCED = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function all(sel, root) { return Array.prototype.slice.call((root || d).querySelectorAll(sel)); }

  /* ------------------------------------------------ header menu */
  var header = d.querySelector('.bx-header');
  if (header) {
    var burger = header.querySelector('.bx-burger');
    var drops = all('.bx-nav__item--drop', header);
    var wide = window.matchMedia('(min-width: 1100px)');

    var closeAll = function (except) {
      drops.forEach(function (li) {
        if (li !== except) { li.classList.remove('is-open'); li.querySelector('.bx-nav__top').setAttribute('aria-expanded', 'false'); }
      });
    };
    var setOpen = function (li, open) {
      li.classList.toggle('is-open', open);
      li.querySelector('.bx-nav__top').setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    var setDrawer = function (open) {
      header.classList.toggle('is-menu-open', open);
      d.documentElement.classList.toggle('bx-menu-lock', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      if (!open) { closeAll(); }
    };

    drops.forEach(function (li) {
      var btn = li.querySelector('.bx-nav__top');
      var timer;
      btn.addEventListener('click', function () {
        var open = !li.classList.contains('is-open');
        // A mouse click right after hover opened the menu must not close it again.
        if (wide.matches && li.dataset.hover === '1') { open = true; }
        closeAll(li);
        setOpen(li, open);
      });
      li.addEventListener('pointerenter', function (e) {
        if (!wide.matches || e.pointerType !== 'mouse') { return; }
        clearTimeout(timer); li.dataset.hover = '1'; closeAll(li); setOpen(li, true);
      });
      li.addEventListener('pointerleave', function (e) {
        if (!wide.matches || e.pointerType !== 'mouse') { return; }
        timer = setTimeout(function () { li.dataset.hover = ''; setOpen(li, false); }, 180);
      });
    });
    burger.addEventListener('click', function () { setDrawer(!header.classList.contains('is-menu-open')); });
    d.addEventListener('click', function (e) {
      if (!header.contains(e.target)) { closeAll(); if (header.classList.contains('is-menu-open')) { setDrawer(false); } }
      else if (e.target.closest('a')) { closeAll(); setDrawer(false); }
    });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeAll(); setDrawer(false); } });
    wide.addEventListener('change', function () { setDrawer(false); });
  }

  /* ------------------------------------------------ cover: cards pop in and out, industries light up */
  var stage = d.querySelector('[data-bx-rotator]');
  if (stage) {
    var slides = all('.bx-slide', stage);
    var chips = all('[data-bx-chips] li');
    var dots = stage.querySelector('.bx-dots');
    var pause = stage.querySelector('.bx-pause');
    var i = 0, c = 0, stopped = REDUCED, hover = false, timer = null;
    slides.forEach(function () { dots.appendChild(d.createElement('i')); });
    var show = function (n) {
      var prev = slides[i];
      i = (n + slides.length) % slides.length;
      slides.forEach(function (s, k) {
        s.classList.toggle('is-active', k === i);
        s.classList.toggle('is-leaving', s === prev && k !== i);
        s.tabIndex = k === i ? 0 : -1;
      });
      all('i', dots).forEach(function (dot, k) { dot.classList.toggle('on', k === i); });
    };
    var tick = function () {
      if (stopped || hover || d.hidden) { return; }
      show(i + 1);
      if (chips.length) { chips[c % chips.length].classList.remove('is-pop'); c++; chips[c % chips.length].classList.add('is-pop'); }
    };
    show(0);
    if (chips.length) { chips[0].classList.add('is-pop'); }
    if (REDUCED) { pause.textContent = 'Next'; }
    timer = window.setInterval(tick, 3000);
    stage.addEventListener('pointerenter', function () { hover = true; });
    stage.addEventListener('pointerleave', function () { hover = false; });
    stage.addEventListener('focusin', function () { hover = true; });
    stage.addEventListener('focusout', function () { hover = false; });
    pause.addEventListener('click', function () {
      if (REDUCED) { show(i + 1); return; }
      stopped = !stopped;
      pause.textContent = stopped ? 'Play' : 'Pause';
      pause.setAttribute('aria-pressed', stopped ? 'true' : 'false');
    });
  }

  /* ------------------------------------------------ share buttons */
  var menu = null, owner = null;
  function closeShare() {
    if (menu) { menu.remove(); menu = null; }
    if (owner) { owner.setAttribute('aria-expanded', 'false'); owner = null; }
  }
  function shareMenu(btn, url, title) {
    var u = encodeURIComponent(url), t = encodeURIComponent(title);
    menu = d.createElement('div');
    menu.className = 'bx-share-menu';
    [['WhatsApp', 'https://wa.me/?text=' + t + '%20' + u], ['Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' + u],
     ['LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' + u], ['Email', 'mailto:?subject=' + t + '&body=' + u]].forEach(function (x) {
      var a = d.createElement('a'); a.href = x[1]; a.textContent = x[0]; a.target = '_blank'; a.rel = 'noopener'; menu.appendChild(a);
    });
    var copy = d.createElement('button'); copy.type = 'button'; copy.textContent = 'Copy link';
    copy.addEventListener('click', function (e) {
      e.stopPropagation();
      var done = function () { copy.textContent = 'Link copied'; setTimeout(closeShare, 1200); };
      var fail = function () { window.prompt('Copy this link', url); closeShare(); };
      if (navigator.clipboard) { navigator.clipboard.writeText(url).then(done, fail); } else { fail(); }
    });
    menu.appendChild(copy);
    d.body.appendChild(menu);
    var r = btn.getBoundingClientRect();
    var left = Math.min(r.left + window.pageXOffset, window.pageXOffset + d.documentElement.clientWidth - menu.offsetWidth - 8);
    menu.style.left = Math.max(window.pageXOffset + 8, left) + 'px';
    menu.style.top = (r.bottom + window.pageYOffset + 6) + 'px';
    owner = btn; btn.setAttribute('aria-expanded', 'true');
  }
  d.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('.bx-share') : null;
    if (!btn) { if (menu && !menu.contains(e.target)) { closeShare(); } return; }
    e.preventDefault();
    var url = btn.getAttribute('data-url'), title = btn.getAttribute('data-title');
    var again = owner === btn;
    closeShare();
    if (again) { return; }
    // Phones and tablets have a good built-in share sheet; desktops get our menu.
    if (navigator.share && window.matchMedia('(pointer: coarse)').matches) {
      navigator.share({ title: title, url: url }).catch(function () {});
      return;
    }
    shareMenu(btn, url, title);
  });
  d.addEventListener('keydown', function (e) { if (e.key === 'Escape') { closeShare(); } });

  /* ------------------------------------------------ scroll to top + scroll-in animation */
  var top = d.querySelector('.scrollToTop');
  if (top) {
    window.addEventListener('scroll', function () { top.style.display = window.pageYOffset > 300 ? 'flex' : 'none'; }, { passive: true });
    top.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: REDUCED ? 'auto' : 'smooth' }); });
  }
  var anim = all('.animation-element');
  if (!('IntersectionObserver' in window)) {
    anim.forEach(function (e) { e.classList.add('in-view'); });
  } else {
    var io = new IntersectionObserver(function (es) {
      es.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('in-view'); io.unobserve(x.target); } });
    }, { rootMargin: '0px 0px -5% 0px' });
    anim.forEach(function (e) { io.observe(e); });
  }
})();
