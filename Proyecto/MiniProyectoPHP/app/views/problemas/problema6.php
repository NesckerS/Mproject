<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$presupuesto = 0;
$areas = [];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $presupuesto = Utilidades::limpiarCadena($_POST["presupuesto"]);
    if(Utilidades::validarNumero($presupuesto)) {
        $areas = [
            'Ginecología (40%)' => $presupuesto * 0.40,
            'Traumatología (35%)' => $presupuesto * 0.35,
            'Pediatría (25%)' => $presupuesto * 0.25
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 6</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h1>Problema 6: Presupuesto Hospitalario</h1>

<form method="POST">
    <input type='number' step='any' name='presupuesto' placeholder='Presupuesto Total ($)' required min='1'>
    <br><br>
    <button type="submit">Calcular Presupuesto</button>
</form>

<?php if(!empty($areas)): ?>
    <div class='resultado'>
        <?php foreach($areas as $nombre => $monto): ?>
            <h3><?php echo $nombre . ": $" . number_format($monto, 2); ?></h3>
        <?php endforeach; ?>
        
        <div style="max-width: 400px; margin: auto;">
            <canvas id="graficaPresupuesto"></canvas>
        </div>
    </div>
    <script>
        new Chart(document.getElementById('graficaPresupuesto'), {
            type: 'pie',
            data: {
                labels: <?php echo json_encode(array_keys($areas)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($areas)); ?>,
                    backgroundColor: ['#36A2EB', '#FFCE56', '#FF6384']
                }]
            }
        });
    </script>
<?php endif; 
echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php'; 
?>

</body>
</html>