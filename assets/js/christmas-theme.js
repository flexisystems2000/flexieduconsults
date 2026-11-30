/* Flexi Christmas theme — preview first, schedule after approval. */
(function(){
  'use strict';
  const PREVIEW_MODE = true; // Set false after review to activate from Dec 1, 00:00 WAT.
  const START_MONTH = 11; // December (0-based)
  const START_DAY = 1;
  const END_MONTH = 11;
  const END_DAY = 31;
  const now = new Date();
  const scheduled = (now.getMonth() > START_MONTH || (now.getMonth() === START_MONTH && now.getDate() >= START_DAY)) &&
    (now.getMonth() < END_MONTH || (now.getMonth() === END_MONTH && now.getDate() <= END_DAY));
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
    cap.innerHTML = '<svg viewBox="0 0 120 100" role="presentation"><path d="M10 65 C24 37 50 8 82 8 C75 27 88 43 108 55 L108 77 C77 61 40 62 10 65Z" fill="#d71920" stroke="#a80f17" stroke-width="3"/><path d="M10 65 C39 54 77 58 108 77 L105 89 C73 73 39 72 8 82 C1 78 3 69 10 65Z" fill="#fff" stroke="#e7e7e7" stroke-width="3"/><circle cx="108" cy="88" r="10" fill="#fff" stroke="#e7e7e7" stroke-width="3"/></svg>';
    wrap.appendChild(cap);
  }

  // Garland, glossy red baubles and poinsettia ornaments across each site header.
  document.querySelectorAll('.flexi-header, header, .header').forEach(function(header){
    if (header.querySelector('.flexi-christmas-header-art')) return;
    header.classList.add('flexi-christmas-header-host');
    const art = document.createElement('div');
    art.className = 'flexi-christmas-header-art';
    art.setAttribute('aria-hidden','true');
    art.innerHTML = '<svg viewBox="0 0 1200 92" preserveAspectRatio="none"><path d="M-10 8 Q120 88 250 25 T510 26 T770 25 T1030 27 T1210 8" fill="none" stroke="#164b2c" stroke-width="17" stroke-linecap="round"/><path d="M-10 8 Q120 88 250 25 T510 26 T770 25 T1030 27 T1210 8" fill="none" stroke="#28733e" stroke-width="9" stroke-linecap="round" stroke-dasharray="3 8"/><g fill="#0b3c24"><path d="M80 25l-48 -17 38 31 -53 4 60 6 21 -19zM210 45l-45 -22 37 37 -54 -1 58 17 25 -20zM380 26l-45 -18 35 34 -55 4 58 9 24 -20zM560 30l-45 -20 35 36 -55 2 58 12 23 -20zM745 28l-48 -19 39 35 -56 3 61 12 22 -20zM925 32l-46 -20 35 36 -55 1 59 13 22 -20zM1090 25l-47 -18 38 35 -54 3 60 10 23 -20z"/></g><g fill="#d71920" stroke="#f4b2a8" stroke-width="2"><circle cx="150" cy="47" r="12"/><circle cx="330" cy="35" r="11"/><circle cx="510" cy="39" r="13"/><circle cx="690" cy="39" r="11"/><circle cx="870" cy="38" r="13"/><circle cx="1050" cy="42" r="12"/></g><g fill="#bd1521" stroke="#f4c2a9" stroke-width="1.5"><g transform="translate(260 26)"><ellipse cy="-9" rx="6" ry="11"/><ellipse cy="9" rx="6" ry="11"/><ellipse cx="-9" rx="11" ry="6"/><ellipse cx="9" rx="11" ry="6"/><circle r="5" fill="#e6b64b"/></g><g transform="translate(790 24)"><ellipse cy="-9" rx="6" ry="11"/><ellipse cy="9" rx="6" ry="11"/><ellipse cx="-9" rx="11" ry="6"/><ellipse cx="9" rx="11" ry="6"/><circle r="5" fill="#e6b64b"/></g><g transform="translate(1150 30)"><ellipse cy="-9" rx="6" ry="11"/><ellipse cy="9" rx="6" ry="11"/><ellipse cx="-9" rx="11" ry="6"/><ellipse cx="9" rx="11" ry="6"/><circle r="5" fill="#e6b64b"/></g></g></svg>';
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

  // Lightweight festive glints, intentionally limited to avoid visual clutter.
  const marks = ['✦','✧','❄'];
  for(let i=0;i<9;i++){
    const sparkle=document.createElement('span');
    sparkle.className='flexi-christmas-sparkle';
    sparkle.setAttribute('aria-hidden','true');
    sparkle.textContent=marks[i%marks.length];
    sparkle.style.left=(8+(i*19)%86)+'%';
    sparkle.style.top=(14+(i*23)%68)+'%';
    sparkle.style.animationDelay=(i*.37)+'s';
    document.body.appendChild(sparkle);
  }
})();
