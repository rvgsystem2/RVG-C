/* Real Victory Groups: visitor ginti aur enquiry bhejna.
   GA_ID wahi hai jo purane pages (component/main.blade.php) mein hai, isliye ginti ek hi jagah aati hai.
   Kisi din badle to dono jagah badliye. Khaali kar denge to in pages ki ginti band ho jayegi. */
const GA_ID = 'G-D28Z1KG941';

(() => {
  if (GA_ID) {
    const s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(GA_ID);
    document.head.append(s);
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    window.gtag('js', new Date());
    window.gtag('config', GA_ID);
  }
  // Sirf itna bheja jata hai ki kya dabaya gaya. Naam, number ya message nahi.
  document.addEventListener('click', e => {
    if (typeof window.gtag !== 'function') return;
    const el = e.target.closest('a,button');
    if (!el) return;
    const href = el.getAttribute('href') || '';
    const name = el.dataset.ev || (href.includes('wa.me/918299012292') ? 'whatsapp_click' : href.startsWith('tel:') ? 'call_click' : '');
    if (name) window.gtag('event', name, { page: location.pathname });
  }, true);

  // Enquiry bhejna. Form isko bulata hai; jawab { ok, message }.
  window.rvgSend = async data => {
    const cfg = window.RVG_LEADS;
    if (!cfg) return { ok: false };
    const post = () => fetch(cfg.url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': cfg.token },
      body: JSON.stringify({ ...data, page: location.pathname }),
    });
    try {
      let r = await post();
      if (r.status === 419) { // page der tak khula tha: naya token lekar ek baar phir
        cfg.token = (await (await fetch(cfg.fresh, { headers: { Accept: 'application/json' }, cache: 'no-store' })).json()).token;
        r = await post();
      }
      const j = await r.json().catch(() => ({}));
      if (r.ok && j.success) {
        if (typeof window.gtag === 'function') window.gtag('event', 'generate_lead', { page: location.pathname });
        return { ok: true };
      }
      return { ok: false, message: r.status === 422 ? Object.values(j.errors || {}).flat()[0] : '' };
    } catch (e) { return { ok: false }; }
  };
})();
