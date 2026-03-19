<?php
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
  color: #000;
}

/* SIDEBAR */
.sidebar {
  position: fixed;
  left: 0;
  top: 0;
  width: 220px;
  height: 100vh;
  background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
  color: white;
  padding: 20px;
  display: flex;
  flex-direction: column;
  transition: transform 0.3s ease;
}
.sidebar h2 {
  margin-bottom: 50px;
}


.sidebar.hidden {
  transform: translateX(-100%);
}

.sidebar a {
  color: white;
  text-decoration: none;
  padding: 10px;
  border-radius: 6px;
  margin-bottom: 8px;
}

.sidebar a:hover {
  background: rgba(255,255,255,0.2);
}

/* NAVBAR */
.navbar {
  margin-left: 220px;
  background: linear-gradient(135deg, #13BD92 0%, #2a5bd4 60%, #361e85 100%);
  padding: 14px 24px;
  display: flex;
  align-items: center;
  gap: 16px;
  transition: 0.3s;
}

.navbar.full { margin-left: 0; }

/* BOTÓN MENU */
.menu-btn {
  font-size: 24px;
  cursor: pointer;
  color: white;
}

/* SEARCH */
.search-bar {
  flex: 1;
  max-width: 700px;
  background: #b5b5b5;
  border-radius: 50px;
  padding: 12px 22px;
}

.search-bar input {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  color: #000;
}

/* CONTENIDO */
.content {
  margin-left: 220px;
  display: flex;
  justify-content: center;
  padding: 32px 16px 80px;
  transition: 0.3s;
}

.content.full { margin-left: 0; }

/* CARDS */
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
}

.status-dot {
  width: 38px;
  height: 38px;
  border-radius: 50%;
}

.dot-blue { background: #3b82f6; }
.dot-green { background: #22c55e; }

.card h2 { color: #000; }

.card-body { color: #000; }

.card-actions {
  display: flex;
  gap: 12px;
}

/* BOTONES */
.btn {
  flex: 1;
  padding: 10px;
  border-radius: 8px;
  background: #f5d832;
  text-align: center;
  text-decoration: none;
  color: #000;
  font-weight: 600;
}

.btn-secondary { background: #d6d6d6; }

.btn-danger {
  background: #ef4444;
  color: #fff;
}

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
  font-size: 28px;
  text-decoration: none;
  color: black;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
  <h2>Menú</h2>

  <a href="index.php">Inicio</a>
  <a href="crear.php">Crear oferta</a>
  <a href="#">Mis ofertas</a>
</div>

<!-- NAVBAR -->
<nav id="navbar" class="navbar">
  <span class="menu-btn" onclick="toggleSidebar()">☰</span>
  <div style="color:white;font-weight:700;font-size:20px;">Ofertas de Trabajo</div>

  <form class="search-bar">
    <input type="text" placeholder="Buscar oferta...">
  </form>
</nav>

<!-- CONTENIDO -->
<div id="content" class="content">
  <div class="feed">

    <?php foreach ($ofertas as $oferta): ?>
      <div class="card">
        <div class="status-dot <?= $oferta['color'] ?>"></div>

        <h2><?= $oferta['titulo'] ?></h2>
        <div class="card-body"><?= $oferta['descripcion'] ?></div>

        <div class="card-actions">
          <a class="btn btn-secondary">Ver</a>
          <a class="btn">Editar</a>
          <a class="btn btn-danger">Eliminar</a>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
</div>

<a class="fab" href="crear.php">+</a>

<script>
function toggleSidebar() {
  document.getElementById("sidebar").classList.toggle("hidden");
  document.getElementById("navbar").classList.toggle("full");
  document.getElementById("content").classList.toggle("full");
}
</script>

</body>
</html>