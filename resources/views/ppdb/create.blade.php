<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>PPDB SMKS PGRI Bandung</title>
  <!-- Google Font Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg: #c8c8c8;
      --card: #e0c0c0;
      --accent: #ff6fb5;
      --muted: #6b6b80;
      --input-border: #e6d6e6;
      --radius: 12px;
      font-family: "Poppins", sans-serif;
    }
    *{box-sizing:border-box;margin:0;padding:0}
    body{
      min-height:100vh;
      background:linear-gradient(180deg,#fff6fb 0%,#ffeaf5 100%);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:32px;
      animation: fadeIn 0.8s ease-in;
    }

    .container{
      width:100%;
      max-width:900px;
      background:var(--card);
      border-radius:20px;
      box-shadow:0 12px 28px rgba(255,111,181,0.15);
      overflow:hidden;
      display:grid;
      grid-template-columns:1fr 380px;
      transform:translateY(30px);
      opacity:0;
      animation: slideUp 0.8s ease forwards;
    }

    @keyframes fadeIn{from{opacity:0;}to{opacity:1;}}
    @keyframes slideUp{to{opacity:1;transform:translateY(0);}}

    .form-side{padding:28px 32px;}
    header{text-align:center;margin-bottom:20px;}
    header h1{font-size:24px;font-weight:700;color:#b30053;margin-bottom:6px;}
    header p{color:var(--muted);font-size:14px;font-weight:400}

    form{display:flex;flex-direction:column;gap:14px}

    label{display:block;font-size:13px;font-weight:500;margin-bottom:5px;color:#333}
    input,select{
      width:100%;
      padding:10px 12px;
      border:1px solid var(--input-border);
      border-radius:var(--radius);
      font-size:14px;
      font-family:inherit;
      transition:border 0.2s, box-shadow 0.2s;
    }
    input:focus,select:focus{
      outline:none;
      border-color:var(--accent);
      box-shadow:0 0 0 3px rgba(255,111,181,0.15);
    }

    .row{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    .helper{font-size:12px;color:var(--muted);margin-top:4px}

    button{
      background:var(--accent);
      color:white;
      border:none;
      padding:12px 16px;
      border-radius:var(--radius);
      cursor:pointer;
      font-weight:600;
      font-size:14px;
      font-family:inherit;
      transition:transform 0.15s ease, box-shadow 0.15s ease;
      box-shadow:0 6px 14px rgba(255,111,181,0.25);
    }
    button:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(255,111,181,0.3);}
    button.secondary{
      background:transparent;
      color:var(--muted);
      border:1px solid #f0d6e8;
      box-shadow:none;
    }
    .actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-top:10px}
    .actions .small{margin-left:auto;color:var(--muted);font-size:12px}

    .info-side{
      background:linear-gradient(180deg,rgba(255,245,250,0.7),rgba(255,238,245,0.7));
      padding:28px;
      border-left:1px dashed rgba(255,111,181,0.15);
      display:flex;
      flex-direction:column;
      justify-content:center;
    }
    .preview{
      background:rgba(255,255,255,0.9);
      padding:16px;
      border-radius:16px;
      box-shadow:0 8px 18px rgba(0,0,0,0.03);
      animation: fadeIn 1s ease;
      font-size:13px;
    }
    .preview h3{text-align:center;margin-bottom:8px;color:#b30053;font-weight:600}

    .field-line {
      display: grid;
      grid-template-columns: 140px 10px 1fr; /* label | : | value */
      font-size: 13px;
      margin: 6px 0;
      color: #444;
      align-items: center;
    }
    .field-line span.colon {
      text-align: center;
    }
    .field-line strong {
      margin-left: 6px;
      font-weight:800;
    }

    /* Modal sukses */
    .modal{
      position:fixed;
      inset:0;
      background:rgba(0,0,0,0.4);
      display:none;
      align-items:center;
      justify-content:center;
      z-index:99;
      font-family:inherit;
    }
    .modal-content{
      background:white;
      padding:30px;
      border-radius:20px;
      max-width:300px;
      text-align:center;
      animation:slideUp 0.4s ease;
      box-shadow:0 10px 30px rgba(0,0,0,0.15);
    }
    .modal-content h2{color:#b30053;margin-bottom:10px;font-weight:600}

    @media(max-width:850px){
      .container{grid-template-columns:1fr;}
      .info-side{border-left:none;border-top:1px dashed rgba(255,111,181,0.15)}
      body{padding:16px;}
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="form-side">
      <header>
        <h1>PPDB SMKS PGRI BANDUNG</h1>
        <p>Silakan isi formulir pendaftaran dengan lengkap dan benar.</p>
      </header>

      <form id="ppdbForm" onsubmit="handleSubmit(event)">
        <div>
          <label for="nama">NAMA LENGKAP</label>
          <input id="nama" name="nama" type="text" placeholder="Contoh: Budi Santoso" required>
        </div>
        <div class="row">
          <div>
            <label for="kelas">KELAS PILIHAN</label>
            <select id="kelas" name="kelas" required>
              <option value="" disabled selected>-- Pilih --</option>
              <option>X</option><option>XI</option><option>XII</option>
            </select>
          </div>
          <div>
            <label for="jurusan">JURUSAN</label>
            <select id="jurusan" name="jurusan" required>
              <option value="" disabled selected>-- Pilih --</option>
              <option>DKV - Desain Komunikasi Visual</option>
              <option>MPLB - Manajemen Perkantoran dan Layanan Bisnis</option>
              <option>PM - Pemasaran</option>
              <option>AKL - Akuntansi dan Keuangan Lembaga</option>
            </select>
          </div>
        </div>
        <div class="row">
          <div>
            <label for="nisn">NISN</label>
            <input id="nisn" name="nisn" type="text" pattern="\d{10}" maxlength="10" placeholder="10 digit" required>
          </div>
          <div>
            <label for="nik">NIK</label>
            <input id="nik" name="nik" type="text" pattern="\d{16}" maxlength="16" placeholder="16 digit" required>
          </div>
        </div>
        <div class="row">
          <div>
            <label for="nama_kk">NAMA DI KK</label>
            <input id="nama_kk" name="nama_kk" type="text" required>
          </div>
          <div>
            <label for="ibu">IBU KANDUNG</label>
            <input id="ibu" name="ibu" type="text" required>
          </div>
        </div>
        <div class="row">
          <div>
            <label for="desa">DESA</label>
            <input id="desa" name="desa" type="text" required>
          </div>
          <div>
            <label>TEMPAT TANGGAL LAHIR</label>
            <div style="display:grid;grid-template-columns:1fr 120px;gap:6px">
              <input id="tempat" name="tempat" type="text" placeholder="Tempat" required>
              <input id="tanggal" name="tanggal" type="date" required>
            </div>
          </div>
        </div>

        <div class="actions">
          <button type="submit">Kirim</button>
          <button type="button" class="secondary" onclick="resetForm()">Reset</button>
          <button type="button" class="secondary" onclick="goHome()">Home</button>
          <span class="small">* Wajib diisi</span>
        </div>
      </form>
    </div>

    <div class="info-side">
      <div class="preview">
        <h3>Pratinjau</h3>
        <div class="field-line"><span>Nama</span><span class="colon">:</span><strong id="pv_nama">-</strong></div>
        <div class="field-line"><span>Kelas</span><span class="colon">:</span><strong id="pv_kelas">-</strong></div>
        <div class="field-line"><span>Jurusan</span><span class="colon">:</span><strong id="pv_jurusan">-</strong></div>
        <div class="field-line"><span>NISN</span><span class="colon">:</span><strong id="pv_nisn">-</strong></div>
        <div class="field-line"><span>NIK</span><span class="colon">:</span><strong id="pv_nik">-</strong></div>
        <div class="field-line"><span>Nama KK</span><span class="colon">:</span><strong id="pv_kk">-</strong></div>
        <div class="field-line"><span>Ibu</span><span class="colon">:</span><strong id="pv_ibu">-</strong></div>
        <div class="field-line"><span>Desa</span><span class="colon">:</span><strong id="pv_desa">-</strong></div>
        <div class="field-line"><span>Tempat/Tanggal Lahir</span><span class="colon">:</span><strong id="pv_ttl">-</strong></div>
      </div>
    </div>
  </div>

  <!-- Modal sukses -->
  <div id="successModal" class="modal">
    <div class="modal-content">
      <h2>✅ Berhasil!</h2>
      <p>Formulir pendaftaran Anda sudah terkirim.</p>
      <button onclick="closeModal()">Tutup</button>
    </div>
  </div>

  <script>
    const map = {
      nama:'pv_nama',kelas:'pv_kelas',jurusan:'pv_jurusan',
      nisn:'pv_nisn',nik:'pv_nik',nama_kk:'pv_kk',
      ibu:'pv_ibu',desa:'pv_desa',tempat:'pv_ttl',tanggal:'pv_ttl'
    };
    function updatePreview(){
      Object.keys(map).forEach(id=>{
        const el=document.getElementById(id);
        if(!el)return;
        let previewEl=document.getElementById(map[id]);
        let newValue = (id==='tempat'||id==='tanggal')
          ? (document.getElementById('tempat').value||document.getElementById('tanggal').value
            ? `${document.getElementById('tempat').value}${document.getElementById('tempat').value&&document.getElementById('tanggal').value?' / ':''}${document.getElementById('tanggal').value}`
            : '-')
          : el.value || '-';
        previewEl.textContent=newValue;
      });
    }
    document.querySelectorAll('input,select').forEach(inp=>{
      inp.addEventListener('input',updatePreview);
      inp.addEventListener('change',updatePreview);
    });

    function resetForm(){document.getElementById('ppdbForm').reset();updatePreview();}
    function handleSubmit(e){
      e.preventDefault();
      document.getElementById('successModal').classList.add('show');
    }
    function closeModal(){
      document.getElementById('successModal').classList.remove('show');
      resetForm();
    }
    function goHome(){
      window.location.href = "https://smkpgribandung.sch.id/";
    }
    updatePreview();
  </script>
</body>
</html>
