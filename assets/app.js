(function () {
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return [].slice.call((c || document).querySelectorAll(s)); };
  var fine = window.matchMedia && matchMedia('(pointer:fine)').matches;

  // Preloader
  function hidePre() { var p = $('#pre'); if (p) p.classList.add('off'); }
  addEventListener('load', function () { setTimeout(hidePre, 500); });
  setTimeout(hidePre, 2500);

  // Skroll chizig'i va tepaga tugmasi
  var prog = $('#prog'), topB = $('#top');
  function sc() {
    var h = document.documentElement, m = h.scrollHeight - h.clientHeight;
    prog.style.width = (m > 0 ? h.scrollTop / m * 100 : 0) + '%';
    topB.classList.toggle('on', h.scrollTop > 500);
  }
  addEventListener('scroll', sc, { passive: true }); sc();
  topB.onclick = function () { scrollTo({ top: 0, behavior: 'smooth' }); };

  // Yopishib turuvchi navbar: balandlik va skrolldagi soya
  var hdr = $('.hud');
  if (hdr) {
    var setHdrH = function () { document.documentElement.style.setProperty('--header-h', hdr.offsetHeight + 'px'); };
    var hdrSc = function () { hdr.classList.toggle('scrolled', (window.scrollY || document.documentElement.scrollTop) > 8); };
    setHdrH();
    addEventListener('resize', setHdrH, { passive: true });
    addEventListener('load', setHdrH);
    addEventListener('scroll', hdrSc, { passive: true });
    hdrSc();
  }

  // Sichqoncha nuri
  var g = $('#glow');
  if (fine) addEventListener('mousemove', function (e) { g.style.left = e.clientX + 'px'; g.style.top = e.clientY + 'px'; });

  // Mobil menyu
  var nt = $('.nav-toggle');
  if (nt) nt.onclick = function () { $('.nav-links').classList.toggle('open'); };

  // Paydo bo'lish animatsiyasi
  var io = 'IntersectionObserver' in window ? new IntersectionObserver(function (es) {
    es.forEach(function (e) {
      if (!e.isIntersecting) return;
      var el = e.target; el.classList.add('in'); io.unobserve(el);
      setTimeout(function () { el.classList.remove('rv', 'in'); el.style.transitionDelay = ''; }, 1100);
    });
  }, { threshold: .1 }) : null;
  $$('.card,.feat div,.stat,.section-title,.cta,.rev,.contact-item,.about-text,.opt').forEach(function (el, i) {
    if (!io) return;
    el.classList.add('rv'); el.style.transitionDelay = (i % 4) * 80 + 'ms'; io.observe(el);
  });

  // Raqamlar sanaladi
  $$('.stat b').forEach(function (b) {
    var m = b.textContent.match(/^([\d\s]+)(.*)$/); if (!m || !io) return;
    var n = parseInt(m[1].replace(/\s/g, ''), 10), suf = m[2], done = false;
    new IntersectionObserver(function (es, ob) {
      if (!es[0].isIntersecting || done) return; done = true; ob.disconnect();
      var t0 = performance.now();
      (function step(t) {
        var k = Math.min(1, (t - t0) / 1400), v = Math.round(n * (1 - Math.pow(1 - k, 3)));
        b.textContent = String(v).replace(/\B(?=(\d{3})+(?!\d))/g, ' ') + suf;
        if (k < 1) requestAnimationFrame(step);
      })(t0);
    }).observe(b);
  });

  // Yozuv "terilishi"
  var ty = $('.typed');
  if (ty) {
    var words = JSON.parse(ty.getAttribute('data-typed')), wi = 0, ci = 0, del = false;
    (function tick() {
      var w = words[wi];
      ty.textContent = w.slice(0, ci);
      if (!del && ci === w.length) { del = true; return setTimeout(tick, 1400); }
      if (del && ci === 0) { del = false; wi = (wi + 1) % words.length; }
      ci += del ? -1 : 1;
      setTimeout(tick, del ? 40 : 90);
    })();
  }

  // Uchib yuruvchi taomlar
  var fl = $('#float');
  if (fl) {
    var em = ['🍔', '🍟', '🥤', '🧀', '🍅', '🥬', '🌶️'];
    for (var i = 0; i < 12; i++) {
      var s = document.createElement('span'); s.className = 'fl'; s.textContent = em[i % em.length];
      s.style.left = Math.random() * 100 + '%'; s.style.fontSize = (1.2 + Math.random() * 1.6) + 'rem';
      s.style.animationDuration = (10 + Math.random() * 12) + 's'; s.style.animationDelay = (-Math.random() * 20) + 's';
      fl.appendChild(s);
    }
  }

  // Burgerni bossangiz — emoji yomg'iri
  var hi = $('.hero-img img');
  if (hi) hi.onclick = function (e) {
    var em2 = ['🍔', '🍟', '🥤', '🔥', '😋', '🧀'];
    for (var i = 0; i < 16; i++) (function () {
      var b = document.createElement('span'); b.className = 'burst'; b.textContent = em2[Math.floor(Math.random() * em2.length)];
      b.style.left = e.clientX + 'px'; b.style.top = e.clientY + 'px'; document.body.appendChild(b);
      var a = Math.random() * Math.PI * 2, d = 90 + Math.random() * 150;
      requestAnimationFrame(function () {
        b.style.transform = 'translate(' + Math.cos(a) * d + 'px,' + (Math.sin(a) * d - 60) + 'px) rotate(' + (Math.random() * 360) + 'deg)'; b.style.opacity = 0;
      });
      setTimeout(function () { b.remove(); }, 1000);
    })();
  };

  // Kartochkalar 3D egilishi
  if (fine) $$('.card').forEach(function (c) {
    c.addEventListener('mousemove', function (e) {
      if (c.classList.contains('rv')) return;
      var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      c.style.transform = 'perspective(700px) rotateY(' + x * 10 + 'deg) rotateX(' + -y * 10 + 'deg) translateY(-6px)';
    });
    c.addEventListener('mouseleave', function () { c.style.transform = ''; });
  });

  // Fikrlar aylanib turadi
  var rv = $$('.rev blockquote');
  if (rv.length) { var ri = 0; rv[0].classList.add('on'); setInterval(function () { rv[ri].classList.remove('on'); ri = (ri + 1) % rv.length; rv[ri].classList.add('on'); }, 4000); }

  // Menyu: qidiruv va kategoriya filtri
  var tools = $('.menu-tools');
  if (tools) {
    var q = $('input', tools), cat = 'all', blocks = $$('.cat-block'), none = $('.no-res');
    function apply() {
      var t = q.value.toLowerCase().trim(), any = false;
      blocks.forEach(function (b) {
        var show = 0;
        $$('.card', b).forEach(function (c) {
          var ok = (cat === 'all' || b.dataset.cat === cat) && c.textContent.toLowerCase().indexOf(t) > -1;
          c.style.display = ok ? '' : 'none'; if (ok) show++;
        });
        b.style.display = show ? '' : 'none'; if (show) any = true;
      });
      none.hidden = any;
    }
    q.oninput = apply;
    $$('.chip', tools).forEach(function (ch) {
      ch.onclick = function () {
        $$('.chip', tools).forEach(function (x) { x.classList.remove('on'); });
        ch.classList.add('on'); cat = ch.dataset.c; apply();
      };
    });
  }

  // Olov uchqunlari (canvas)
  var cv = $('#fire');
  if (cv && !(window.matchMedia && matchMedia('(prefers-reduced-motion:reduce)').matches)) {
    var cx = cv.getContext('2d'), W = 0, H = 0, ps = [];
    var rs = function () { W = cv.width = cv.offsetWidth; H = cv.height = cv.offsetHeight; };
    rs(); addEventListener('resize', rs);
    var mk = function (init) {
      return { x: Math.random() * W, y: init ? Math.random() * H : H + 10, r: 1 + Math.random() * 3, vy: .6 + Math.random() * 1.6,
               ph: Math.random() * 6.28, h: 8 + Math.random() * 40, a: .4 + Math.random() * .6 };
    };
    for (var k = 0; k < 80; k++) ps.push(mk(true));
    (function loop() {
      cx.clearRect(0, 0, W, H); cx.globalCompositeOperation = 'lighter';
      ps.forEach(function (p, n) {
        p.y -= p.vy; p.ph += .04; p.x += Math.sin(p.ph) * .6; p.a -= .0025;
        if (p.y < -10 || p.a <= 0) { ps[n] = mk(false); return; }
        var g = cx.createRadialGradient(p.x, p.y, 0, p.x, p.y, p.r * 4);
        g.addColorStop(0, 'hsla(' + p.h + ',100%,60%,' + p.a + ')'); g.addColorStop(1, 'hsla(' + p.h + ',100%,50%,0)');
        cx.fillStyle = g; cx.beginPath(); cx.arc(p.x, p.y, p.r * 4, 0, 6.283); cx.fill();
      });
      requestAnimationFrame(loop);
    })();
  }
})();
