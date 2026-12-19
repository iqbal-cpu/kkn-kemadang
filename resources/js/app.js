import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import * as THREE from 'three';
import WAVES from 'vanta/dist/vanta.waves.min';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate, hover, inView } from 'motion';

const $ = (s, r = document) => r.querySelector(s);
const $$ = (s, r = document) => [...r.querySelectorAll(s)];
const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;

/* 0. Smooth scroll Lenis, disambungkan ke GSAP ScrollTrigger */
gsap.registerPlugin(ScrollTrigger);
let lenis = null;
if (!tenang) {
  lenis = new Lenis({ lerp: 0.1 });
  lenis.on('scroll', ScrollTrigger.update);
  gsap.ticker.add((t) => lenis.raf(t * 1000));
  gsap.ticker.lagSmoothing(0);
}

/* 1. Riak air di setiap klik */
addEventListener('pointerdown', (e) => {
  if (tenang) return;
  const r = document.createElement('span');
  r.className = 'riak';
  r.style.left = e.clientX + 'px';
  r.style.top = e.clientY + 'px';
  document.body.append(r);
  r.addEventListener('animationend', () => r.remove());
});

/* 2. Pindah section dengan tirai ombak */
const tirai = $('#tirai');
let sibuk = false;
function pindah(target) {
  if (tenang || sibuk) return target.scrollIntoView();
  sibuk = true;
  tirai.classList.add('naik');
  setTimeout(() => {
    lenis ? lenis.scrollTo(target, { immediate: true, force: true }) : target.scrollIntoView({ behavior: 'instant' });
    tirai.classList.replace('naik', 'turun');
    setTimeout(() => { tirai.classList.remove('turun'); sibuk = false; }, 650);
  }, 600);
}
$$('a[href^="#"]').forEach((a) => a.addEventListener('click', (e) => {
  const t = $(a.getAttribute('href'));
  if (!t) return;
  e.preventDefault();
  $('#menu')?.classList.add('hidden');
  pindah(t);
}));

/* 3. Menu HP */
$('#menuBtn')?.addEventListener('click', () => $('#menu').classList.toggle('hidden'));

/* 4. Gelembung hero + letusan saat hero diklik */
const hero = $('#beranda');
for (let i = 0; i < 16; i++) {
  const g = document.createElement('span');
  g.className = 'gelembung';
  g.style.cssText = `--x:${Math.random() * 100}%;--s:${8 + Math.random() * 26}px;--d:${9 + Math.random() * 9}s;--w:-${Math.random() * 12}s;--g:${(Math.random() - .5) * 80}px`;
  $('#gelembung').append(g);
}
hero.addEventListener('click', (e) => {
  if (tenang || e.target.closest('a,button')) return;
  const b = hero.getBoundingClientRect();
  for (let i = 0; i < 10; i++) {
    const s = document.createElement('span');
    const u = 10 + Math.random() * 16;
    s.className = 'letus';
    s.style.cssText = `left:${e.clientX - b.left}px;top:${e.clientY - b.top}px;width:${u}px;height:${u}px;--tx:${(Math.random() - .5) * 220}px;--ty:${-40 - Math.random() * 180}px`;
    hero.append(s);
    s.addEventListener('animationend', () => s.remove());
  }
});

/* 5. Blob hero bergeser mengikuti kursor */
hero.addEventListener('pointermove', (e) => {
  if (tenang) return;
  const x = (e.clientX / innerWidth - .5), y = (e.clientY / innerHeight - .5);
  $$('[data-gerak]', hero).forEach((el) => {
    const k = +el.dataset.gerak;
    el.style.transform = `translate(${x * k}px, ${y * k}px)`;
  });
});

/* 6. Tab potensi dengan pil yang meluncur */
const pil = $('#pil');
function pilih(tab) {
  $$('[data-tab]').forEach((t) => t.classList.toggle('tab-aktif', t === tab));
  pil.style.width = tab.offsetWidth + 'px';
  pil.style.transform = `translateX(${tab.offsetLeft}px)`;
  $$('[data-panel]').forEach((p) => {
    const cocok = p.dataset.panel === tab.dataset.tab;
    p.hidden = !cocok;
  });
}
$$('[data-tab]').forEach((t) => t.addEventListener('click', () => pilih(t)));
pilih($('[data-tab]'));
addEventListener('resize', () => pilih($('.tab-aktif')));

/* 7. Jendela detail yang tumbuh dari kartu (kartu dianimasikan Motion, lihat no. 12) */
const modal = $('#modal'), kotak = $('#mKotak');
function tutup() { modal.classList.remove('buka'); document.body.style.overflow = ''; lenis?.start(); }
document.addEventListener('click', (e) => {
  const k = e.target.closest('[data-detail]');
  if (!k) return;
  const d = JSON.parse(k.dataset.detail);
  $('#mJudul').textContent = d.nama;
  $('#mIsi').textContent = d.isi;
  $('#mJenis').textContent = d.jenis ?? '';
  const wa = $('#mWa');
  wa.hidden = !d.wa;
  if (d.wa) wa.href = 'https://wa.me/' + d.wa;
  const b = k.getBoundingClientRect();
  kotak.style.setProperty('--dx', b.left + b.width / 2 - innerWidth / 2 + 'px');
  kotak.style.setProperty('--dy', b.top + b.height / 2 - innerHeight / 2 + 'px');
  modal.classList.add('buka');
  document.body.style.overflow = 'hidden';
  lenis?.stop();
  $('#mTutup').focus();
});
modal.addEventListener('click', (e) => { if (e.target === modal) tutup(); });
$('#mTutup').addEventListener('click', tutup);
addEventListener('keydown', (e) => e.key === 'Escape' && tutup());

/* 8. Muncul saat di-scroll + hitung angka + menu aktif */
const io = new IntersectionObserver((es) => es.forEach((e) => {
  if (!e.isIntersecting) return;
  e.target.classList.add('tampil');
  if (e.target.dataset.hitung !== undefined) {
    const t = +e.target.dataset.hitung, s = performance.now();
    const f = (n) => { const p = Math.min((n - s) / 1200, 1); e.target.textContent = Math.round(t * p).toLocaleString('id-ID'); p < 1 && requestAnimationFrame(f); };
    requestAnimationFrame(f);
  }
  io.unobserve(e.target);
}), { threshold: .25 });
$$('.muncul, [data-hitung]').forEach((el) => io.observe(el));

const spy = new IntersectionObserver((es) => es.forEach((e) => {
  if (e.isIntersecting) $$('#menu a').forEach((a) => a.classList.toggle('text-tosca', a.getAttribute('href') === '#' + e.target.id));
}), { rootMargin: '-45% 0px -50% 0px' });
$$('main section[id]').forEach((s) => spy.observe(s));

/* 9. Peta */
const el = $('#peta');
if (el) {
  const titik = JSON.parse(el.dataset.titik);
  const peta = L.map(el, { scrollWheelZoom: false }).setView(titik, 14);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(peta);
  L.circleMarker(titik, { radius: 12, color: '#0b3c5d', fillColor: '#3fb6c9', fillOpacity: .9 }).addTo(peta).bindPopup('Padukuhan Tenggang').openPopup();
}

/* 10. Latar ombak Vanta.js di hero */
const vantaEl = $('#vanta');
if (vantaEl && !tenang) {
  WAVES({
    el: vantaEl,
    THREE,
    mouseControls: true,
    touchControls: true,
    gyroControls: false,
    minHeight: 200,
    minWidth: 200,
    scale: 1,
    scaleMobile: 1,
    color: 0x0b3c5d,   // warna air (laut)
    shininess: 45,
    waveHeight: 18,
    waveSpeed: 0.7,
    zoom: 0.9,
  });
}

/* 11. Judul muncul per kata saat di-scroll (GSAP + ScrollTrigger) */
function pecahKata(el) {
  const teks = el.textContent.replace(/\s+/g, ' ').trim();
  const frag = document.createDocumentFragment();
  el.childNodes.forEach((n) => {
    if (n.nodeType !== 3) return frag.append(n.cloneNode(true)); // <br> dll tetap
    n.textContent.split(/(\s+)/).forEach((bag) => {
      if (!bag) return;
      if (/^\s+$/.test(bag)) return frag.append(' ');
      const w = document.createElement('span'), i = document.createElement('span');
      w.className = 'kata'; w.setAttribute('aria-hidden', 'true');
      i.className = 'kata-isi'; i.textContent = bag;
      w.append(i); frag.append(w);
    });
  });
  el.replaceChildren(frag);
  el.setAttribute('aria-label', teks);
  return $$('.kata-isi', el);
}
if (!tenang) {
  $$('h1, h2').forEach((h) => {
    const kata = pecahKata(h);
    h.classList.add('sudah');
    gsap.from(kata, {
      yPercent: 120, rotate: 6, transformOrigin: '0% 100%',
      duration: 0.9, ease: 'power4.out', stagger: 0.09,
      scrollTrigger: { trigger: h, start: 'top 88%', once: true },
    });
  });
  document.fonts?.ready.then(() => ScrollTrigger.refresh());
}

/* 12. Kartu: animasi masuk + hover pakai Motion */
if (!tenang) {
  const urutan = (el) => Math.min([...el.parentElement.children].indexOf(el), 5) * 0.09;

  $$('.kartu, .masuk').forEach((el) => {
    const stop = inView(el, () => {
      animate(el, { opacity: [0, 1], y: [48, 0], scale: [0.95, 1] },
        { duration: 0.75, delay: urutan(el), ease: [0.22, 1, 0.36, 1] });
      stop();
    }, { amount: 0.2 });
  });

  hover('.kartu', (el) => {
    const miring = (e) => {
      const b = el.getBoundingClientRect();
      animate(el, {
        rotateY: ((e.clientX - b.left) / b.width - 0.5) * 10,
        rotateX: -((e.clientY - b.top) / b.height - 0.5) * 10,
      }, { duration: 0.25, ease: 'easeOut' });
    };
    el.addEventListener('pointermove', miring);
    animate(el, { y: -8, scale: 1.03, transformPerspective: 700 }, { type: 'spring', stiffness: 320, damping: 20 });
    return () => {
      el.removeEventListener('pointermove', miring);
      animate(el, { y: 0, scale: 1, rotateX: 0, rotateY: 0 }, { type: 'spring', stiffness: 260, damping: 22 });
    };
  });
}
