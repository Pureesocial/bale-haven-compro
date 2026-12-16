(() => {
  // Pencatat internal untuk dashboard CMS; gagal diam-diam agar tidak mengganggu pengunjung.
  const record = (name, label) => {
    try {
      if (typeof navigator === 'undefined' || !navigator.sendBeacon || typeof FormData === 'undefined') return;
      const data = new FormData();
      data.append('name', name);
      if (label) data.append('label', label);
      data.append('path', window.location.pathname || '/');
      navigator.sendBeacon('/t/e', data);
    } catch (error) {
      console.warn('Pencatatan event gagal:', error);
    }
  };

  // Dengan GTM aktif, event masuk ke dataLayer sebagai custom event (dipakai sebagai trigger di GTM);
  // tanpa GTM, memakai gtag langsung bila GA4 dipasang.
  const track = (name, params) => {
    if (window.bhGtm && window.dataLayer) {
      window.dataLayer.push({ event: name, ...(params || {}) });
    } else if (window.gtag) {
      if (params) window.gtag('event', name, params);
      else window.gtag('event', name);
    }
  };
  const lead = document.querySelector('[data-lead-id]');
  if (lead) {
    const key = `balehaven_lead_${lead.dataset.leadId}`;
    let fired = false;
    try {
      fired = sessionStorage.getItem(key) === '1';
    } catch (error) {
      console.warn('Tidak dapat membaca status pelacakan lead:', error);
    }
    if (!fired) {
      track('generate_lead');
      if (window.fbq) window.fbq('track', 'Lead');
      record('generate_lead');
      try {
        sessionStorage.setItem(key, '1');
      } catch (error) {
        console.warn('Tidak dapat menyimpan status pelacakan lead:', error);
      }
    }
  }

  // Posisi tombol (bukan URL atau isi pesan, yang bisa berisi data pribadi).
  const placement = (link) => {
    if (link.classList?.contains('fab')) return 'fab';
    if (link.closest?.('footer')) return 'footer';
    if (link.closest?.('header')) return 'header';
    return link.closest?.('section[id]')?.id || 'page';
  };

  const onWhatsApp = (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const host = new URL(link.href, window.location.href).hostname.toLowerCase();
    if (host !== 'wa.me' && host !== 'api.whatsapp.com' && host !== 'web.whatsapp.com') return;

    const where = placement(link);
    track('whatsapp_click', { placement: where });
    if (window.fbq) window.fbq('track', 'Contact');
    record('whatsapp_click', where);
  };

  document.addEventListener('click', onWhatsApp);
  document.addEventListener('auxclick', (event) => { if (event.button === 1) onWhatsApp(event); });
})();
