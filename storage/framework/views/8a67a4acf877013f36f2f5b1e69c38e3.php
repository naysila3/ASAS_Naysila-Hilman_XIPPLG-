<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Konsentrasi Keahlian PPLG</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif; }
    body { background-color: #f4f6f9; color: #1e293b; line-height: 1.5; min-height: 100vh; display: flex; flex-direction: column; }
    .navbar { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 16px 40px; display: flex; justify-content: space-between; align-items: center; }
    .brand { display: flex; align-items: center; gap: 14px; text-decoration: none; }
    .brand-logo { width: 46px; height: 46px; background-color: #173b8f; color: #ffffff; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 16px; letter-spacing: -0.5px; }
    .brand-info { display: flex; flex-direction: column; }
    .school-badge { background-color: #eff6ff; color: #2563eb; font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 6px; width: fit-content; margin-bottom: 4px; letter-spacing: 0.4px; }
    .brand-title { font-size: 16px; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .brand-subtitle { font-size: 12px; color: #64748b; }
    .nav-tabs { background-color: #f1f5f9; padding: 5px; border-radius: 12px; display: flex; gap: 4px; }
    .nav-tab { text-decoration: none; color: #475569; font-size: 13px; font-weight: 600; padding: 8px 18px; border-radius: 8px; transition: all 0.2s ease; }
    .nav-tab:hover { color: #0f172a; }
    .nav-tab.active { background-color: #ffffff; color: #2563eb; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06); }
    .sub-header { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; padding: 12px 40px; display: flex; justify-content: space-between; align-items: center; }
    .page-title { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 700; color: #0f172a; }
    .page-title::before { content: ''; display: inline-block; width: 4px; height: 18px; background-color: #2563eb; border-radius: 4px; }
    .breadcrumb { font-size: 12px; font-weight: 600; color: #2563eb; }
    .container { max-width: 1240px; width: 100%; margin: 28px auto; padding: 0 40px; flex: 1; }
    .hero-card { background-color: #0f172a; border-radius: 20px; padding: 36px 40px; display: flex; justify-content: space-between; align-items: center; gap: 32px; color: #ffffff; margin-bottom: 24px; }
    .hero-left { max-width: 580px; }
    .hero-pill { display: inline-block; background-color: rgba(37, 99, 235, 0.25); border: 1px solid rgba(59, 130, 246, 0.35); color: #93c5fd; font-size: 11px; font-weight: 600; padding: 6px 14px; border-radius: 20px; margin-bottom: 16px; }
    .hero-title { font-size: 26px; font-weight: 800; line-height: 1.3; margin-bottom: 12px; letter-spacing: -0.3px; }
    .hero-desc { font-size: 13.5px; color: #cbd5e1; line-height: 1.6; margin-bottom: 24px; }
    .btn-primary { display: inline-block; background-color: #2563eb; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600; padding: 12px 22px; border-radius: 10px; transition: background-color 0.2s; }
    .btn-primary:hover { background-color: #1d4ed8; }
    .hero-stats-wrapper { background-color: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 16px; padding: 16px; display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; min-width: 340px; }
    .stat-box { background-color: #131c31; border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 12px; padding: 16px 20px; }
    .stat-value { font-size: 22px; font-weight: 800; margin-bottom: 4px; }
    .stat-blue { color: #3b82f6; } .stat-green { color: #10b981; } .stat-purple { color: #8b5cf6; } .stat-yellow { color: #f59e0b; }
    .stat-label { font-size: 11px; color: #94a3b8; font-weight: 500; }
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px; }
    .card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px 28px; }
    .card-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }
    .vision-quote { background-color: #eff6ff; border: 1px solid #dbeafe; border-radius: 12px; padding: 14px 18px; font-size: 12.5px; font-style: italic; color: #1e3a8a; line-height: 1.6; margin-bottom: 18px; }
    .mission-list { list-style: none; display: flex; flex-direction: column; gap: 10px; }
    .mission-list li { font-size: 13px; color: #475569; display: flex; align-items: center; gap: 10px; }
    .mission-list li::before { content: '✓'; color: #64748b; font-weight: 700; font-size: 12px; }
    .competency-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .comp-item { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 16px; }
    .comp-title { font-size: 13px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
    .comp-desc { font-size: 11.5px; color: #64748b; }
    .section-heading { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 16px; }
    .lab-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px; }
    .lab-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column; }
    .lab-header { padding: 42px 20px 18px; color: #ffffff; font-size: 14px; font-weight: 700; border-bottom-left-radius: 14px; border-bottom-right-radius: 14px; }
    .bg-blue { background-color: #1d63dc; } .bg-purple { background-color: #4f46e5; } .bg-pink { background-color: #db1a66; } .bg-dark { background-color: #1e293b; }
    .lab-body { padding: 18px 20px 20px; display: flex; flex-direction: column; justify-content: space-between; flex: 1; gap: 24px; }
    .lab-specs { font-size: 12.5px; color: #475569; }
    .lab-status { display: flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 700; color: #10b981; }
    .status-dot { width: 7px; height: 7px; background-color: #10b981; border-radius: 50%; }
    .footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; }
    .footer-left { font-weight: 700; color: #1e293b; }
    .footer-right { color: #64748b; }
    @media (max-width: 1024px) {
      .hero-card { flex-direction: column; align-items: flex-start; }
      .hero-stats-wrapper { width: 100%; min-width: unset; }
      .info-grid { grid-template-columns: 1fr; }
      .lab-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
      .navbar, .sub-header, .container, .footer { padding-left: 20px; padding-right: 20px; }
      .navbar { flex-direction: column; align-items: flex-start; gap: 16px; }
      .lab-grid, .competency-grid { grid-template-columns: 1fr; }
      .footer { flex-direction: column; gap: 8px; text-align: center; }
    }
  </style>
</head>
<body>

  <header class="navbar">
    <a href="dashboard.html" class="brand">
      <div class="brand-logo">&lt;/&gt;</div>
      <div class="brand-info">
        <span class="school-badge">SMKN 4 TASIKMALAYA</span>
        <div class="brand-title">Konsentrasi Keahlian PPLG</div>
        <div class="brand-subtitle">Pengembangan Perangkat Lunak dan Gim</div>
      </div>
    </a>
    <nav class="nav-tabs">
      <a href="dashboard.html" class="nav-tab active">Dashboard</a>
      <a href="dataguru.html" class="nav-tab">Data Guru</a>
      <a href="profil.html" class="nav-tab">About / Pembuat</a>
    </nav>
  </header>

  <div class="sub-header">
    <div class="page-title">Dashboard &amp; Profil Jurusan PPLG</div>
    <div class="breadcrumb">Portal PPLG &gt; Dashboard</div>
  </div>

  <main class="container">
    <section class="hero-card">
      <div class="hero-left">
        <span class="hero-pill">Pusat Keunggulan Teknologi Informasi — SMKN 4</span>
        <h1 class="hero-title">Mencetak Talenta Digital &amp; Software Engineer Siap Kerja</h1>
        <p class="hero-desc">
          Konsentrasi Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) membekali siswa dengan kompetensi Pemrograman Web, Mobile, Basis Data Relasional, Gim, dan UI/UX Design.
        </p>
        <a href="dataguru.html" class="btn-primary">Lihat Daftar Guru &amp; Mapel</a>
      </div>

      <div class="hero-stats-wrapper">
        <div class="stat-box"><div class="stat-value stat-blue">7</div><div class="stat-label">Guru Produktif</div></div>
        <div class="stat-box"><div class="stat-value stat-green">7</div><div class="stat-label">Mata Pelajaran</div></div>
        <div class="stat-box"><div class="stat-value stat-purple">4</div><div class="stat-label">Lab Praktik</div></div>
        <div class="stat-box"><div class="stat-value stat-yellow">A</div><div class="stat-label">Akreditasi Unggul</div></div>
      </div>
    </section>

    <section class="info-grid">
      <div class="card">
        <h2 class="card-title">Visi &amp; Misi Jurusan PPLG</h2>
        <div class="vision-quote">"Menjadi pusat pendidikan kejuruan unggulan di bidang Rekayasa Perangkat Lunak dan Gim yang menghasilkan lulusan berkarakter, kompeten, dan berdaya saing global."</div>
        <ul class="mission-list">
          <li>Pembelajaran berbasis proyek nyata (Teaching Factory &amp; PJBL)</li>
          <li>Kemitraan strategis dengan industri IT dan studio gim nasional</li>
          <li>Sertifikasi kompetensi keahlian berstandar BNSP dan industri</li>
        </ul>
      </div>

      <div class="card">
        <h2 class="card-title">Fokus Kompetensi Keahlian</h2>
        <div class="competency-grid">
          <div class="comp-item"><div class="comp-title">Web &amp; Mobile Dev</div><div class="comp-desc">HTML5, CSS3, JS, PHP, Laravel, React</div></div>
          <div class="comp-item"><div class="comp-title">Basis Data (DBMS)</div><div class="comp-desc">ERD, MySQL/MariaDB, Relasi PK-FK</div></div>
          <div class="comp-item"><div class="comp-title">Gim &amp; Animasi</div><div class="comp-desc">Unity Engine, Godot, Logika Gim 2D/3D</div></div>
          <div class="comp-item"><div class="comp-title">UI/UX Design</div><div class="comp-desc">Wireframing &amp; Prototyping di Figma</div></div>
        </div>
      </div>
    </section>

    <section>
      <h2 class="section-heading">Laboratorium &amp; Fasilitas Praktik PPLG</h2>
      <div class="lab-grid">
        <div class="lab-card">
          <div class="lab-header bg-blue">Lab RPL 1 (Web &amp; DB)</div>
          <div class="lab-body"><div class="lab-specs">36 PC Core i7, Laragon, MySQL</div><div class="lab-status"><span class="status-dot"></span> Fasilitas Aktif &amp; Tersedia</div></div>
        </div>
        <div class="lab-card">
          <div class="lab-header bg-purple">Lab RPL 2 (Mobile &amp; PBO)</div>
          <div class="lab-body"><div class="lab-specs">Android Studio, Flutter SDK</div><div class="lab-status"><span class="status-dot"></span> Fasilitas Aktif &amp; Tersedia</div></div>
        </div>
        <div class="lab-card">
          <div class="lab-header bg-pink">Studio Gim &amp; UI/UX</div>
          <div class="lab-body"><div class="lab-specs">GPU RTX, Unity, Pen Tablet, Figma</div><div class="lab-status"><span class="status-dot"></span> Fasilitas Aktif &amp; Tersedia</div></div>
        </div>
        <div class="lab-card">
          <div class="lab-header bg-dark">Ruang Server &amp; Cloud</div>
          <div class="lab-body"><div class="lab-specs">Local Server, Linux Deployment</div><div class="lab-status"><span class="status-dot"></span> Fasilitas Aktif &amp; Tersedia</div></div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="footer-left">Portal Jurusan PPLG • SMKN 4 Tasikmalaya</div>
    <div class="footer-right">Dibuat oleh Naysila Hilman (XI PPLG 2 — NIS: 252610239) • ASAS 2026/2027</div>
  </footer>

</body>
</html><?php /**PATH C:\laragon\www\laravel_naysila_XIPPLG2_asas_kkrpl\resources\views/dashboard.blade.php ENDPATH**/ ?>