<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portomatis — Buat Portofolio Profesional</title>
  <meta name="description" content="Buat portofolio profesional dalam hitungan detik dengan Portomatis." />
  <script>
    document.documentElement.classList.add('intro-loading');
    document.documentElement.dataset.introStartedAt = String(performance.now());
  </script>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/account.css') }}">
</head>

<body>
  <a class="skip-link" href="#main-content">Langsung ke konten</a>
  <div class="intro-loader" data-intro-loader role="status" aria-live="polite">
    <div class="intro-loader__content">
      <img class="intro-loader__logo" src="{{ asset('images/portomatis-logo.png') }}" alt="">
      <span class="intro-loader__label">Menyiapkan Portomatis</span>
      <span class="intro-loader__progress" aria-hidden="true"><span></span></span>
    </div>
  </div>

  <header class="nav">
    <div class="nav-inner">

      <a class="brand" href="{{ url('/') }}" aria-label="Portomatis - Beranda">
        <img class="brand-mark" src="{{ asset('images/portomatis-logo.png') }}" alt="">

        <span class="brand-name">Portomatis</span>
      </a>

      @include('partials.account-nav')
      <form method="POST" action="{{ route('builder.new') }}">@csrf
      <button type="submit" class="nav-cta">
        Mulai Membuat
      </button></form>

    </div>
  </header>


  <main id="main-content">

    <section class="hero">
      <div class="hero-decorations" aria-hidden="true">
        <span class="hero-bubble hero-bubble--one"></span>
        <span class="hero-bubble hero-bubble--two"></span>
        <span class="hero-bubble hero-bubble--three"></span>
        <span class="hero-bubble hero-bubble--four"></span>
        <span class="flying-envelope flying-envelope--one">
          <svg viewBox="0 0 64 48" fill="none">
            <rect x="5" y="5" width="54" height="38" rx="8"></rect>
            <path d="m8 10 24 19 24-19M8 39l17-14m31 14L39 25"></path>
          </svg>
        </span>
        <span class="flying-envelope flying-envelope--two">
          <svg viewBox="0 0 64 48" fill="none">
            <rect x="5" y="5" width="54" height="38" rx="8"></rect>
            <path d="m8 10 24 19 24-19M8 39l17-14m31 14L39 25"></path>
          </svg>
        </span>
      </div>
      <div class="hero-layout">
        <div class="hero-content">
          <span class="hero-label">PORTOFOLIO PROFESIONAL, TANPA RIBET</span>
          <h1>Buat Portofolio Profesional dalam <span class="accent">Hitungan Detik</span></h1>
          <p>Tampilkan proyek, pengalaman, dan keahlian Anda dalam portofolio yang siap dibagikan.</p>
          <form method="POST" action="{{ route('builder.new') }}">@csrf
            <button type="submit" class="hero-cta">Buat Portofolio Saya Sekarang</button>
          </form>
          <div class="hero-highlights" aria-label="Keunggulan Portomatis">
            <span><i aria-hidden="true">✓</i> 9 template gratis</span>
            <span><i aria-hidden="true">✓</i> Website dan PDF</span>
          </div>
        </div>
        <div class="hero-showcase" aria-hidden="true">
          <div class="showcase-window">
            <div class="showcase-browser-bar">
              <span class="showcase-browser-dots"><i></i><i></i><i></i></span>
              <span class="showcase-url">portomatis.id/ayuputri</span>
              <span class="showcase-live">LIVE</span>
            </div>
            <div class="showcase-page">
              <div class="showcase-site-nav">
                <strong>AYU PUTRI</strong>
                <span>PROFIL</span>
                <span>KARYA</span>
                <span>KONTAK</span>
              </div>
              <div class="showcase-intro">
                <span class="showcase-avatar">AP</span>
                <span class="showcase-eyebrow">PRODUCT DESIGNER</span>
                <strong>Ayu Putri</strong>
                <p>Mengubah ide menjadi pengalaman digital yang berarti.</p>
                <span class="showcase-tags"><i>UI/UX</i><i>Branding</i></span>
              </div>
              <div class="showcase-work">
                <div class="showcase-work-heading"><strong>Proyek pilihan</strong><span>01 — 03</span></div>
                <div class="showcase-projects">
                  <span class="showcase-project showcase-project--one"><small>01</small><strong>Mobile app</strong></span>
                  <span class="showcase-project showcase-project--two"><small>02</small><strong>Brand identity</strong></span>
                  <span class="showcase-project showcase-project--three"><small>03</small><strong>Digital product</strong></span>
                </div>
              </div>
            </div>
          </div>
          <div class="showcase-float showcase-float--top"><span class="showcase-check">✓</span><span><strong>Siap dibagikan</strong><small>Website + PDF</small></span></div>
          <div class="showcase-float showcase-float--bottom"><strong>9</strong><span>template gratis</span></div>
        </div>
      </div>
    </section>


    <section class="steps" id="cara-kerja">

      <div class="section-head">
        <span class="steps-eyebrow">MUDAH DIMULAI</span>
        <h2>
          Dari halaman kosong menjadi<br>
          portofolio siap online
        </h2>

        <p>
          Tiga langkah sederhana. Tidak perlu keahlian desain, dan gratis.
        </p>
      </div>


      <div class="cards">

        <article class="card">
          <span class="card-number">01</span>

          <div class="icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 18.5V20h1.5L17.8 7.7l-1.5-1.5L4 18.5Z"/>
              <path d="m14.8 7.1 1.5 1.5"/>
              <path d="M15 3.5h4.5V8"/>
            </svg>
          </div>

          <h3>Isi data Anda</h3>

          <p>
            Tambahkan proyek, pengalaman, dan keahlian Anda melalui formulir sederhana. Tidak perlu keahlian desain.
          </p>
        </article>


        <article class="card">
          <span class="card-number">02</span>

          <div class="icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3.5" y="4" width="17" height="16" rx="2"/>
              <path d="M3.5 9h17"/>
              <path d="M7 13h4v4H7zM14 13h3"/>
            </svg>
          </div>

          <h3>Pilih template</h3>

          <p>
            Pilih dari berbagai template profesional yang menarik dan lihat pratinjau konten Anda secara langsung.
          </p>
        </article>


        <article class="card">
          <span class="card-number">03</span>

          <div class="icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
              <path d="M9 12h6"/>
              <path d="M7.5 16.5h-1A3.5 3.5 0 0 1 3 13v-2a3.5 3.5 0 0 1 3.5-3.5h3"/>
              <path d="M16.5 7.5h1A3.5 3.5 0 0 1 21 11v2a3.5 3.5 0 0 1-3.5 3.5h-3"/>
            </svg>
          </div>

          <h3>Unduh portofolio Anda</h3>

          <p>
            Selesaikan portofolio Anda dalam satu klik, lalu unduh dan bagikan karya terbaik Anda.
          </p>
        </article>

      </div>


      <form method="POST" action="{{ route('builder.new') }}">@csrf
      <button type="submit" class="steps-cta">
        Buat Portofolio Saya Sekarang
      </button></form>

    </section>

  </main>


  <footer>

    <div class="footer-brand">
      <img class="brand-mark" src="{{ asset('images/portomatis-logo.png') }}" alt="">
      <span>Portomatis</span>

    </div>

    <span class="footer-note">Buat portofolio. Tunjukkan potensi Anda.</span>
  </footer>

  <script src="{{ asset('js/intro-loader.js') }}?v={{ filemtime(public_path('js/intro-loader.js')) }}" defer></script>
</body>
</html>
