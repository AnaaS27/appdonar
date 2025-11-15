<?php
// campanas.php - listado público de campañas
require_once '../includes/conexion.php';
session_start();

// obtener campañas activas (por fecha)
$hoy = date('Y-m-d H:i:s');
$stmt = $conn->prepare("SELECT id_campana, titulo, descripcion, fecha_inicio, fecha_fin, imagen_url FROM campanas ORDER BY fecha_inicio DESC");
$stmt->execute();
$res = $stmt->get_result();
$campanas = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Campañas | DonAR+</title>
  <link rel="stylesheet" href="../css/styles.css">
  <style>
    .grid-camp { display:grid; grid-template-columns: repeat(3,1fr); gap:1rem; margin-top:1rem; }
    @media (max-width:960px){ .grid-camp{ grid-template-columns: repeat(2,1fr);} }
    @media (max-width:640px){ .grid-camp{ grid-template-columns: 1fr;} }
    .camp-card { background:#fff; border-radius:12px; box-shadow:0 6px 20px rgba(2,6,23,0.06); overflow:hidden; }
    .camp-card img{ width:100%; height:160px; object-fit:cover; }
    .camp-body{ padding:0.9rem; }
    .tag { display:inline-block; background:#E53935; color:#fff; padding:4px 8px; border-radius:999px; font-weight:700; font-size:0.85rem; }
    .small-muted{ color:#6B7280; font-size:0.9rem; }
  </style>
</head>
<body>
<?php include '../includes/header.php'; ?>

<main class="container" style="padding-top:18px;">
  <h2>Campañas solidarias</h2>
  <p class="small">Únete a las campañas de donación cercanas — filtra por vigencia o revisa los detalles.</p>

  <div style="margin-top:12px;">
    <label>Mostrar: </label>
    <select id="filtro" onchange="filtrar()">
      <option value="todas">Todas</option>
      <option value="activas">Activas</option>
      <option value="proximas">Próximas</option>
      <option value="finalizadas">Finalizadas</option>
    </select>
  </div>

  <div id="grid" class="grid-camp">
    <?php foreach($campanas as $c): 
      $inicio = $c['fecha_inicio'];
      $fin = $c['fecha_fin'];
      $estado = 'finalizada';
      if ($inicio <= $hoy && $fin >= $hoy) $estado = 'activa';
      elseif ($inicio > $hoy) $estado = 'proxima';
    ?>
      <div class="camp-card" data-estado="<?= $estado ?>">
        <?php if(!empty($c['imagen_url'])): ?>
          <img src="<?= htmlspecialchars($c['imagen_url']); ?>" alt="<?= htmlspecialchars($c['titulo']); ?>">
        <?php else: ?>
          <img src="https://via.placeholder.com/800x400?text=Campaña" alt="imagen placeholder">
        <?php endif; ?>
        <div class="camp-body">
          <div style="display:flex; justify-content:space-between; align-items:center; gap:8px;">
            <h3 style="margin:0;"><?= htmlspecialchars($c['titulo']); ?></h3>
            <span class="tag"><?= $estado === 'activa' ? 'ACTIVA' : ($estado === 'proxima' ? 'PRÓXIMA' : 'FINALIZADA') ?></span>
          </div>
          <p class="small-muted" style="margin-top:6px;">
            <?= htmlspecialchars(mb_strimwidth($c['descripcion'], 0, 150, '...')); ?>
          </p>
          <div style="margin-top:8px; display:flex; justify-content:space-between; align-items:center;">
            <small class="small-muted">Del <?= date('d/m/Y', strtotime($inicio)); ?> al <?= date('d/m/Y', strtotime($fin)); ?></small>
            <a href="campana_detalle.php?id=<?= $c['id_campana']; ?>" class="link">Ver más →</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</main>

<?php include '../includes/footer.php'; ?>

<script>
function filtrar(){
  const f = document.getElementById('filtro').value;
  document.querySelectorAll('#grid .camp-card').forEach(card=>{
    const estado = card.getAttribute('data-estado');
    if(f === 'todas') card.style.display = '';
    else if(f === 'activas') card.style.display = (estado === 'activa') ? '' : 'none';
    else if(f === 'proximas') card.style.display = (estado === 'proxima') ? '' : 'none';
    else if(f === 'finalizadas') card.style.display = (estado === 'finalizada') ? '' : 'none';
  });
}
</script>
</body>
</html>
