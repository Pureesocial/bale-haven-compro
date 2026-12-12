(() => {
  const lead = document.querySelector('[data-lead-id]');
  if (lead && (window.gtag || window.fbq)) {
    const key = `balehaven_lead_${lead.dataset.leadId}`;
    let fired = false;
    try {
      fired = sessionStorage.getItem(key) === '1';
    } catch (error) {
      console.warn('Tidak dapat membaca status pelacakan lead:', error);
    }
    if (!fired) {
      if (window.gtag) window.gtag('event', 'generate_lead');
      if (window.fbq) window.fbq('track', 'Lead');
      try {
        sessionStorage.setItem(key, '1');
      } catch (error) {
        console.warn('Tidak dapat menyimpan status pelacakan lead:', error);
      }
    }
  }

  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href]');
    if (!link) return;
    const host = new URL(link.href, window.location.href).hostname.toLowerCase();
    if (host !== 'wa.me' && host !== 'api.whatsapp.com' && host !== 'web.whatsapp.com') return;

    if (window.gtag) window.gtag('event', 'whatsapp_click');
    if (window.fbq) window.fbq('track', 'Contact');
  });
})();
