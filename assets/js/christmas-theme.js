/* Flexi Christmas theme — preview first, schedule after approval. */
(function(){
  'use strict';
  const PREVIEW_MODE = false; // Live seasonal schedule: activate from Dec 1, 00:00 Africa/Lagos.
  const START_MONTH = 11; // December (0-based)
  const START_DAY = 1;
  const END_MONTH = 11;
  const END_DAY = 31;
  // Evaluate the seasonal window in Nigeria time (WAT), regardless of visitor timezone.
  const lagosParts = new Intl.DateTimeFormat('en-GB', {
    timeZone: 'Africa/Lagos', year: 'numeric', month: 'numeric', day: 'numeric'
  }).formatToParts(new Date()).reduce(function(parts, part){
    if (part.type !== 'literal') parts[part.type] = Number(part.value);
    return parts;
  }, {});
  const currentMonth = lagosParts.month - 1;
  const currentDay = lagosParts.day;
  const scheduled = (currentMonth > START_MONTH || (currentMonth === START_MONTH && currentDay >= START_DAY)) &&
    (currentMonth < END_MONTH || (currentMonth === END_MONTH && currentDay <= END_DAY));
  if (!PREVIEW_MODE && !scheduled) return;
  document.documentElement.classList.add('flexi-christmas-active');
  document.body.classList.add('flexi-christmas-active');

  const logo = document.querySelector('.flexi-logo-link .flexi-logo-img, .logo-img, img[alt*="Official Logo"]');
  if (logo && !logo.parentElement.classList.contains('flexi-christmas-logo-wrap')) {
    const wrap = document.createElement('span');
    wrap.className = 'flexi-christmas-logo-wrap';
    logo.parentNode.insertBefore(wrap, logo);
    wrap.appendChild(logo);
    const cap = document.createElement('span');
    cap.className = 'flexi-christmas-cap';
    cap.setAttribute('aria-hidden','true');
    cap.innerHTML = '<svg viewBox="0 0 140 110" role="presentation" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="hatRed" x2="0.8" y2="1"><stop stop-color="#ff4b50"/><stop offset=".42" stop-color="#d90819"/><stop offset="1" stop-color="#850714"/></linearGradient><linearGradient id="fur" x2="0" y2="1"><stop stop-color="#fff"/><stop offset=".55" stop-color="#f4f1ee"/><stop offset="1" stop-color="#d6d3d2"/></linearGradient></defs><path d="M12 70C30 37 66 4 103 9c-10 15-4 30 11 43 8 8 14 15 14 24-35-13-77-18-116-6Z" fill="url(#hatRed)" stroke="#9b101a" stroke-width="2"/><path d="M12 69c31-13 75-7 115 7l-3 17C87 78 43 79 9 89 0 84 3 74 12 69Z" fill="url(#fur)" stroke="#dedbd9" stroke-width="2"/><path d="M19 72c29-8 68-5 100 5" fill="none" stroke="#fff" stroke-width="3" opacity=".65"/><circle cx="127" cy="95" r="12" fill="url(#fur)" stroke="#dedbd9" stroke-width="2"/><path d="M40 46c17-18 35-29 51-31" fill="none" stroke="#ff9a9a" stroke-width="3" opacity=".35" stroke-linecap="round"/></svg>';
    wrap.appendChild(cap);
  }

  // Garland, glossy red baubles and poinsettia ornaments across each site header.
  document.querySelectorAll('.flexi-header, header, .header').forEach(function(header){
    if (header.querySelector('.flexi-christmas-header-art')) return;
    header.classList.add('flexi-christmas-header-host');
    const art = document.createElement('div');
    art.className = 'flexi-christmas-header-art';
    art.setAttribute('aria-hidden','true');
    art.innerHTML = '<img src="/assets/images/flexi-christmas-garland.svg" alt="" aria-hidden="true">';
    header.appendChild(art);
  });

  const footer = document.querySelector('.flexi-footer, footer, .footer');
  if (footer && !document.querySelector('.flexi-christmas-lights')) {
    const lights = document.createElement('div');
    lights.className = 'flexi-christmas-lights';
    lights.setAttribute('aria-hidden','true');
    for (let i=0;i<42;i++) {
      const bulb = document.createElement('span');
      bulb.className = 'flexi-christmas-bulb';
      lights.appendChild(bulb);
    }
    footer.insertAdjacentElement('afterend', lights);
  }


})();
