<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Padukuhan Tenggang, Kemadang, Gunungkidul</title>
  <meta name="description" content="Profil Padukuhan Tenggang, Kelurahan Kemadang, Tanjungsari, Gunungkidul: lokasi, wisata, UMKM warga, dan kontak.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <script>if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('js')</script>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div id="tirai" aria-hidden="true">Tenggang</div>

<header class="fixed top-0 inset-x-0 z-50 bg-laut/90 backdrop-blur text-white">
  <nav class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between" aria-label="Navigasi utama">
    <a href="#beranda" class="font-judul text-xl font-bold">Tenggang</a>
    <button id="menuBtn" class="md:hidden p-2" aria-label="Menu">
      <svg width="26" height="26" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h20M3 13h20M3 19h20"/></svg>
    </button>
    <ul id="menu" class="hidden md:flex absolute md:static top-16 inset-x-0 bg-laut md:bg-transparent p-5 md:p-0 flex-col md:flex-row gap-4 md:gap-7 text-sm font-medium">
      @foreach (['tentang' => 'Tentang', 'lokasi' => 'Lokasi', 'potensi' => 'Potensi', 'umkm' => 'UMKM', 'perangkat' => 'Perangkat', 'kontak' => 'Kontak'] as $id => $nama)
        <li><a class="hover:text-tosca transition-colors" href="#{{ $id }}">{{ $nama }}</a></li>
      @endforeach
    </ul>
  </nav>
</header>

<main>
  {{-- HERO --}}
 <section id="beranda" class="relative overflow-hidden text-white min-h-screen flex items-center" style="background:#0b3c5d">
    <div style="position:absolute;inset:0;background-image:url('{{ asset('img/foto pantai baron.jpg') }}');background-size:cover;background-repeat:no-repeat;background-position:center 55%;" aria-hidden="true"></div>
    <div id="gelembung" class="absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div id="gelembung" class="absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="relative max-w-6xl mx-auto px-5 pt-28 pb-40">
      <p class="font-semibold text-pasir">Kelurahan Kemadang, Tanjungsari, Gunungkidul</p>
      <h1 class="font-judul text-6xl md:text-8xl font-bold leading-none mt-3">Halo dari<br>Tenggang.</h1>
      <p class="mt-6 text-lg text-white/90 max-w-lg">Padukuhan di dekat laut selatan. Ayo kenali tempat, usaha, dan orang-orangnya.</p>
      <div class="mt-9 flex flex-wrap gap-3">
        <a href="#lokasi" class="bg-pasir text-laut font-semibold px-7 py-3.5 rounded-full hover:scale-105 active:scale-95 transition">Mulai menjelajah</a>
        <a href="#umkm" class="border border-white/70 px-7 py-3.5 rounded-full hover:bg-white/15 active:scale-95 transition">Lihat usaha warga</a>
      </div>
      <p class="mt-10 text-sm text-white/70">Coba klik di area foto ini.</p>
    </div>
    <svg class="absolute bottom-0 inset-x-0 w-full h-20 md:h-28" viewBox="0 0 1440 120" preserveAspectRatio="none" aria-hidden="true">
      <path fill="#f2fafc" d="M0 70C180 10 360 120 540 70S900 10 1080 70s270 40 360-10V120H0Z"/>
    </svg>
  </section>

  {{-- TENTANG --}}
  <section id="tentang" class="max-w-6xl mx-auto px-5 pt-20 pb-14 grid md:grid-cols-2 gap-12 items-center">
    <div>
      <p class="eyebrow ">01 · Tentang</p>
      <h2 class="font-judul text-4xl md:text-5xl font-bold">Cerita Tenggang</h2>
      <p class="muncul mt-5 leading-relaxed text-laut/85 max-w-prose">Tulis sejarah singkat nama Tenggang dan cerita dari para sesepuh di sini. Padukuhan ini berada di pesisir selatan Gunungkidul, tempat warga hidup dekat dengan ladang, laut, dan wisata.</p>
    </div>
    <div class="grid gap-4">
      <div class="kartu bg-white rounded-[2rem] p-6 border border-tosca/30"><div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-tosca/20 text-samudra grid place-items-center shrink-0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></span><h3 class="font-judul text-xl font-semibold">Visi</h3></div><p class="mt-3 text-laut/85">Tulis visi padukuhan.</p></div>
      <div class="kartu bg-pasir rounded-[2rem] p-6"><div class="flex items-center gap-3"><span class="w-10 h-10 rounded-full bg-tosca/20 text-samudra grid place-items-center shrink-0"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></svg></span><h3 class="font-judul text-xl font-semibold">Misi</h3></div><p class="mt-3 text-laut/85">Tulis misi padukuhan.</p></div>
    </div>
  </section>

  {{-- KEGIATAN --}}
  <section id="kegiatan" class="max-w-6xl mx-auto px-5 pb-20 grid md:grid-cols-2 gap-12 items-center">
    <figure class="kartu rounded-[2rem] overflow-hidden border border-tosca/30 bg-white max-w-md w-full mx-auto md:mx-0">
      <img src="{{ asset('img/kegiatan.jpg') }}" alt="Foto bersama warga dan mahasiswa KKN di Balai Padukuhan Tenggang" width="1200" height="1600" loading="lazy" class="w-full h-auto block">
      <figcaption class="p-4 text-sm text-laut/75">Kegiatan bersama warga di Balai Padukuhan Tenggang.</figcaption>
    </figure>
    <div>
      <p class="eyebrow ">Kegiatan</p>
      <h2 class="font-judul text-4xl md:text-5xl font-bold">Bersama warga</h2>
      <p class="muncul mt-5 leading-relaxed text-laut/85 max-w-prose">Tulis cerita kegiatan ini: apa acaranya, kapan dilaksanakan, siapa saja yang ikut, dan apa manfaatnya buat warga Tenggang.</p>
    </div>
  </section>

  <div class="pembatas " aria-hidden="true"><svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="text-laut"><path fill="currentColor" d="M0 40C180 80 360 0 600 30S1040 80 1240 30 1400 10 1440 30V80H0Z"/></svg></div>
  {{-- ANGKA --}}
  <section class="bg-laut text-white">
    <dl class="max-w-6xl mx-auto px-5 py-14 grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      @foreach ($angka as $label => $nilai)
        <div><dd class="font-judul text-5xl font-bold" data-hitung="{{ $nilai }}">0</dd><dt class="mt-1 text-white/75 text-sm">{{ $label }}</dt></div>
      @endforeach
    </dl>
  </section>

  {{-- LOKASI --}}
  <section id="lokasi" class="max-w-6xl mx-auto px-5 py-20">
    <p class="eyebrow ">02 · Lokasi</p>
    <h2 class="font-judul text-4xl md:text-5xl font-bold">Di mana Tenggang?</h2>
    <div class="mt-8 grid md:grid-cols-3 gap-6">
      <div id="peta" class="muncul md:col-span-2 h-96 md:h-[30rem] rounded-[2rem] overflow-hidden border border-tosca/30 bg-buih">
        <iframe title="Peta lokasi Padukuhan Tenggang" class="w-full h-full border-0" loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q={{ $titik[0] }},{{ $titik[1] }}&z=15&hl=id&output=embed"></iframe>
      </div>
      <div class="kartu bg-pasir rounded-[2rem] p-6 flex flex-col">
        <h3 class="font-judul text-xl font-semibold">Menuju Tenggang</h3>
        <ul class="mt-5 space-y-4 text-sm leading-relaxed">
          <li class="flex gap-3"><span class="w-8 h-8 shrink-0 rounded-full bg-white text-samudra font-bold grid place-items-center">1</span><div><b>Dari Wonosari</b><p class="text-laut/75 mt-0.5">Tulis rute dan perkiraan waktu tempuh.</p></div></li>
          <li class="flex gap-3"><span class="w-8 h-8 shrink-0 rounded-full bg-white text-samudra font-bold grid place-items-center">2</span><div><b>Dari Yogyakarta</b><p class="text-laut/75 mt-0.5">Tulis rute dan perkiraan waktu tempuh.</p></div></li>
          <li class="flex gap-3"><span class="w-8 h-8 shrink-0 rounded-full bg-white text-samudra font-bold grid place-items-center">3</span><div><b>Patokan</b><p class="text-laut/75 mt-0.5">Tulis tanda yang gampang dikenali.</p></div></li>
        </ul>
        <a href="https://www.google.com/maps/search/?api=1&query={{ $titik[0] }},{{ $titik[1] }}" target="_blank" rel="noopener" class="inline-block self-start mt-6 md:mt-auto bg-laut text-white px-5 py-2.5 rounded-full text-sm font-semibold hover:scale-105 active:scale-95 transition">Buka di Google Maps</a>
      </div>
    </div>
  </section>

  <div class="pembatas " aria-hidden="true"><svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="text-white"><path fill="currentColor" d="M0 40C180 80 360 0 600 30S1040 80 1240 30 1400 10 1440 30V80H0Z"/></svg></div>
  {{-- POTENSI --}}
  <section id="potensi" class="bg-white py-24">
    <div class="max-w-6xl mx-auto px-5">
      <p class="eyebrow ">03 · Potensi</p>
      <h2 class="font-judul text-4xl md:text-5xl font-bold">Yang bisa dinikmati</h2>
      <div class="relative inline-flex mt-8 bg-buih border border-tosca/40 rounded-full p-1" role="tablist">
        <span id="pil" class="absolute top-1 bottom-1 left-1 rounded-full bg-samudra transition-all duration-300 ease-out" style="width:0"></span>
        @foreach (array_keys($potensi) as $tab)
          <button data-tab="{{ $tab }}" role="tab" class="relative z-10 px-6 py-2 rounded-full font-semibold transition-colors">{{ $tab }}</button>
        @endforeach
      </div>
      @foreach ($potensi as $tab => $daftar)
        <div data-panel="{{ $tab }}" class="panel mt-8 grid sm:grid-cols-2 gap-6" @if (!$loop->first) hidden @endif>
          @foreach ($daftar as $p)
            <button data-detail="{{ json_encode($p) }}" class="kartu text-left rounded-[2rem] overflow-hidden bg-buih border border-tosca/30">
              {{-- Ganti dengan <img src="{{ asset('img/...') }}"> --}}
              <div class="h-44 bg-gradient-to-br from-samudra to-tosca p-4"><span class="inline-block bg-white/25 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ $tab }}</span></div>
              <div class="p-5"><h3 class="font-judul text-xl font-semibold">{{ $p['nama'] }}</h3><p class="text-sm text-laut/70 mt-1">Ketuk untuk cerita lengkap</p></div>
            </button>
          @endforeach
        </div>
      @endforeach
    </div>
  </section>

  <div class="pembatas bg-white" aria-hidden="true"><svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="text-buih"><path fill="currentColor" d="M0 40C180 80 360 0 600 30S1040 80 1240 30 1400 10 1440 30V80H0Z"/></svg></div>
  {{-- UMKM --}}
  <section id="umkm" class="max-w-6xl mx-auto px-5 py-20">
    <p class="eyebrow ">04 · UMKM</p>
    <h2 class="font-judul text-4xl md:text-5xl font-bold">Usaha warga</h2>
    <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($umkm as $u)
        <button data-detail="{{ json_encode($u) }}" class="kartu text-left bg-white rounded-[2rem] p-6 border border-tosca/30">
          <span class="text-sm font-semibold text-samudra">{{ $u['jenis'] }}</span>
          <h3 class="font-judul text-xl font-semibold mt-1">{{ $u['nama'] }}</h3>
          <p class="mt-2 text-sm text-laut/75">{{ $u['isi'] }}</p>
        </button>
      @endforeach
    </div>
  </section>

  <div class="pembatas " aria-hidden="true"><svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="text-pasir"><path fill="currentColor" d="M0 40C180 80 360 0 600 30S1040 80 1240 30 1400 10 1440 30V80H0Z"/></svg></div>
  {{-- PERANGKAT --}}
  <section id="perangkat" class="bg-pasir py-24">
    <div class="max-w-6xl mx-auto px-5">
      <p class="eyebrow ">05 · Perangkat</p>
      <h2 class="font-judul text-4xl md:text-5xl font-bold">Perangkat padukuhan</h2>
      <div class="mt-10 grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach ($perangkat as $p)
          <div class="masuk text-center group">
            <div class="blob w-32 h-32 mx-auto bg-samudra/30 grid place-items-center text-xs text-laut/60 group-hover:scale-110 transition-transform"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.5-6 8-6s8 2 8 6"/></svg></div>
            <h3 class="font-judul font-semibold mt-4">{{ $p['nama'] }}</h3>
            <p class="text-sm text-laut/75">{{ $p['jabatan'] }}</p>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <div class="pembatas bg-pasir" aria-hidden="true"><svg viewBox="0 0 1440 80" preserveAspectRatio="none" class="text-laut"><path fill="currentColor" d="M0 40C180 80 360 0 600 30S1040 80 1240 30 1400 10 1440 30V80H0Z"/></svg></div>
  {{-- KONTAK --}}
  <section id="kontak" class="bg-laut text-white py-24">
    <div class="max-w-6xl mx-auto px-5 grid md:grid-cols-2 gap-12">
      <div>
        <p class="eyebrow terang">06 · Kontak</p>
        <h2 class="font-judul text-4xl md:text-5xl font-bold">Mampir atau tanya</h2>
        <p class="muncul mt-4 text-white/80 max-w-prose">Hubungi Dukuh lewat WhatsApp atau kirim pesan.</p>
        <p class="muncul mt-6 text-white/90">Padukuhan Tenggang, Kemadang, Tanjungsari, Gunungkidul, DIY</p>
        <a href="https://wa.me/628000000000" target="_blank" rel="noopener" class="inline-block mt-6 bg-tosca text-laut font-semibold px-7 py-3.5 rounded-full hover:scale-105 active:scale-95 transition">Chat WhatsApp</a>
      </div>
      {{-- Nanti: action ke route + @csrf --}}
      <form class="space-y-4 muncul" onsubmit="event.preventDefault(); this.querySelector('button').textContent='Terkirim (contoh)';">
        <div><label for="nama" class="block text-sm mb-1">Nama</label><input id="nama" required class="w-full rounded-2xl px-4 py-3 bg-white text-laut placeholder:text-laut/40 focus:outline-tosca"></div>
        <div><label for="pesan" class="block text-sm mb-1">Pesan</label><textarea id="pesan" rows="4" required class="w-full rounded-2xl px-4 py-3 bg-white text-laut placeholder:text-laut/40 focus:outline-tosca"></textarea></div>
        <button class="bg-pasir text-laut font-semibold px-7 py-3.5 rounded-full hover:scale-105 active:scale-95 transition">Kirim pesan</button>
      </form>
    </div>
  </section>
</main>

<footer class="bg-[#082b44] text-white/75 text-sm">
  <div class="max-w-6xl mx-auto px-5 py-12 grid md:grid-cols-3 gap-10">
    <div><p class="font-judul text-2xl font-bold text-white">Tenggang</p><p class="mt-3 max-w-xs leading-relaxed">Padukuhan di pesisir selatan Gunungkidul. Kenali tempat, usaha, dan orang-orangnya.</p></div>
    <nav aria-label="Menu footer"><p class="font-semibold text-white mb-3">Jelajahi</p><ul class="grid grid-cols-2 gap-2 max-w-[14rem]"><li><a href="#tentang" class="hover:text-tosca transition">Tentang</a></li><li><a href="#lokasi" class="hover:text-tosca transition">Lokasi</a></li><li><a href="#potensi" class="hover:text-tosca transition">Potensi</a></li><li><a href="#umkm" class="hover:text-tosca transition">UMKM</a></li><li><a href="#perangkat" class="hover:text-tosca transition">Perangkat</a></li><li><a href="#kontak" class="hover:text-tosca transition">Kontak</a></li></ul></nav>
    <div><p class="font-semibold text-white mb-3">Hubungi</p><p class="leading-relaxed">Kelurahan Kemadang, Tanjungsari, Gunungkidul, DIY</p><a href="https://wa.me/628000000000" target="_blank" rel="noopener" class="inline-block mt-3 text-tosca font-semibold hover:underline">Chat WhatsApp</a></div>
  </div>
  <p class="border-t border-white/10 text-center py-5 text-white/60">© {{ date('Y') }} Padukuhan Tenggang, Kelurahan Kemadang, Tanjungsari, Gunungkidul</p>
</footer>

{{-- Jendela detail --}}
<div id="modal" role="dialog" aria-modal="true" aria-labelledby="mJudul">
  <div id="mKotak" class="bg-white rounded-[2rem] p-8 max-w-md w-full relative">
    <button id="mTutup" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-buih hover:bg-pasir transition" aria-label="Tutup">✕</button>
    <p id="mJenis" class="text-sm font-semibold text-samudra"></p>
    <h3 id="mJudul" class="font-judul text-3xl font-bold mt-1"></h3>
    <p id="mIsi" class="mt-3 text-laut/85 leading-relaxed"></p>
    <a id="mWa" target="_blank" rel="noopener" class="inline-block mt-6 bg-samudra text-white px-6 py-2.5 rounded-full font-semibold hover:scale-105 transition" hidden>Hubungi via WhatsApp</a>
  </div>
</div>
</body>
</html>
