<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ofertas de Trabajo</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }

  body {
    font-family: 'Outfit', sans-serif;
    background-color: #e8e8d8;
    min-height: 100vh;
  }

  /* TOP NAV */
  .navbar {
    background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .logo {
    width: 64px;
    height: 64px;
    flex-shrink: 0;
  }

  .logo svg {
    width: 100%;
    height: 100%;
  }

  .search-bar {
    flex: 1;
    max-width: 700px;
    background: #b5b5b5;
    border-radius: 50px;
    padding: 12px 22px;
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
  }

  .search-bar svg {
    color: #000000;
    flex-shrink: 0;
  }

  .search-bar input {
    border: none;
    background: transparent;
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    width: 100%;
    outline: none;
    color: #555;
  }

  .avatar {
    width: 52px;
    height: 52px;
    background: #ebebeb;
    border-radius: 50%;
    flex-shrink: 0;
  }

  /* MAIN CONTENT */
  .content {
    display: flex;
    justify-content: center;
    padding: 32px 16px 80px;
  }

  .feed {
    width: 100%;
    max-width: 560px;
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  /* CARD */
  .card {
    background: #f0f0e8;
    border-radius: 12px;
    padding: 20px;
    position: relative;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
  }

  .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
  }

  .status-dot {
    width: 38px;
    height: 38px;
    border-radius: 50%;
  }

  .dot-red    { background: #c0392b; }
  .dot-blue   { background: #3b82f6; }
  .dot-green  { background: #22c55e; }
  .dot-orange { background: #f97316; }

  .info-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: 2.5px solid #f5d832;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #f5d832;
    font-weight: 700;
    font-size: 15px;
  }

  .card h2 {
    font-size: 22px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 10px;
  }

  .card-body {
    font-size: 13px;
    color: #555;
    line-height: 1.55;
    margin-bottom: 14px;
  }

  .card-img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 6px;
    margin-bottom: 16px;
    background: #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  /* placeholder business image via CSS gradient */
  .img-placeholder {
    width: 100%;
    height: 220px;
    border-radius: 6px;
    margin-bottom: 16px;
    background: linear-gradient(160deg, #b0bec5 0%, #78909c 40%, #546e7a 100%);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: flex-end;
    justify-content: center;
  }

  .img-placeholder::before {
    content: '';
    position: absolute;
    inset: 0;
    background:
      repeating-linear-gradient(
        90deg,
        rgba(255,255,255,0.08) 0px, rgba(255,255,255,0.08) 1px,
        transparent 1px, transparent 60px
      ),
      repeating-linear-gradient(
        180deg,
        rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px,
        transparent 1px, transparent 60px
      );
  }

  /* Silhouette people */
  .silhouettes {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    padding-bottom: 20px;
    position: relative;
    z-index: 1;
  }

  .person {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
  }

  .person-head {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: rgba(0,0,0,0.5);
  }

  .person-body {
    width: 18px;
    background: rgba(0,0,0,0.5);
    border-radius: 3px 3px 0 0;
  }

  /* ACTION BUTTONS */
  .action-buttons {
    display: flex;
    justify-content: space-between;
    gap: 12px;
  }

  .btn {
    flex: 1;
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    background: #f5d832;
    color: #1a1a1a;
    font-family: 'Outfit', sans-serif;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background 0.2s, transform 0.1s;
  }

  .btn:hover { background: #e8cc1a; transform: translateY(-1px); }
  .btn:active { transform: translateY(0); }

  /* FAB */
  .fab {
    position: fixed;
    bottom: 28px;
    right: 28px;
    width: 60px;
    height: 60px;
    background: #f5d832;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    cursor: pointer;
    border: none;
    transition: transform 0.2s;
  }

  .fab:hover { transform: scale(1.08); }

  /* Partial second card (bottom peek) */
  .card-peek {
    background: #f0f0e8;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
  }

  .card-peek h2 {
    font-size: 22px;
    font-weight: 600;
    color: #1a1a1a;
    margin-top: 14px;
  }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <!-- Logo: triangle/arrow mark -->
  <div class="logo">
    <svg viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
      <rect width="80" height="80" rx="12" fill="white"/>
      <!-- Stylized triple-arrow logo -->
      <!-- <polygon points="10,65 40,15 55,40 40,40 55,65" fill="none" stroke="black" stroke-width="5" stroke-linejoin="round"/>
      <polyline points="28,65 50,28 62,48" fill="none" stroke="black" stroke-width="4" stroke-linejoin="round"/>
      <polyline points="38,65 55,38 66,55" fill="none" stroke="black" stroke-width="3" stroke-linejoin="round"/> -->
    </svg>
  </div>

  <!-- Search -->
  <div class="search-bar">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#b8a200" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
    </svg>
    <input type="text" placeholder="Buscar ofertas...">
  </div>

  <!-- Avatar -->
  <div class="avatar"></div>
</nav>

<!-- MAIN FEED -->
<div class="content">
  <div class="feed">

    <!-- CARD 1 -->
    <div class="card">
      <div class="card-header">
        <div class="status-dot dot-red"></div>
        <button class="info-btn">i</button>
      </div>

      <h2>Oferta 1 – Técnico en XYZ</h2>

      <p class="card-body">
        Textotextotextotextotextotextotextotextotextotextotextotextotextotextotextotextotexto.<br>
        -textotextotextotextotextotexto<br>
        -textotextotextotextotextotexto<br>
        textotextotextotextotextotextotextotextotextotextotextotextotextotexto.
      </p>

      <!-- Office photo placeholder -->
      <div class="img-placeholder">
        <!-- Glass building lines -->

      </div>


      <div class="action-buttons">
        <a href="detalle_o" class="btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Más información
        </a>



        <button class="btn">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
          </svg>
          Compartir
        </button>
      </div>
    </div>

    <!-- CARD 2 (peek) -->
    <div class="card-peek">
      <div class="card-header">
        <div class="status-dot dot-blue"></div>
        <button class="info-btn">i</button>
      </div>
      <h2>Oferta 2 – Ingeniero en JKL</h2>
    </div>

  </div>
</div>

<!-- FAB -->
<button class="fab">
  <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#1a1a1a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
  </svg>
</button>

</body>
</html>
