<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About / Pembuat - Konsentrasi Keahlian PPLG</title>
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
    .container { max-width: 1240px; width: 100%; margin: 36px auto; padding: 0 40px; flex: 1; display: flex; justify-content: center; }
    .profile-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px; overflow: hidden; width: 100%; max-width: 920px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03); margin-bottom: 24px; }
    .profile-banner { background-color: #173b8f; height: 140px; padding: 20px 28px; display: flex; justify-content: flex-end; align-items: flex-start; }
    .exam-badge { background-color: #2563eb; color: #ffffff; font-size: 11.5px; font-weight: 600; padding: 6px 14px; border-radius: 20px; }
    .profile-content { padding: 0 36px 36px; }
    .profile-header { display: flex; align-items: flex-end; gap: 20px; margin-top: -54px; margin-bottom: 28px; }
    .profile-avatar { width: 108px; height: 108px; background-color: #2563eb; border: 4px solid #ffffff; border-radius: 22px; color: #ffffff; font-size: 32px; font-weight: 800; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2); flex-shrink: 0; }
    .profile-identity { padding-bottom: 4px; }
    .profile-name { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.25; }
    .profile-major { font-size: 13px; font-weight: 700; color: #2563eb; margin-top: 2px; }
    .meta-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 28px; }
    .meta-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 14px 18px; }
    .meta-label { font-size: 11px; color: #64748b; margin-bottom: 4px; }
    .meta-value { font-size: 13.5px; font-weight: 700; color: #0f172a; }
    .meta-value.highlight { color: #2563eb; }
    .bio-section { margin-bottom: 24px; }
    .bio-title { font-size: 15px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
    .bio-text { font-size: 13.5px; color: #475569; line-height: 1.65; }
    .info-panel { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px 24px; }
    .info-panel-title { font-size: 13.5px; font-weight: 700; color: #0f172a; margin-bottom: 12px; }
    .info-list { list-style: none; display: flex; flex-direction: column; gap: 8px; }
    .info-list li { font-size: 13px; color: #475569; display: flex; align-items: center; gap: 8px; }
    .info-list li::before { content: '•'; color: #475569; font-weight: 700; }
    .footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; }
    .footer-left { font-weight: 700; color: #1e293b; }
    .footer-right { color: #64748b; }
    @media (max-width: 900px) { .meta-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) {
      .navbar, .sub-header, .container, .footer { padding-left: 20px; padding-right: 20px; }
      .navbar { flex-direction: column; align-items: flex-start; gap: 16px; }
      .profile-content { padding: 0 20px 24px; }
      .profile-header { flex-direction: column; align-items: flex-start; margin-top: -45px; gap: 12px; }
      .profile-avatar { width: 88px; height: 88px; font-size: 26px; }
      .meta-grid { grid-template-columns: 1fr; }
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
      <a href="dashboard.html" class="nav-tab">Dashboard</a>
      <a href="dataguru.html" class="nav-tab">Data Guru</a>
      <a href="profil.html" class="nav-tab active">About / Pembuat</a>
    </nav>
  </header>

  <div class="sub-header">
    <div class="page-title">About / Profil Pembuat Aplikasi Web</div>
    <div class="breadcrumb">Portal PPLG &gt; About / Pembuat</div>
  </div>

  <main class="container">
    <article class="profile-card">
      <div class="profile-banner">
        <span class="exam-badge">Peserta ASAS Ganjil 2026/2027</span>
      </div>

      <div class="profile-content">
        <div class="profile-header">
          <div class="profile-avatar">NH</div>
          <div class="profile-identity">
            <h1 class="profile-name">Naysila Hilman</h1>
            <div class="profile-major">XI PPLG 2 — Konsentrasi Keahlian PPLG, SMKN 4 Tasikmalaya</div>
          </div>
        </div>

        <div class="meta-grid">
          <div class="meta-box"><div class="meta-label">Nama Lengkap</div><div class="meta-value">Naysila Hilman</div></div>
          <div class="meta-box"><div class="meta-label">NIS / No. Peserta</div><div class="meta-value highlight">252610239</div></div>
          <div class="meta-box"><div class="meta-label">Kelas / Jurusan</div><div class="meta-value">XI PPLG 2</div></div>
          <div class="meta-box"><div class="meta-label">Tahun Ajaran</div><div class="meta-value">2026 / 2027</div></div>
        </div>

        <section class="bio-section">
          <h2 class="bio-title">Profil Singkat Pembuat Web</h2>
          <p class="bio-text">
            Siswi kelas XI PPLG 2 SMKN 4 Tasikmalaya. Aplikasi portal informasi jurusan ini dibangun sebagai tugas Asesmen Sumatif Akhir Semester (ASAS) Ganjil Tahun Ajaran 2026/2027 dengan mengintegrasikan database relasional db_jurusan (tbl_mapel &amp; tbl_guru) serta desain Figma.
          </p>
        </section>

        <section class="info-panel">
          <h3 class="info-panel-title">Informasi Kontak &amp; Lingkungan Pengembangan</h3>
          <ul class="info-list">
            <li>Sekolah: SMKN 4 Tasikmalaya — Konsentrasi Keahlian PPLG</li>
            <li>Email: naysila.hilman@pplg.smkn4tsm.sch.id</li>
            <li>Database &amp; Tools: db_jurusan • MySQL / MariaDB (Laragon / phpMyAdmin)</li>
            <li>Desain Antarmuka: Figma UI/UX Prototyping (3 Halaman Utama Konsisten)</li>
          </ul>
        </section>
      </div>
    </article>
  </main>

  <footer class="footer">
    <div class="footer-left">Portal Jurusan PPLG • SMKN 4 Tasikmalaya</div>
    <div class="footer-right">Dibuat oleh Naysila Hilman (XI PPLG 2 — NIS: 252610239) • ASAS 2026/2027</div>
  </footer>

</body>
</html><?php /**PATH C:\laragon\www\laravel_naysila_XIPPLG2_asas_kkrpl\resources\views/profil.blade.php ENDPATH**/ ?>