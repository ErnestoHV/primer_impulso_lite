<?php
// index.php
$ofertas = [
  [
    'id' => 1,
    'titulo' => 'Auxiliar administrativo',
    'descripcion' => 'Vacante de medio tiempo con experiencia básica en oficina.',
    'color' => 'dot-green'
  ],
  [
    'id' => 2,
    'titulo' => 'Vendedor',
    'descripcion' => 'Atención al cliente, ventas y apoyo en mostrador.',
    'color' => 'dot-blue'
  ]
];
?>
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

  .navbar {
    background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
    padding: 14px 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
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

  .search-bar input {
    border: none;
    background: transparent;
    font-family: 'Outfit', sans-serif;
    font-size: 16px;
    width: 100%;
    outline: none;
    color: #555;
  }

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

  .card {
    background: #f0f0e8;
    border-radius: 12px;
    padding: 20px;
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

  .card-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .btn {
    flex: 1;
    min-width: 110px;
    padding: 10px 16px;
    border-radius: 8px;
    border: none;
    background: #f5d832;
    color: #1a1a1a;
    text-decoration: none;
    text-align: center;
    font-size: 15px;
    font-weight: 600;
    transition: background 0.2s, transform 0.1s;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }

  .btn:hover { background: #e8cc1a; transform: translateY(-1px); }

  .btn-secondary {
    background: #d6d6d6;
  }

  .btn-danger {
    background: #ef4444;
    color: white;
  }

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
    text-decoration: none;
    font-size: 28px;
    color: #1a1a1a;
    font-weight: 700;
  }
</style>
</head>
<body>

<nav class="navbar">
  <div style="color:white;font-weight:700;font-size:20px;">Ofertas de Trabajo</div>

  <form class="search-bar" method="GET" action="index.php">
    <input type="text" name="q" placeholder="Buscar oferta...">
  </form>
</nav>

<div class="content">
  <div class="feed">

    <div style="margin-bottom:10px;">
      <a class="btn" href="crear.php">+ Nueva oferta</a>
    </div>

    <?php foreach ($ofertas as $oferta): ?>
      <div class="card">
        <div class="card-header">
          <div class="status-dot <?= $oferta['color'] ?>"></div>
        </div>

        <h2><?= htmlspecialchars($oferta['titulo']) ?></h2>
        <div class="card-body">
          <?= htmlspecialchars($oferta['descripcion']) ?>
        </div>

        <div class="card-actions">
          <a class="btn btn-secondary" href="ver.php?id=<?= $oferta['id'] ?>">Ver</a>
          <a class="btn" href="editar.php?id=<?= $oferta['id'] ?>">Editar</a>
          <a class="btn btn-danger" href="eliminar.php?id=<?= $oferta['id'] ?>">Eliminar</a>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>

<a class="fab" href="crear.php">+</a>

</body>
</html>