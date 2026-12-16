(function () {
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Chiffres qui montent jusqu'a leur valeur
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var target = parseInt(el.getAttribute('data-count'), 10) || 0;
    if (reduce || target === 0) { el.textContent = target; return; }
    var start = null, dur = 900;
    function tick(ts) {
      if (start === null) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
      if (p < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
  });

  // Barres de statistiques
  requestAnimationFrame(function () {
    document.querySelectorAll('[data-w]').forEach(function (el) {
      el.style.width = el.getAttribute('data-w') + '%';
    });
  });

  // Zone de depot de fichier
  var drop = document.querySelector('.drop');
  if (drop) {
    var input = drop.querySelector('input[type=file]');
    var label = drop.querySelector('strong');
    var hint = drop.querySelector('span');
    var defaultLabel = label ? label.textContent : '';
    var defaultHint = hint ? hint.textContent : '';
    ['dragenter', 'dragover'].forEach(function (ev) {
      drop.addEventListener(ev, function () { drop.classList.add('is-over'); });
    });
    ['dragleave', 'drop'].forEach(function (ev) {
      drop.addEventListener(ev, function () { drop.classList.remove('is-over'); });
    });
    input.addEventListener('change', function () {
      if (input.files && input.files[0]) {
        var f = input.files[0];
        label.textContent = f.name;
        hint.textContent = (f.size / 1024 / 1024 >= 1 ? (f.size / 1024 / 1024).toFixed(1) + ' Mo' : Math.max(1, Math.round(f.size / 1024)) + ' Ko') + ' - prêt à envoyer';
        drop.classList.add('has-file');
        var title = document.querySelector('input[name=title]');
        if (title && !title.value) title.value = f.name.replace(/\.[^.]+$/, '');
      } else {
        label.textContent = defaultLabel;
        hint.textContent = defaultHint;
        drop.classList.remove('has-file');
      }
    });
  }

  // Recherche dans la liste des documents
  var search = document.getElementById('docSearch');
  if (search) {
    var docs = Array.prototype.slice.call(document.querySelectorAll('.doc'));
    var none = document.getElementById('noResult');
    search.addEventListener('input', function () {
      var q = search.value.trim().toLowerCase(), shown = 0;
      docs.forEach(function (d) {
        var hit = !q || (d.getAttribute('data-search') || '').indexOf(q) !== -1;
        d.classList.toggle('is-hidden', !hit);
        if (hit) shown++;
      });
      if (none) none.hidden = shown !== 0;
    });
  }

  // Notification qui disparait
  var toast = document.querySelector('.toast');
  if (toast) {
    setTimeout(function () {
      toast.classList.add('is-leaving');
      setTimeout(function () { toast.remove(); }, 450);
    }, 4200);
  }

  // Apparition au defilement (page publique)
  var items = document.querySelectorAll('.reveal');
  if (items.length) {
    if (reduce || !('IntersectionObserver' in window)) {
      items.forEach(function (i) { i.classList.add('is-in'); });
    } else {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
          if (e.isIntersecting) { e.target.classList.add('is-in'); io.unobserve(e.target); }
        });
      }, { threshold: 0.15 });
      items.forEach(function (i) { io.observe(i); });
    }
  }
})();
