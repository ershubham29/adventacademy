(function () {
  var T = document.body.dataset;
  function store(k, v) { try { localStorage.setItem(k, v); } catch (x) {} }
  function read(k) { try { return localStorage.getItem(k); } catch (x) { return null; } }
  var b = document.querySelector('.burger'), n = document.querySelector('nav.main');
  function setMenu(o) {
    n.classList.toggle('open', o);
    b.setAttribute('aria-expanded', o);
    b.textContent = o ? (b.dataset.close || 'Close') : (b.dataset.open || 'Menu');
    document.body.classList.toggle('menu-open', o);
  }
  if (b) {
    b.addEventListener('click', function () { setMenu(!n.classList.contains('open')); });
    n.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
    document.addEventListener('click', function (e) {
      if (n.classList.contains('open') && !n.contains(e.target) && !b.contains(e.target)) setMenu(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && n.classList.contains('open')) { setMenu(false); b.focus(); }
    });
    window.matchMedia('(min-width: 961px)').addEventListener('change', function (e) { if (e.matches) setMenu(false); });
  }

  // Time-limited offers (crash course banner, card, dropdown option) remove themselves after their last day
  document.querySelectorAll('[data-until]').forEach(function (el) {
    if (Date.now() > Date.parse(el.dataset.until + 'T23:59:59+05:30')) el.remove();
  });

  // Accepts "9876543210", "+91 98765 43210", "098765-43210"; returns the 10 digits, or '' if invalid
  function mobile(v) {
    var d = v.replace(/[\s()-]/g, '').replace(/^(\+91|91|0)(?=\d{10}$)/, '');
    return /^[6-9]\d{9}$/.test(d) ? d : '';
  }

  // Enquiry form -> saved to the site's database, then WhatsApp opens with the details pre-filled.
  // The WhatsApp number and greeting come from the admin panel (data-wa / data-intro on the form).
  document.querySelectorAll('form.enq').forEach(function (f) {
    var ph = f.elements.phone, err = f.querySelector('.err'), thanks = f.querySelector('.thanks');
    function check(show) {
      var ok = !!mobile(ph.value);
      ph.setCustomValidity(ok ? '' : 'Please enter a valid 10-digit mobile number.');
      if (show || ok) {
        err.hidden = ok;
        ph.setAttribute('aria-invalid', !ok);
      }
      return ok;
    }
    check(false);
    ph.addEventListener('input', function () { check(!err.hidden); });
    ph.addEventListener('blur', function () { if (ph.value) check(true); });
    ph.addEventListener('invalid', function () { check(true); });
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!check(true)) return ph.focus();
      var d = new FormData(f);
      // Save the lead without waiting, so the WhatsApp window isn't treated as a pop-up
      try {
        fetch(f.action, { method: 'POST', body: d, keepalive: true, credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } }).catch(function () {});
      } catch (x) {}
      var msg = encodeURIComponent(f.dataset.intro || 'Hello, I would like to enquire.') + '%0A' +
        'Student: ' + encodeURIComponent(d.get('name')) + '%0A' +
        'Class / Course: ' + encodeURIComponent(d.get('course')) + '%0A' +
        'Parent phone: ' + encodeURIComponent('+91 ' + mobile(d.get('phone'))) +
        (d.get('note') ? '%0A' + encodeURIComponent(d.get('note')) : '');
      window.open('https://wa.me/' + f.dataset.wa + '?text=' + msg, '_blank', 'noopener');
      thanks.hidden = false;
      store('enqSent', '1');
    });
  });

  // On desktop the floating WhatsApp pill steps aside while the enquiry form is on screen
  var act = document.querySelector('.actbar'), form = document.querySelector('main form.enq');
  if (act && form && 'IntersectionObserver' in window) {
    new IntersectionObserver(function (es) {
      act.classList.toggle('away', es[0].isIntersecting);
    }).observe(form);
  }

  // Header shadow + reading progress bar
  var head = document.querySelector('header.site'), bar = document.createElement('div'), ticking = false;
  bar.className = 'progress';
  document.body.appendChild(bar);
  function onScroll() {
    var y = window.scrollY, max = document.documentElement.scrollHeight - window.innerHeight;
    if (head) head.classList.toggle('scrolled', y > 30);
    bar.style.transform = 'scaleX(' + (max > 0 ? Math.min(y / max, 1) : 0) + ')';
    ticking = false;
  }
  window.addEventListener('scroll', function () {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  onScroll();

  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Admission enquiry pop-up: opens once the visitor has scrolled far enough, then rests for a few days
  var pop = document.getElementById('enq-popup');
  if (pop && typeof pop.showModal === 'function') {
    var popDays = +pop.dataset.days || 0, popAt = +pop.dataset.scroll || 40;
    if (!read('enqSent') && Date.now() - (+read('enqPopup') || 0) > popDays * 864e5) {
      var popCheck = function () {
        var max = document.documentElement.scrollHeight - window.innerHeight;
        if (max <= 0 || window.scrollY / max * 100 < popAt) return;
        if (document.body.classList.contains('menu-open') || document.querySelector('dialog[open]')) return;
        var a = document.activeElement;
        if (a && a.closest && a.closest('main form')) return; // don't interrupt someone filling in a form
        window.removeEventListener('scroll', popCheck);
        store('enqPopup', Date.now());
        pop.showModal();
      };
      window.addEventListener('scroll', popCheck, { passive: true });
    }
    pop.addEventListener('click', function (e) {
      if (e.target === pop || e.target.closest('[data-close]')) pop.close();
    });
  }

  function navButton(cls, label, text, fn) {
    var btn = document.createElement('button');
    btn.type = 'button';
    btn.className = cls;
    btn.setAttribute('aria-label', label);
    btn.textContent = text;
    btn.addEventListener('click', fn);
    return btn;
  }

  // Banner slider
  document.querySelectorAll('.bn[data-slider]').forEach(function (bn) {
    var track = bn.querySelector('.bn-track'), n = track.children.length, i = 0, paused = false, dots = document.createElement('div');
    function go(k) { i = (k + n) % n; track.scrollTo({ left: i * track.clientWidth }); }
    function mark() { Array.prototype.forEach.call(dots.children, function (d, k) { d.setAttribute('aria-current', k === i); }); }
    dots.className = 'bn-dots';
    for (var k = 0; k < n; k++) dots.appendChild(navButton('', (k + 1) + ' / ' + n, '', go.bind(null, k)));
    bn.append(navButton('bn-nav bn-prev', T.tPrev || 'Previous', '‹', function () { go(i - 1); }), navButton('bn-nav bn-next', T.tNext || 'Next', '›', function () { go(i + 1); }), dots);
    track.addEventListener('scroll', function () { i = Math.round(track.scrollLeft / track.clientWidth); mark(); }, { passive: true });
    mark();
    ['mouseenter', 'focusin', 'touchstart'].forEach(function (ev) { bn.addEventListener(ev, function () { paused = true; }, { passive: true }); });
    ['mouseleave', 'focusout'].forEach(function (ev) { bn.addEventListener(ev, function () { paused = false; }); });
    if (!reduced) setInterval(function () { if (!paused && !document.hidden) go(i + 1); }, (+bn.dataset.interval || 5) * 1000);
  });

  // Testimonials: previous / next buttons for the horizontal list
  document.querySelectorAll('[data-scroller]').forEach(function (sc) {
    var nav = document.createElement('div'), prev, next;
    function step(dir) { var c = sc.firstElementChild; sc.scrollBy({ left: dir * (c ? c.offsetWidth + 24 : sc.clientWidth), behavior: reduced ? 'auto' : 'smooth' }); }
    function sync() {
      nav.hidden = sc.scrollWidth <= sc.clientWidth + 4;
      prev.disabled = sc.scrollLeft < 4;
      next.disabled = sc.scrollLeft + sc.clientWidth >= sc.scrollWidth - 4;
    }
    nav.className = 'sc-nav';
    prev = navButton('', T.tPrev || 'Previous', '←', function () { step(-1); });
    next = navButton('', T.tNext || 'Next', '→', function () { step(1); });
    nav.append(prev, next);
    sc.after(nav);
    sc.addEventListener('scroll', sync, { passive: true });
    window.addEventListener('resize', sync);
    sync();
  });

  // YouTube: show a thumbnail until clicked, then load the (privacy-enhanced) player
  document.addEventListener('click', function (e) {
    var a = e.target.closest('a.yt');
    if (!a || !/^[\w-]{11}$/.test(a.dataset.id || '') || e.ctrlKey || e.metaKey) return;
    e.preventDefault();
    var f = document.createElement('iframe');
    f.src = 'https://www.youtube-nocookie.com/embed/' + a.dataset.id + '?autoplay=1&rel=0';
    f.title = a.dataset.title || 'YouTube video';
    f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
    f.allowFullscreen = true;
    a.replaceWith(f);
    f.focus();
  });

  // Instagram reels: load Instagram's embed script only when the section comes near the screen
  var reels = document.querySelectorAll('[data-instagram]');
  if (reels.length) {
    var igLoad = function () {
      if (window.instgrm) return window.instgrm.Embeds.process();
      if (document.getElementById('ig-embed')) return;
      var sc = document.createElement('script');
      sc.id = 'ig-embed';
      sc.async = true;
      sc.src = 'https://www.instagram.com/embed.js';
      document.body.appendChild(sc);
    };
    if ('IntersectionObserver' in window) {
      var igo = new IntersectionObserver(function (es) {
        if (es.some(function (x) { return x.isIntersecting; })) { igo.disconnect(); igLoad(); }
      }, { rootMargin: '600px 0px' });
      reels.forEach(function (r) { igo.observe(r); });
    } else igLoad();
  }

  // Gallery album filter
  document.querySelectorAll('[data-filter]').forEach(function (bar) {
    var grid = bar.parentNode.querySelector('.gallery');
    bar.addEventListener('click', function (e) {
      var btn = e.target.closest('button');
      if (!btn) return;
      bar.querySelectorAll('button').forEach(function (x) { x.setAttribute('aria-pressed', x === btn); });
      grid.querySelectorAll('figure').forEach(function (fig) { fig.hidden = !!btn.dataset.album && fig.dataset.album !== btn.dataset.album; });
    });
  });

  // Photo viewer for galleries and event photos
  var lb, lbImg, lbCap, lbCount, lbItems = [], lbAt = 0, lbX = null;
  function lbShow(k) {
    lbAt = (k + lbItems.length) % lbItems.length;
    var a = lbItems[lbAt], im = a.querySelector('img');
    lbImg.src = a.href;
    lbImg.alt = im ? im.alt : '';
    lbCap.textContent = a.dataset.caption || '';
    lbCount.textContent = (lbAt + 1) + ' / ' + lbItems.length;
  }
  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-lightbox] a');
    if (!a || e.ctrlKey || e.metaKey || e.shiftKey || typeof HTMLDialogElement === 'undefined') return;
    e.preventDefault();
    if (!lb) {
      lb = document.createElement('dialog');
      lb.className = 'lb';
      lb.setAttribute('aria-label', T.tViewer || 'Photo viewer');
      lb.innerHTML = '<span class="lb-c"></span><figure class="lb-fig"><img alt=""><figcaption></figcaption></figure>';
      lb.append(
        navButton('lb-x', T.tClose || 'Close', '×', function () { lb.close(); }),
        navButton('lb-p', T.tPrev || 'Previous', '‹', function () { lbShow(lbAt - 1); }),
        navButton('lb-n', T.tNext || 'Next', '›', function () { lbShow(lbAt + 1); })
      );
      document.body.appendChild(lb);
      lbImg = lb.querySelector('img');
      lbCap = lb.querySelector('figcaption');
      lbCount = lb.querySelector('.lb-c');
      lb.addEventListener('click', function (ev) { if (ev.target === lb || ev.target.classList.contains('lb-fig')) lb.close(); });
      lb.addEventListener('keydown', function (ev) {
        if (ev.key === 'ArrowLeft') lbShow(lbAt - 1);
        if (ev.key === 'ArrowRight') lbShow(lbAt + 1);
      });
      lb.addEventListener('touchstart', function (ev) { lbX = ev.touches[0].clientX; }, { passive: true });
      lb.addEventListener('touchend', function (ev) {
        var dx = ev.changedTouches[0].clientX - lbX;
        if (lbX !== null && Math.abs(dx) > 50) lbShow(lbAt + (dx < 0 ? 1 : -1));
        lbX = null;
      });
    }
    lbItems = Array.prototype.filter.call(a.closest('[data-lightbox]').querySelectorAll('a'), function (x) { return !x.closest('[hidden]'); });
    lb.querySelector('.lb-p').hidden = lb.querySelector('.lb-n').hidden = lbItems.length < 2;
    lbShow(lbItems.indexOf(a));
    lb.showModal();
  });

  // Careers: "Apply for this role" picks the position in the form
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-position]'), sel = document.getElementById('job-position');
    if (!btn || !sel) return;
    sel.value = btn.dataset.position;
    setTimeout(function () { var nm = document.getElementById('job-name'); if (nm) nm.focus({ preventScroll: true }); }, 450);
  });

  if (reduced || !('IntersectionObserver' in window)) return;

  var io = new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, { rootMargin: '0px 0px 10% 0px' });

  // Scroll reveal: siblings stagger, two-column blocks slide in from either side
  var reveal = '.sec-head,.prog .row,.reason,.tcard,.ecard,.ntc,.vid,.job,.split>div,.courseblock,.facts>div,.faq details,.contact-list li,.map,.cta-band .wrap>*,.ticks li,.fgrid>div';
  document.querySelectorAll(reveal).forEach(function (el) {
    var p = el.parentNode, i = Array.prototype.indexOf.call(p.children, el);
    if (p.matches('.split,.cta-band .wrap')) el.classList.add(i ? 'rv-r' : 'rv-l');
    else el.style.setProperty('--d', Math.min(i, 5));
    el.classList.add('rv');
    // drop the reveal classes once done so hover transforms work again
    el.addEventListener('animationend', function done(e) {
      if (e.target !== el) return;
      el.classList.remove('rv', 'rv-l', 'rv-r', 'in');
      el.removeEventListener('animationend', done);
    });
    io.observe(el);
  });

  // Smart board: type the lesson out line by line
  document.querySelectorAll('.board .ch').forEach(function (ch) {
    ch.innerHTML = ch.innerHTML.split(/<br\s*\/?>/i).map(function (l, i) {
      return '<span class="ln" style="--i:' + i + '">' + (l.trim() || '&nbsp;') + '</span>';
    }).join('');
    io.observe(ch.closest('.board'));
  });

  // Class strip becomes an endless marquee
  var strip = document.querySelector('.strip .wrap');
  if (strip) {
    var half = document.createElement('div'), track = document.createElement('div'), once = strip.innerHTML;
    half.className = 'half';
    half.innerHTML = once + (once + once).replace(/<span>/g, '<span aria-hidden="true">');
    var copy = half.cloneNode(true);
    copy.setAttribute('aria-hidden', 'true');
    track.className = 'track';
    track.append(half, copy);
    strip.replaceChildren(track);
    strip.classList.add('marq');
  }

  // Floating triangles behind the hero and page headers
  var tris = [[5, 20, 22, 9], [16, 74, 14, 12], [36, 10, 10, 8], [60, 82, 18, 11], [76, 18, 12, 10], [90, 62, 26, 13], [48, 46, 8, 7]];
  document.querySelectorAll('.hero,.phead').forEach(function (h) {
    tris.forEach(function (t, i) {
      var s = document.createElement('span');
      s.className = i % 3 ? 'tri' : 'tri w';
      s.setAttribute('aria-hidden', 'true');
      s.style.cssText = 'left:' + t[0] + '%;top:' + t[1] + '%;width:' + t[2] + 'px;animation-duration:' + t[3] + 's;animation-delay:-' + i * 1.7 + 's';
      h.appendChild(s);
    });
  });

  // Hero logo drifts against the cursor
  var hero = document.querySelector('.hero'), art = hero && hero.querySelector('.hero-art');
  if (art && window.matchMedia('(hover: hover)').matches) {
    hero.addEventListener('mousemove', function (e) {
      var r = hero.getBoundingClientRect();
      art.style.setProperty('--mx', ((e.clientX - r.left) / r.width - 0.5).toFixed(3));
      art.style.setProperty('--my', ((e.clientY - r.top) / r.height - 0.5).toFixed(3));
    });
    hero.addEventListener('mouseleave', function () {
      art.style.setProperty('--mx', 0);
      art.style.setProperty('--my', 0);
    });
  }
  // Blog share bar: native share sheet (mobile) and copy link
  document.querySelectorAll('[data-share]').forEach(function (bar) {
    var data = { title: bar.dataset.title, url: bar.dataset.url }, msg = bar.querySelector('.sharebar-msg');
    var native = bar.querySelector('[data-share-native]'), copy = bar.querySelector('[data-share-copy]');
    if (native && navigator.share) {
      native.hidden = false;
      native.addEventListener('click', function () { navigator.share(data).catch(function () {}); });
    }
    if (copy) {
      copy.addEventListener('click', function () {
        var done = function () { msg.textContent = copy.dataset.copied; setTimeout(function () { msg.textContent = ''; }, 2500); };
        if (navigator.clipboard && window.isSecureContext) {
          navigator.clipboard.writeText(data.url).then(done);
        } else {
          var t = document.createElement('textarea');
          t.value = data.url; t.setAttribute('readonly', ''); t.style.position = 'fixed'; t.style.opacity = '0';
          document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove(); done();
        }
      });
    }
  });
})();
