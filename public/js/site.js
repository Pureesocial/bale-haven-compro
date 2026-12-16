(() => {
  const io = 'IntersectionObserver' in window
    ? new IntersectionObserver((es) => es.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }), { threshold: .12 })
    : null;
  document.querySelectorAll('.reveal').forEach((el) => (io ? io.observe(el) : el.classList.add('in')));

  // Parameter iklan disimpan di sesi agar tetap terbawa antar halaman
  const keys = ['utm_source', 'utm_campaign', 'utm_content', 'ad_code', 'fbclid', 'gclid'];
  const params = new URLSearchParams(location.search);
  keys.forEach((k) => { if (params.get(k)) sessionStorage.setItem(k, params.get(k)); });
  document.querySelectorAll('form[data-inquiry] input[type=hidden][data-track]').forEach((i) => {
    i.value = sessionStorage.getItem(i.dataset.track) || '';
  });

  document.querySelectorAll('form[data-inquiry]').forEach((f) => f.addEventListener('submit', () => {
    const b = f.querySelector('button[type=submit]');
    b.disabled = true; b.textContent = (window.BH && BH.t.sending) || 'Mengirim…';
  }));
})();

(() => {
  const burger = document.querySelector('.bh-burger');
  const nav = document.getElementById('mainnav');
  if (burger && nav) {
    const set = (o) => { nav.classList.toggle('open', o); burger.setAttribute('aria-expanded', o); document.body.classList.toggle('nav-open', o); };
    burger.addEventListener('click', () => set(!nav.classList.contains('open')));
    nav.addEventListener('click', (e) => { if (e.target.closest('a')) set(false); });
  }

  // Menu bahasa: tutup saat klik di luar atau tekan Escape
  const lang = document.querySelector('details.lang');
  if (lang) {
    document.addEventListener('click', (e) => { if (!lang.contains(e.target)) lang.open = false; });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && lang.open) { lang.open = false; lang.querySelector('summary').focus(); } });
  }

  // Reels: iframe/video dimuat setelah tombol putar ditekan
  document.querySelectorAll('[data-reel]').forEach((card) => card.querySelector('button').addEventListener('click', () => {
    const el = document.createElement(card.dataset.kind === 'video' ? 'video' : 'iframe');
    el.src = card.dataset.reel;
    if (el.tagName === 'VIDEO') { el.controls = true; el.autoplay = true; el.playsInline = true; } else { el.allow = 'autoplay; fullscreen'; el.setAttribute('allowfullscreen', ''); el.loading = 'lazy'; }
    el.title = card.dataset.title;
    card.querySelector('.reel-frame').replaceChildren(el);
    card.classList.add('playing');
  }));

  // Peta: pilih tempat terdekat untuk memindahkan pin di Google Maps
  const map = document.querySelector('[data-map]');
  if (map) {
    const frame = map.querySelector('iframe');
    const open = document.querySelector('[data-map-open]');
    const reset = document.querySelector('[data-map-reset]');
    const places = document.querySelectorAll('[data-place]');
    const embed = (q, z) => `https://www.google.com/maps?q=${encodeURIComponent(q)}&z=${z}&hl=${map.dataset.hl}&output=embed`;
    const show = (q, z, btn) => {
      frame.src = embed(q, z);
      open.href = q === map.dataset.home && open.dataset.default ? open.dataset.default : `https://www.google.com/maps?q=${encodeURIComponent(q)}`;
      places.forEach((b) => b.classList.toggle('on', b === btn));
      reset.hidden = !btn;
    };
    places.forEach((b) => b.addEventListener('click', () => show(b.dataset.place, 15, b)));
    reset.addEventListener('click', () => show(map.dataset.home, 16, null));
  }

  // Galeri foto proyek developer
  document.querySelectorAll('[data-proj]').forEach((g) => {
    const main = g.querySelector('.proj-main');
    g.querySelectorAll('[data-src]').forEach((b) => b.addEventListener('click', () => {
      main.src = b.dataset.src;
      g.querySelectorAll('[data-src]').forEach((x) => x.setAttribute('aria-pressed', x === b));
    }));
  });

  // Filter kategori unit
  document.querySelectorAll('[data-filter]').forEach((b) => b.addEventListener('click', () => {
    document.querySelectorAll('[data-filter]').forEach((x) => x.classList.toggle('on', x === b));
    document.querySelectorAll('.ucard').forEach((c) => { c.hidden = b.dataset.filter !== '*' && c.dataset.cat !== b.dataset.filter; });
  }));

  document.querySelectorAll('[data-unit-media]').forEach((media) => {
    const images = media.querySelectorAll('[data-unit-image]');
    const buttons = media.querySelectorAll('[data-unit-photo]');
    buttons.forEach((button) => button.addEventListener('click', () => {
      const selected = Number(button.dataset.unitPhoto);
      images.forEach((image, i) => { image.hidden = i !== selected; });
      buttons.forEach((item, i) => item.setAttribute('aria-pressed', i === selected ? 'true' : 'false'));
    }));
  });

  // Tab denah & video (iframe video baru dimuat saat tab dibuka)
  const loadVid = (p) => { const f = p.querySelector('iframe[data-src]'); if (f && !f.src) f.src = f.dataset.src; };
  const firstVid = document.querySelector('.vid:not([hidden])');
  if (firstVid) { 'IntersectionObserver' in window ? new IntersectionObserver((es, ob) => { if (es[0].isIntersecting) { loadVid(firstVid); ob.disconnect(); } }, { rootMargin: '300px' }).observe(firstVid) : loadVid(firstVid); }
  document.querySelectorAll('[data-tab]').forEach((b) => b.addEventListener('click', () => {
    const target = document.getElementById(b.dataset.tab);
    const group = target.dataset.group;
    b.parentElement.querySelectorAll('[data-tab]').forEach((x) => { x.classList.toggle('on', x === b); x.setAttribute('aria-selected', x === b); });
    document.querySelectorAll('[data-group="' + group + '"]').forEach((p) => { p.hidden = p !== target; });
    loadVid(target);
  }));

  const BH = window.BH; if (!BH) return;
  const T = BH.t;
  const loc = BH.locale || 'id';
  const nf = (v, d) => v.toLocaleString(loc, { minimumFractionDigits: d, maximumFractionDigits: d });
  const rp = (v) => ['ja', 'id'].includes(loc) ? jt(v) : 'Rp' + nf(Math.round(v), 0);
  // Format harga seragam dengan sisi server (Content::price): juta/miliar, atau 億・万 / 亿・万 / 억・만 untuk ja/zh/ko.
  const cjk = { ja: ['億', '万', '', 'ルピア'], zh: ['亿', '万', '', '印尼盾'], ko: ['억', '만', ' ', ' 루피아'] }[loc];
  const jt = (v) => {
    if (cjk) {
      const w = Math.round(v / 1e4) * 1e4;
      const b = Math.floor(w / 1e8);
      const s = Math.round((w - b * 1e8) / 1e4);
      const parts = [];
      if (b) parts.push(b.toLocaleString(loc) + cjk[0]);
      if (s || !b) parts.push(s.toLocaleString(loc) + cjk[1]);
      return parts.join(cjk[2]) + cjk[3];
    }
    const big = v >= 1e9;
    return 'Rp' + (big ? v / 1e9 : v / 1e6).toLocaleString(loc, { maximumFractionDigits: big ? 3 : 1 }) + ' ' + (big ? T.miliar : T.juta);
  };
  const fill = (root, units) => {
    const us = root.querySelector('[data-unit]'), fs = root.querySelector('[data-floor]');
    us.innerHTML = units.map((u, i) => '<option value="' + i + '"></option>').join('');
    units.forEach((u, i) => { us.options[i].textContent = u.label; });
    const floors = () => {
      const u = units[us.value];
      fs.innerHTML = '';
      u.floors.forEach((f, i) => { const o = document.createElement('option'); o.value = i; o.textContent = f.floor + ' — ' + jt(f.price); fs.appendChild(o); });
    };
    us.addEventListener('change', () => { floors(); root.dispatchEvent(new Event('calc')); });
    fs.addEventListener('change', () => root.dispatchEvent(new Event('calc')));
    floors();
    return () => { const u = units[us.value]; return { u, f: u.floors[fs.value] }; };
  };
  const out = (root, k, v) => { const e = root.querySelector('[data-o="' + k + '"]'); if (e) e.textContent = v; };

  const pay = document.getElementById('paycalc');
  const withFloors = BH.units.filter((u) => u.floors.length);
  if (pay && withFloors.length) {
    const sel = fill(pay, withFloors);
    const run = () => {
      const { f } = sel(); if (!f) return; const p = f.price, P = BH.pay;
      out(pay, 'price', rp(p)); out(pay, 'bf', rp(P.bf));
      out(pay, 'p1', rp(p * P.p1 / 100 - P.bf)); out(pay, 'p2', rp(p * P.p2 / 100)); out(pay, 'p3', rp(p * P.p3 / 100));
    };
    pay.addEventListener('calc', run); run();
  }

  const roi = document.getElementById('roicalc');
  const roiUnits = withFloors;
  if (roi && roiUnits.length) {
    const sel = fill(roi, roiUnits);
    const occ = roi.querySelector('[data-occ]'), chart = document.getElementById('roichart');
    const pts = [65, 75, 80, 85];
    const netAt = (r, o) => {
      const known = pts.filter((p) => r[p] != null);
      if (!known.length) return 0;
      if (o <= known[0]) return r[known[0]];
      for (let i = 1; i < known.length; i++) {
        if (o <= known[i]) { const a = known[i - 1], b = known[i]; return r[a] + (r[b] - r[a]) * (o - a) / (b - a); }
      }
      return r[known[known.length - 1]];
    };
    const run = () => {
      const { u, f } = sel(); if (!f) return;
      const link = document.querySelector('[data-roi-contact]');
      const target = new URL(link.href);
      target.searchParams.set('unit', u.key);
      link.href = target.href;
      const missing = !u.roi || !pts.some((key) => u.roi[key] != null);
      document.querySelector('[data-roi-missing]').hidden = !missing;
      occ.disabled = missing;
      if (missing) {
        roi.querySelectorAll('[data-o]').forEach((el) => { el.textContent = '—'; });
        out(roi, 'price', jt(f.price));
        out(roi, 'y1', jt(f.price * BH.roi.g / 100));
        document.querySelectorAll('[data-scenario]').forEach((el) => { el.textContent = '—'; });
        chart.replaceChildren();
        return;
      }
      const o = +occ.value, net = netAt(u.roi, o), p = f.price, L = BH.roi.years;
      const minimum = p * BH.roi.g / 100;
      const y1 = Math.max(minimum, net);
      const cum = y1 + (L - 1) * net;
      const bep = y1 >= p ? p / y1 : net > 0 ? 1 + (p - y1) / net : null;
      document.querySelectorAll('[data-scenario]').forEach((el) => {
        const annual = netAt(u.roi, Number(el.dataset.scenario));
        const total = Math.max(annual, minimum) + (L - 1) * annual;
        el.textContent = `${jt(total)} · ${nf(total / p, 2)}×`;
      });
      roi.querySelector('[data-occ-l]').textContent = o + '%';
      out(roi, 'price', rp(p)); out(roi, 'month', rp(net / 12)); out(roi, 'yield', nf(net / p * 100, 1) + '%');
      out(roi, 'year', rp(net)); out(roi, 'bep', bep ? T.years.replace(':n', nf(bep, 1)) : '–');
      out(roi, 'y1', jt(y1)); out(roi, 'cum', `${jt(cum)} · ${nf(cum / p, 2)}×`);
      const vals = Array.from({ length: L }, (_, i) => y1 + i * net), max = vals[L - 1] || 1;
      chart.innerHTML = vals.map((v, i) => '<i class="' + (v >= p ? 'ok' : '') + '" style="height:' + Math.max(3, v / max * 100) + '%"       title="' + T.year.replace(':n', i + 1) + ': ' + jt(v) + '"></i>').join('')
              + '<b class="line" style="bottom:' + Math.min(100, p / max * 100) + '%"><span>' + T.bep + '</span></b>';
    };
    roi.addEventListener('calc', run); occ.addEventListener('input', run); run();
  }
})();
