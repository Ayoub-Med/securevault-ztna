(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var root = document.documentElement;
  var $ = function (s, c) { return (c || document).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

  /* ---------- Apparence : mode clair/sombre et palettes ---------- */
  function setTheme(t) {
    root.classList.add('theme-anim');
    root.setAttribute('data-theme', t);
    try { localStorage.setItem('sv-theme', t); } catch (e) {}
    setTimeout(function () { root.classList.remove('theme-anim'); }, 500);
  }
  function setPalette(p) {
    root.setAttribute('data-palette', p);
    try { localStorage.setItem('sv-palette', p); } catch (e) {}
    markPalette();
  }
  function markPalette() {
    var cur = root.getAttribute('data-palette') || 'violet';
    $$('[data-palette]').forEach(function (b) {
      if (b.tagName === 'BUTTON') b.setAttribute('aria-pressed', b.getAttribute('data-palette') === cur ? 'true' : 'false');
    });
  }
  $$('[data-theme-toggle]').forEach(function (b) {
    b.addEventListener('click', function () { setTheme(root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'); });
  });
  $$('[data-set-theme]').forEach(function (b) {
    b.addEventListener('click', function () { setTheme(b.getAttribute('data-set-theme')); });
  });
  $$('button[data-palette]').forEach(function (b) {
    b.addEventListener('click', function () { setPalette(b.getAttribute('data-palette')); });
  });
  markPalette();

  /* ---------- Barre de chargement entre deux pages ---------- */
  var bar = document.createElement('div');
  bar.className = 'topbar';
  document.body.appendChild(bar);
  function startBar() { bar.className = 'topbar'; void bar.offsetWidth; bar.className = 'topbar is-run'; }
  function endBar() { bar.className = 'topbar is-done'; }
  window.addEventListener('pageshow', endBar);
  document.addEventListener('click', function (e) {
    var a = e.target.closest && e.target.closest('a[href]');
    if (!a || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
    var href = a.getAttribute('href');
    if (!href || href.charAt(0) === '#' || /\/download$/.test(href) || a.hasAttribute('download')) return;
    if (a.origin !== location.origin) return;
    startBar();
  });

  /* ---------- Chiffres qui montent ---------- */
  function countUp(el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
    var suffix = el.getAttribute('data-suffix') || '';
    if (reduce || target === 0) { el.textContent = target + suffix; return; }
    var start = null, dur = 1000;
    function tick(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  }
  $$('[data-count]').forEach(function (el) {
    if (el.hasAttribute('data-lazy') && 'IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (en) {
        en.forEach(function (x) { if (x.isIntersecting) { countUp(el); io.disconnect(); } });
      }, { threshold: 0.5 });
      io.observe(el);
    } else { countUp(el); }
  });

  /* ---------- Barres de statistiques ---------- */
  requestAnimationFrame(function () {
    $$('[data-w]').forEach(function (el) { el.style.width = el.getAttribute('data-w') + '%'; });
  });

  /* ---------- Zone de depot + envoi anime ---------- */
  var drop = $('.drop');
  if (drop) {
    var input = $('input[type=file]', drop), label = $('strong', drop), hint = $('span', drop);
    var defLabel = label.textContent, defHint = hint.textContent;
    var prog = document.createElement('i'); prog.className = 'drop-progress'; drop.appendChild(prog);
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-over'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-over'); }); });
    input.addEventListener('change', function () {
      var f = input.files && input.files[0];
      if (f) {
        label.textContent = f.name;
        hint.textContent = (f.size >= 1048576 ? (f.size / 1048576).toFixed(1) + ' Mo' : Math.max(1, Math.round(f.size / 1024)) + ' Ko') + ' - prêt à envoyer';
        drop.classList.add('has-file');
        var t = $('input[name=title]');
        if (t && !t.value) t.value = f.name.replace(/\.[^.]+$/, '');
      } else { label.textContent = defLabel; hint.textContent = defHint; drop.classList.remove('has-file'); }
    });
    var form = drop.closest('form');
    if (form) form.addEventListener('submit', function () {
      var btn = $('button[type=submit]', form);
      if (btn) { btn.classList.add('is-loading'); btn.textContent = 'Envoi en cours'; }
      drop.classList.add('is-sending'); startBar();
    });
  }

  /* ---------- Recherche dans les documents ---------- */
  var search = document.getElementById('docSearch');
  if (search) {
    var docs = $$('.doc'), none = document.getElementById('noResult');
    search.addEventListener('input', function () {
      var q = search.value.trim().toLowerCase(), shown = 0;
      docs.forEach(function (d) {
        var hit = !q || (d.getAttribute('data-search') || '').indexOf(q) !== -1;
        d.classList.toggle('is-hidden', !hit); if (hit) shown++;
      });
      if (none) none.hidden = shown !== 0 || docs.length === 0;
    });
  }

  /* ---------- Notification ---------- */
  var toast = $('.toast');
  if (toast) setTimeout(function () {
    toast.classList.add('is-leaving'); setTimeout(function () { toast.remove(); }, 450);
  }, 4200);

  /* ---------- Apparition au defilement ---------- */
  var items = $$('.reveal');
  if (items.length) {
    if (reduce || !('IntersectionObserver' in window)) items.forEach(function (i) { i.classList.add('is-in'); });
    else {
      var io2 = new IntersectionObserver(function (en) {
        en.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('is-in'); io2.unobserve(e.target); } });
      }, { threshold: 0.15 });
      items.forEach(function (i) { io2.observe(i); });
    }
  }

  /* ---------- Recit au defilement ---------- */
  var story = $('.story');
  if (story && !reduce) {
    var steps = $$('.story-steps li', story), cards = $$('.story-card', story), fill = $('.story-progress i', story);
    var current = -1;
    function setStep(i) {
      if (i === current) return; current = i;
      steps.forEach(function (s, k) { s.classList.toggle('is-on', k === i); });
      cards.forEach(function (c, k) { c.classList.toggle('is-on', k === i); });
    }
    function onScroll() {
      var r = story.getBoundingClientRect(), total = story.offsetHeight - window.innerHeight;
      var p = Math.min(1, Math.max(0, -r.top / (total || 1)));
      setStep(Math.min(steps.length - 1, Math.floor(p * steps.length)));
      if (fill) fill.style.width = (p * 100) + '%';
    }
    window.addEventListener('scroll', onScroll, { passive: true }); window.addEventListener('resize', onScroll); onScroll();
  } else if (story) { $$('.story-steps li, .story-card', story).forEach(function (e) { e.classList.add('is-on'); }); }

  /* ---------- Lueur du hero + inclinaison 3D ---------- */
  var hero = $('.lp-hero');
  if (hero && !reduce) {
    var raf = null;
    hero.addEventListener('pointermove', function (e) {
      if (raf) return;
      raf = requestAnimationFrame(function () {
        var r = hero.getBoundingClientRect();
        hero.style.setProperty('--mx', (e.clientX - r.left) + 'px');
        hero.style.setProperty('--my', (e.clientY - r.top) + 'px');
        raf = null;
      });
    });
  }
  if (!reduce) $$('[data-tilt]').forEach(function (el) {
    el.addEventListener('pointermove', function (e) {
      var r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
      el.classList.add('is-tilting');
      el.style.transform = 'perspective(900px) rotateX(' + (-y * 7).toFixed(2) + 'deg) rotateY(' + (x * 9).toFixed(2) + 'deg) translateY(-4px)';
    });
    el.addEventListener('pointerleave', function () { el.classList.remove('is-tilting'); el.style.transform = ''; });
  });
})();
