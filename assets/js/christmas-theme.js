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
    cap.textContent = '🎅';
    wrap.appendChild(cap);
  }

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
