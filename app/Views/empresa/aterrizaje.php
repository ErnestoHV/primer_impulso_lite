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
  .card-actions {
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





</nav>

<!-- MAIN FEED -->
<div class="content">
  <div class="feed">



  </div>
</div>


</body>
</html>
