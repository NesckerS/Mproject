<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$categorias = ['Niño' => 0, 'Adolescente' => 0, 'Adulto' => 0, 'Adulto Mayor' => 0];
$procesado = false;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    for($i = 1; $i <= 5; $i++) {
        $edad = Utilidades::limpiarCadena($_POST["edad$i"]);
        if(Utilidades::validarNumero($edad)) {
            if ($edad >= 0 && $edad <= 12) $categorias['Niño']++;
            elseif ($edad >= 13 && $edad <= 17) $categorias['Adolescente']++;
            elseif ($edad >= 18 && $edad <= 64) $categorias['Adulto']++;
            elseif ($edad >= 65) $categorias['Adulto Mayor']++;
        }
    }
    $procesado = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 5</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<h1>Problema 5: Edades</h1>

<form method="POST">
<?php
for($i = 1; $i <= 5; $i++) {
    echo "<input type='number' name='edad$i' placeholder='Edad de persona $i' required min='0'>";
}
?>
<br><br>
<button type="submit">Clasificar y Graficar</button>
</form>

<?php if($procesado): ?>
    <div class='resultado'>
        <canvas id="graficaEdades"></canvas>
    </div>
    <script>
        const ctx = document.getElementById('graficaEdades').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($categorias)); ?>,
                datasets: [{
                    label: 'Cantidad de Personas',
                    data: <?php echo json_encode(array_values($categorias)); ?>,
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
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