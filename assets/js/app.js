(() => {
 const body=document.body, menu=document.getElementById('menuOverlay');
 const toggle=document.getElementById('menuToggle'), close=document.getElementById('menuClose');
 const open=()=>{menu?.classList.add('open');body.classList.add('menu-open')};
 const shut=()=>{menu?.classList.remove('open');body.classList.remove('menu-open')};
 toggle?.addEventListener('click',open);close?.addEventListener('click',shut);menu?.addEventListener('click',e=>{if(e.target===menu)shut()});
 menu?.querySelectorAll('a').forEach(a=>a.addEventListener('click',shut));
 const setLang=(lang)=>{localStorage.setItem('vz-lang',lang);document.documentElement.lang=lang;document.documentElement.dir=lang==='fa'?'rtl':'ltr';body.classList.toggle('rtl',lang==='fa');body.classList.toggle('ltr',lang==='en');document.querySelectorAll('[data-fa][data-en]').forEach(el=>{el.innerHTML=el.dataset[lang]});const b=document.getElementById('langToggle');if(b)b.textContent=lang==='fa'?'EN':'FA'};
 const lang=localStorage.getItem('vz-lang')||'fa';setLang(lang);document.getElementById('langToggle')?.addEventListener('click',()=>setLang((localStorage.getItem('vz-lang')||'fa')==='fa'?'en':'fa'));
 const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target)}}),{threshold:.12});document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));
 const layer=document.querySelector('.petal-layer');if(layer){for(let i=0;i<13;i++){const leaf=document.createElement('span');leaf.className='falling-leaf';leaf.textContent=['✦','❧','✿'][i%3];leaf.style.left=(Math.random()*100)+'%';leaf.style.animationDelay=(Math.random()*5)+'s';leaf.style.animationDuration=(9+Math.random()*8)+'s';leaf.style.fontSize=(12+Math.random()*15)+'px';layer.appendChild(leaf)}}
 document.querySelectorAll('a[href]').forEach(a=>{const href=a.getAttribute('href');if(href&& !href.startsWith('#')&&!href.startsWith('mailto:')&&!a.target){a.addEventListener('click',e=>{const url=new URL(a.href,location.href);if(url.origin===location.origin && url.pathname!==location.pathname){e.preventDefault();body.classList.add('page-leaving');setTimeout(()=>location.href=a.href,220)}})}});
})();
