<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MindTrack — Lacak Suasana Hati, Kenali Dirimu Lebih Baik</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#f7fbfd;
      --ink:#0f172a;          /* very dark navy for text */
      --muted:#4b5563;        /* muted text */
      --brand:#6C7EF2;        /* primary (btn purple-ish) */
      --brand-2:#eef2ff;      /* soft brand background */
      --accent:#9D4EDD;       /* accent */
      --green:#B7E4C7;        /* card green */
      --blue:#A8DADC;         /* hero gradient start */
      --pink:#F4A5C4;         /* feature 1 */
      --soft:#F3F7FA;         /* panels */
      --white:#ffffff;
      --card:#ffffff;
      --shadow:0 10px 30px rgba(15,23,42,.08);
      --radius:22px;
      --radius-lg:28px;
      --radius-xl:36px;
      --container:1160px;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0;font-family:Poppins,system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,"Apple Color Emoji","Segoe UI Emoji";color:var(--ink);background:var(--bg)}
    img,svg{display:block;max-width:100%}
    .container{width:min(var(--container),calc(100vw - 2rem));margin-inline:auto}

    /* ===== Header ===== */
    header{
      position:sticky;top:0;z-index:50;background:linear-gradient(180deg, rgba(255,255,255,.85), rgba(255,255,255,.55));
      -webkit-backdrop-filter:saturate(180%) blur(8px);
      backdrop-filter:saturate(180%) blur(8px);
      border-bottom:1px solid rgba(15,23,42,.06);
    }
    .nav{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:14px 0}
    .logo{display:flex;align-items:center;gap:10px;font-weight:700;font-size:1.25rem}
    .logo svg{width:30px;height:30px}
    .menu{display:flex;gap:22px;align-items:center}
    .menu a{color:#334155;text-decoration:none;font-weight:500}
    .menu a:hover{color:#111827}
    .cta{display:flex;gap:12px;align-items:center}
    .btn{appearance:none;border:0;border-radius:14px;padding:12px 18px;font-weight:600;cursor:pointer}
    .btn-primary{background:var(--brand);color:white;box-shadow:0 8px 18px rgba(108,126,242,.35)}
    .btn-primary:hover{transform:translateY(-1px)}
    .btn-ghost{background:var(--white);color:#111827;border:1px solid #e5e7eb}

    /* ===== Hero ===== */
    .hero{
      background:linear-gradient(180deg, var(--blue) 0%, #dff4ef 65%, var(--bg) 100%);
      padding:64px 0 40px;
    }
    .hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:34px;align-items:center}
    .eyebrow{display:inline-block;background:var(--brand-2);color:#3730a3;font-weight:600;border-radius:999px;padding:6px 12px;margin-bottom:14px;font-size:.875rem}
    h1{font-size:clamp(28px,4.5vw,44px);line-height:1.18;margin:0 0 14px}
    .sub{color:var(--muted);font-size:1rem;line-height:1.65;margin:0 0 24px}
    .hero-ctas{display:flex;gap:14px;flex-wrap:wrap}

    /* Illustration card */
    .illu-wrap{position:relative;background:var(--card);border-radius:var(--radius-xl);padding:24px;box-shadow:var(--shadow)}
    .bubble{position:absolute;border-radius:18px;padding:8px 10px;background:var(--white);box-shadow:var(--shadow);font-weight:600;color:#111827}
    .bubble.smile{left:16px;top:14px}
    .bubble.cloud{right:22px;top:28px}
    .bubble.chart{right:18px;bottom:18px}

    /* ===== Features ===== */
    .features{padding:58px 0}
    .features h2{font-size:28px;margin:0 0 22px}
    .grid-4{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
    .card{background:var(--card);border-radius:22px;padding:22px;box-shadow:var(--shadow)}
    .feat-icon{width:56px;height:56px;border-radius:16px;display:grid;place-items:center;margin-bottom:14px}
    .feat h3{margin:0 0 6px;font-size:1.05rem}
    .feat p{margin:0;color:#64748b}

    /* ===== Preview & Testimonial ===== */
    .showcase{padding:24px 0 70px}
    .show-grid{display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:center}
    .phone{
      width:min(420px,100%);
      margin-inline:auto;
      background:#eaf2f7;border:10px solid #0b1020;border-bottom-width:16px;border-top-width:16px;border-radius:36px;box-shadow:0 16px 40px rgba(2,6,23,.2);
      padding:18px
    }
    .screen{background:var(--white);border-radius:22px;padding:16px;display:grid;gap:14px}
    .tile{background:var(--soft);border-radius:18px;padding:16px}
    .chart{height:120px;border-radius:14px;background:linear-gradient(180deg,#d7f3ed, #c5e8e0)}

    .testimonial{display:grid;gap:14px}
    .t-card{background:var(--card);border-radius:22px;padding:18px 18px;box-shadow:var(--shadow);display:flex;gap:12px}
    .avatar{width:44px;height:44px;border-radius:50%;background:linear-gradient(45deg,#a0c4ff,#bde0fe)}
    .t-text{color:#334155}

    .big-cta{background:linear-gradient(90deg,#ececff,#f4edf9);border-radius:26px;padding:26px 24px;display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:var(--shadow)}
    .big-cta h3{margin:0;font-size:1.4rem}

    /* ===== Footer ===== */
    footer{padding:36px 0 60px;border-top:1px solid rgba(15,23,42,.06);color:#475569}
    .foot{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap}
    .social{display:flex;gap:12px}
    .social a{width:38px;height:38px;border-radius:12px;background:var(--white);display:grid;place-items:center;box-shadow:var(--shadow);text-decoration:none;color:#111827}

    /* ===== Icons background colors ===== */
    .bg-pink{background:#ffd6e7}
    .bg-mint{background:#d7f5e5}
    .bg-blue{background:#d6ecff}
    .bg-lilac{background:#f1dfff}

    /* ===== Utilities ===== */
    .muted{color:var(--muted)}

    /* ===== Responsive ===== */
    @media (max-width: 960px){
      .hero-grid{grid-template-columns:1fr}
      .grid-4{grid-template-columns:repeat(2,1fr)}
      .show-grid{grid-template-columns:1fr}
      .big-cta{flex-direction:column;align-items:flex-start}
    }
    @media (max-width: 480px){
      .menu{display:none}
      .cta .btn{padding:10px 14px;border-radius:12px}
      .grid-4{grid-template-columns:1fr}
    }
    /* Tombol hamburger */
.hamburger {
  display: none;
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
}

/* Menu mobile */
.mobile-menu {
  display: none;
  flex-direction: column;
  gap: 10px;
  padding: 14px;
  background: var(--white);
  border-top: 1px solid rgba(15,23,42,.06);
}

.mobile-menu a {
  text-align: center;
}

/* Responsive rules */
@media (max-width: 768px) {
  .desktop-only { display: none; }
  .hamburger { display: block; }
}

  </style>
</head>
<body>
  <!-- ===== Header ===== -->
  <header>
<div class="container nav">
  <div class="logo" aria-label="MindTrack">
    <img src="{{ asset('images/logomental.jpg') }}" 
         alt="Logo Mental" 
         style="width:40px; height:auto; border-radius:8px;">
    MindTrack
  </div>
  <!-- Tombol hamburger (hanya mobile) -->
    <button class="hamburger" aria-label="Toggle menu">☰</button>

    <div class="cta desktop-only">
      <a href="{{ route('user.login') }}" class="btn btn-ghost">Login</a>
      <a href="{{ route('user.register') }}" class="btn btn-primary">Daftar</a>
    </div>
  </div>

  <!-- Menu mobile (hidden by default) -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="{{ route('user.login') }}" class="btn btn-ghost">Login</a>
    <a href="{{ route('user.register') }}" class="btn btn-primary">Daftar</a>
    </div>
  </header>

  <!-- ===== Hero ===== -->
  <section id="beranda" class="hero">
    <div class="container hero-grid">
      <div>
        <span class="eyebrow">Kesehatan Mental • Mood Tracker</span>
        <h1>Lacak Suasana Hati, Kenali Dirimu Lebih Baik</h1>
        <p class="sub">MindTrack membantu kamu memahami pola emosi harian dan menjaga kesehatan mental dengan mudah.</p>
        <div class="hero-ctas">
              <a href="{{ route('user.register') }}" class="btn btn-primary">Coba Gratis</a>
        </div>
      </div>
      <div class="illu-wrap" aria-hidden="true">
        <!-- Meditasi Illustration (simple, soft) -->
        <svg viewBox="0 0 560 360">
          <defs>
            <linearGradient id="g2" x1="0" y1="0" x2="0" y2="1">
              <stop offset="0" stop-color="#dff7f2"/>
              <stop offset="1" stop-color="#c7efe6"/>
            </linearGradient>
          </defs>
          <ellipse cx="280" cy="290" rx="210" ry="36" fill="#bfe6dc"/>
          <!-- body -->
          <circle cx="300" cy="90" r="40" fill="#f2c6a8"/>
          <rect x="210" y="130" width="180" height="120" rx="60" fill="#7b8cf7"/>
          <rect x="130" y="240" width="140" height="36" rx="18" fill="#86d7c6"/>
          <rect x="290" y="240" width="140" height="36" rx="18" fill="#86d7c6"/>
          <!-- arms -->
          <rect x="198" y="180" width="60" height="18" rx="9" fill="#f2c6a8"/>
          <rect x="302" y="180" width="60" height="18" rx="9" fill="#f2c6a8"/>
          <!-- face -->
          <circle cx="286" cy="88" r="6" fill="#0b1020"/>
          <circle cx="314" cy="88" r="6" fill="#0b1020"/>
          <path d="M288 106c10 10 20 10 30 0" stroke="#0b1020" stroke-width="5" stroke-linecap="round" fill="none"/>
        </svg>
        <div class="bubble smile">😊</div>
        <div class="bubble cloud">💬</div>
        <div class="bubble chart">📈</div>
      </div>
    </div>
  </section>

  <!-- ===== Features ===== -->
  <section id="fitur" class="features container">
    <h2>Fitur Utama</h2>
    <div class="grid-4">
      <article class="card feat">
        <div class="feat-icon bg-pink">
          <!-- smile note icon -->
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="3" width="18" height="18" rx="4" fill="#fce7f3"/>
            <circle cx="12" cy="11" r="3.5" fill="#f472b6"/>
            <path d="M8 17c1.2-1 2.6-1.5 4-1.5S14.8 16 16 17" stroke="#be185d" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </div>
        <h3>Mood Tracking</h3>
        <p>Catat suasana hati harian.</p>
      </article>

      <article class="card feat">
        <div class="feat-icon bg-mint">
          <!-- journal icon -->
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
            <rect x="4" y="3" width="14" height="18" rx="3" fill="#dcfce7"/>
            <rect x="8" y="6" width="6" height="1.8" rx="0.9" fill="#16a34a"/>
            <rect x="8" y="10" width="6" height="1.8" rx="0.9" fill="#16a34a"/>
            <rect x="8" y="14" width="6" height="1.8" rx="0.9" fill="#16a34a"/>
          </svg>
        </div>
        <h3>Jurnal Harian</h3>
        <p>Tulis catatan pribadi.</p>
      </article>

      <article class="card feat">
        <div class="feat-icon bg-blue">
          <!-- analytics icon -->
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="4" width="18" height="14" rx="3" fill="#e0f2fe"/>
            <path d="M7 15l3-4 3 2 4-5" stroke="#2563eb" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h3>Insight Emosi</h3>
        <p>Grafik dan pola mood.</p>
      </article>

      <article class="card feat">
        <div class="feat-icon bg-lilac">
          <!-- AI bubble icon -->
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
            <rect x="3" y="4" width="18" height="14" rx="7" fill="#f5e8ff"/>
            <text x="7" y="14" font-family="Poppins, Arial" font-size="8" font-weight="700" fill="#8b5cf6">AI</text>
          </svg>
        </div>
        <h3>AI Respon Curhat</h3>
        <p>Dapatkan dukungan dari AI.</p>
      </article>
    </div>
  </section>

  <!-- ===== Preview + Testimonial ===== -->
  <section id="testimoni" class="showcase container">
    <div class="show-grid">
      <div class="phone">
        <div class="screen">
          <div class="tile">
            <strong>Mood Today</strong>
            <div style="display:flex;align-items:center;gap:10px;margin-top:8px">
              <div style="width:44px;height:44px;border-radius:12px;background:#ecfeff;display:grid;place-items:center;font-size:24px">🙂</div>
              <div style="color:#475569">12 Mei 2024</div>
            </div>
          </div>
          <div class="tile">
            <strong>Mood</strong>
            <div class="chart"></div>
          </div>
        </div>
      </div>

      <div class="testimonial">
        <h2 style="margin:0">Testimoni Pengguna</h2>
        <div class="t-card">
          <div class="avatar"></div>
          <div class="t-text">“MindTrack bikin aku lebih sadar sama pola emosiku. Jadi lebih bisa mengelola stres.”</div>
        </div>

        <div id="download" class="big-cta">
          <h3>Mulai perjalanan kesehatan mentalmu sekarang</h3>
              <a href="{{ route('user.register') }}" class="btn btn-primary">Coba Sekarang</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Footer ===== -->
  <footer id="kontak">
    <div class="container foot">
      <div class="logo" aria-label="MindTrack">
    <img src="{{ asset('images/logomental.jpg') }}" 
         alt="Logo Mental" 
         style="width:40px; height:auto; border-radius:8px;">
    MindTrack
  </div>
      <div class="social">
        <a href="#" aria-label="Instagram">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="5" stroke="#0f172a"/><circle cx="12" cy="12" r="4" stroke="#0f172a"/><circle cx="17.5" cy="6.5" r="1.2" fill="#0f172a"/></svg>
        </a>
        <a href="#" aria-label="Twitter">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M21 5.5c-.7.3-1.4.5-2.1.6.8-.5 1.3-1.2 1.6-2.1-.8.5-1.6.8-2.6 1-1.6-1.8-4.8-.8-4.8 1.9 0 .3 0 .5.1.8-3.7-.2-6.9-2-9-4.8-.4.8-.3 1.9.2 2.7.5.8 1.2 1.4 2.1 1.8-.6 0-1.3-.2-1.8-.5 0 1.4 1 2.8 2.4 3.2-.5.1-1 .2-1.5.1.4 1.2 1.7 2.2 3.1 2.3-1.2.9-2.6 1.4-4.1 1.4h-.8C4.9 16.7 7 17.4 9.3 17.4c5.6 0 9-4.7 9-8.7v-.4c.8-.6 1.5-1.4 1.9-2.3z" fill="#0f172a"/></svg>
        </a>
        <a href="#" aria-label="LinkedIn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="3" width="18" height="18" rx="3" stroke="#0f172a"/><rect x="6.5" y="10" width="2.8" height="7" fill="#0f172a"/><circle cx="7.9" cy="7.3" r="1.4" fill="#0f172a"/><rect x="11.5" y="10" width="6" height="7" fill="#0f172a"/></svg>
        </a>
      </div>
    </div>
  </footer>
   <script>
  const hamburger = document.querySelector('.hamburger');
  const mobileMenu = document.getElementById('mobileMenu');

  hamburger.addEventListener('click', () => {
    mobileMenu.style.display = 
      mobileMenu.style.display === 'flex' ? 'none' : 'flex';
  });
</script>
</body>
</html>
