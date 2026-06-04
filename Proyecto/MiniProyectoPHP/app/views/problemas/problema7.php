<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$cantidad = isset($_POST['cantidad']) ? Utilidades::limpiarCadena($_POST['cantidad']) : 0;
$notas = isset($_POST['notas']) ? $_POST['notas'] : [];
$estadisticas = [];

if(!empty($notas)) {
    $sumatoria = 0;
    $notasValidas = [];
    
    // Uso obligatorio del foreach [cite: 513]
    foreach($notas as $nota) {
        $n = Utilidades::limpiarCadena($nota);
        if(Utilidades::validarNumero($n)) {
            $notasValidas[] = $n;
            $sumatoria += $n;
        }
    }
    
    $n = count($notasValidas);
    if($n > 0) {
        $promedio = $sumatoria / $n;
        
        // Cálculo de desviación estándar
        $sumaDiferencias = 0;
        foreach($notasValidas as $x) {
            $sumaDiferencias += pow($x - $promedio, 2);
        }
        $desviacion = ($n > 1) ? sqrt($sumaDiferencias / ($n - 1)) : 0;

        $estadisticas = [
            'Promedio' => round($promedio, 2),
            'Desviación Estándar' => round($desviacion, 2),
            'Mínima' => min($notasValidas),
            'Máxima' => max($notasValidas)
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 7</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 7: Estadísticas Dinámicas</h1>

<?php if($cantidad == 0): ?>
    <form method="POST">
        <label>¿Cuántas notas desea ingresar?</label>
        <input type='number' name='cantidad' required min='1'>
        <button type="submit">Siguiente</button>
    </form>
<?php elseif(empty($estadisticas)): ?>
    <form method="POST">
        <input type="hidden" name="cantidad" value="<?php echo $cantidad; ?>">
        <?php for($i = 1; $i <= $cantidad; $i++): ?>
            <input type='number' step='any' name='notas[]' placeholder='Nota <?php echo $i; ?>' required>
        <?php endfor; ?>
        <br><br>
        <button type="submit">Calcular</button>
    </form>
<?php endif; ?>

<?php if(!empty($estadisticas)): ?>
    <div class='resultado'>
        <?php foreach($estadisticas as $llave => $valor): ?>
            <h3><?php echo $llave . ": " . $valor; ?></h3>
        <?php endforeach; ?>
    </div>
<?php endif; 

echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php'; 
?>

</body>
</html>