<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Guru - Konsentrasi Keahlian PPLG</title>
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
    
    .action-bar { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 24px; flex-wrap: wrap; }
    .query-badge { display: inline-block; background-color: #eef2ff; border: 1px solid #c7d2fe; color: #4f46e5; font-family: 'Courier New', Courier, monospace; font-size: 11px; font-weight: 700; padding: 4px 12px; border-radius: 20px; margin-bottom: 6px; }
    .action-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .action-controls { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    
    .search-input { background-color: #eff6ff; border: 1px solid #dbeafe; color: #2563eb; font-size: 12.5px; font-weight: 600; padding: 10px 16px; border-radius: 10px; outline: none; width: 160px; transition: all 0.2s; }
    .search-input::placeholder { color: #2563eb; opacity: 0.8; }
    .search-input:focus { width: 200px; border-color: #2563eb; background-color: #ffffff; }

    .select-dropdown { background-color: #eff6ff; border: 1px solid #dbeafe; color: #2563eb; font-size: 12.5px; font-weight: 600; padding: 10px 16px; border-radius: 10px; outline: none; cursor: pointer; }
    
    .btn-add { background-color: #2563eb; color: #ffffff; border: none; font-size: 12.5px; font-weight: 600; padding: 10px 20px; border-radius: 10px; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: background-color 0.2s; }
    .btn-add:hover { background-color: #1d4ed8; }

    .teacher-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px; }
    .teacher-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 20px; display: flex; flex-direction: column; gap: 16px; transition: transform 0.2s, box-shadow 0.2s; }
    .teacher-card:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04); }
    .teacher-header { display: flex; align-items: center; gap: 14px; }
    .avatar { width: 48px; height: 48px; border-radius: 12px; color: #ffffff; font-size: 16px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .av-blue { background-color: #2563eb; } .av-indigo { background-color: #4f46e5; } .av-purple { background-color: #7c3aed; } .av-pink { background-color: #db2777; } .av-green { background-color: #10b981; } .av-sky { background-color: #0284c7; } .av-orange { background-color: #d97706; }
    .teacher-meta { display: flex; flex-direction: column; }
    .teacher-id { font-size: 11px; color: #94a3b8; font-weight: 600; }
    .teacher-name { font-size: 14px; font-weight: 700; color: #0f172a; line-height: 1.3; }
    .teacher-nip { font-size: 11px; color: #64748b; margin-top: 2px; }
    .mapel-box { background-color: #eff6ff; border: 1px solid #dbeafe; border-radius: 12px; padding: 12px 14px; }
    .mapel-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
    .mapel-label { font-size: 11px; color: #64748b; font-weight: 500; }
    .mapel-fk { font-size: 11px; font-weight: 700; color: #2563eb; }
    .mapel-name { font-size: 13px; font-weight: 700; color: #0f172a; }
    .card-footer { display: flex; justify-content: space-between; align-items: center; font-size: 11px; padding-top: 2px; }
    .photo-file { color: #94a3b8; }
    .status-active { color: #10b981; font-weight: 700; }

  
    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
    .modal-box { background: #ffffff; padding: 24px; border-radius: 16px; width: 100%; max-width: 420px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .modal-title { font-size: 16px; font-weight: 700; margin-bottom: 16px; color: #0f172a; }
    .form-group { margin-bottom: 12px; }
    .form-group label { display: block; font-size: 12px; font-weight: 600; margin-bottom: 4px; color: #475569; }
    .form-group input { width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; outline: none; }
    .modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 20px; }
    .btn-cancel { background: #e2e8f0; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; color: #475569; }
    .btn-save { background: #2563eb; border: none; padding: 8px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; color: #ffffff; }

    .footer { background-color: #ffffff; border-top: 1px solid #e2e8f0; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; }
    .footer-left { font-weight: 700; color: #1e293b; }
    .footer-right { color: #64748b; }

    @media (max-width: 1024px) { .teacher-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) {
      .navbar, .sub-header, .container, .footer { padding-left: 20px; padding-right: 20px; }
      .navbar { flex-direction: column; align-items: flex-start; gap: 16px; }
      .teacher-grid { grid-template-columns: 1fr; }
      .action-bar { flex-direction: column; align-items: flex-start; }
      .action-controls { width: 100%; }
      .search-input, .select-dropdown, .btn-add { flex: 1; }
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
      <a href="dataguru.html" class="nav-tab active">Data Guru</a>
      <a href="profil.html" class="nav-tab">About / Pembuat</a>
    </nav>
  </header>

  <div class="sub-header">
    <div class="page-title">Data Guru &amp; Mata Pelajaran Produktif (Relasi DB)</div>
    <div class="breadcrumb">Portal PPLG &gt; Data Guru</div>
  </div>

  <main class="container">
    <section class="action-bar">
      <div>
        <span class="query-badge">INNER JOIN tbl_mapel ON tbl_guru.id_mapel = tbl_mapel.id_mapel</span>
        <h1 class="action-title">Daftar Pengajar &amp; Mata Pelajaran Produktif PPLG</h1>
      </div>
      
      
      <div class="action-controls">
        <!-- Input Pencarian -->
        <input type="text" id="searchGuru" class="search-input" placeholder="🔍 Cari guru..." onkeyup="filterGuru()">
        
     
        <select id="filterMapel" class="select-dropdown" onchange="filterGuru()">
          <option value="">Semua Mapel</option>
          <option value="Basis Data">Basis Data</option>
          <option value="Pemrograman Web">Pemrograman Web</option>
          <option value="Gim">Gim & Animasi</option>
          <option value="Kewirausahaan">Kewirausahaan</option>
          <option value="Pemodelan">Pemodelan</option>
          <option value="Berorientasi Objek">PBO</option>
          <option value="Dasar-Dasar">Dasar-Dasar PPLG</option>
        </select>

      
        <button type="button" class="btn-add" onclick="openModal()">+ Tambah Data Guru</button>
      </div>
    </section>

   
    <section class="teacher-grid" id="teacherGrid">
      <article class="teacher-card" data-name="Lisye Diana Inggriani" data-mapel="Basis Data">
        <div class="teacher-header"><div class="avatar av-blue">LD</div><div class="teacher-meta"><span class="teacher-id">ID: #1</span><h2 class="teacher-name">Lisye Diana Inggriani</h2><span class="teacher-nip">NIP. 198504122010012014</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP002</span></div><div class="mapel-name">Basis Data</div></div>
        <div class="card-footer"><span class="photo-file">foto: lisye_diana.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Andi Moh Permadi" data-mapel="Pemrograman Web">
        <div class="teacher-header"><div class="avatar av-indigo">AM</div><div class="teacher-meta"><span class="teacher-id">ID: #2</span><h2 class="teacher-name">Andi Moh Permadi</h2><span class="teacher-nip">NIP. 198608192011011005</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP001</span></div><div class="mapel-name">Pemrograman Web &amp; Perangkat Bergerak</div></div>
        <div class="card-footer"><span class="photo-file">foto: andi_permadi.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Bintang Anugrahin Widhi" data-mapel="Gim">
        <div class="teacher-header"><div class="avatar av-purple">BA</div><div class="teacher-meta"><span class="teacher-id">ID: #3</span><h2 class="teacher-name">Bintang Anugrahin Widhi</h2><span class="teacher-nip">NIP. 199103242019031008</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP007</span></div><div class="mapel-name">Gim &amp; Animasi</div></div>
        <div class="card-footer"><span class="photo-file">foto: bintang_widhi.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Imas" data-mapel="Kewirausahaan">
        <div class="teacher-header"><div class="avatar av-pink">I</div><div class="teacher-meta"><span class="teacher-id">ID: #4</span><h2 class="teacher-name">Imas</h2><span class="teacher-nip">NIP. 198411072009022006</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP005</span></div><div class="mapel-name">Produk Kreatif &amp; Kewirausahaan</div></div>
        <div class="card-footer"><span class="photo-file">foto: imas.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Suminar" data-mapel="Pemodelan">
        <div class="teacher-header"><div class="avatar av-green">S</div><div class="teacher-meta"><span class="teacher-id">ID: #5</span><h2 class="teacher-name">Suminar</h2><span class="teacher-nip">NIP. 198706152014022003</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP004</span></div><div class="mapel-name">Pemodelan Perangkat Lunak</div></div>
        <div class="card-footer"><span class="photo-file">foto: suminar.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Deni Maulana" data-mapel="Berorientasi Objek">
        <div class="teacher-header"><div class="avatar av-sky">DM</div><div class="teacher-meta"><span class="teacher-id">ID: #6</span><h2 class="teacher-name">Deni Maulana</h2><span class="teacher-nip">NIP. 198909102015031004</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP003</span></div><div class="mapel-name">Pemrograman Berorientasi Objek</div></div>
        <div class="card-footer"><span class="photo-file">foto: deni_maulana.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>

      <article class="teacher-card" data-name="Adi Lasan" data-mapel="Dasar-Dasar">
        <div class="teacher-header"><div class="avatar av-orange">AL</div><div class="teacher-meta"><span class="teacher-id">ID: #7</span><h2 class="teacher-name">Adi Lasan, S.T</h2><span class="teacher-nip">NIP. 198802282014021002</span></div></div>
        <div class="mapel-box"><div class="mapel-top"><span class="mapel-label">Mata Pelajaran Diampu</span><span class="mapel-fk">FK: MP006</span></div><div class="mapel-name">Dasar-Dasar PPLG</div></div>
        <div class="card-footer"><span class="photo-file">foto: adi_lasan.jpg</span><span class="status-active">Aktif Mengajar</span></div>
      </article>
    </section>
  </main>

  
  <div class="modal-overlay" id="guruModal">
    <div class="modal-box">
      <h3 class="modal-title">Tambah Data Guru Baru</h3>
      <div class="form-group">
        <label>Nama Lengkap & Gelar</label>
        <input type="text" id="inputNama" placeholder="Contoh: Budi Santoso, S.Kom">
      </div>
      <div class="form-group">
        <label>NIP Guru</label>
        <input type="text" id="inputNip" placeholder="Contoh: 19900101...">
      </div>
      <div class="form-group">
        <label>Mata Pelajaran Diampu</label>
        <input type="text" id="inputMapel" placeholder="Contoh: Pemrograman Web">
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
        <button type="button" class="btn-save" onclick="alert('Fitur simpan terhubung ke database!')">Simpan</button>
      </div>
    </div>
  </div>

  <footer class="footer">
    <div class="footer-left">Portal Jurusan PPLG • SMKN 4 Tasikmalaya</div>
    <div class="footer-right">Dibuat oleh Naysila Hilman (XI PPLG 2 — NIS: 252610239) • ASAS 2026/2027</div>
  </footer>


  <script>
    function filterGuru() {
      let query = document.getElementById('searchGuru').value.toLowerCase();
      let selectedMapel = document.getElementById('filterMapel').value.toLowerCase();
      let cards = document.querySelectorAll('.teacher-card');

      cards.forEach(card => {
        let name = card.getAttribute('data-name').toLowerCase();
        let mapel = card.getAttribute('data-mapel').toLowerCase();

        let matchSearch = name.includes(query);
        let matchMapel = selectedMapel === "" || mapel.includes(selectedMapel);

        if (matchSearch && matchMapel) {
          card.style.display = "flex";
        } else {
          card.style.display = "none";
        }
      });
    }

    function openModal() {
      document.getElementById('guruModal').style.display = 'flex';
    }

    function closeModal() {
      document.getElementById('guruModal').style.display = 'none';
    }
  </script>

</body>
</html><?php /**PATH C:\laragon\www\laravel_naysila_XIPPLG2_asas_kkrpl\resources\views/dataguru.blade.php ENDPATH**/ ?>