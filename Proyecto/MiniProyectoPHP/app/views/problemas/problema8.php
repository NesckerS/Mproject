<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$estacion = "";
$fechaIngresada = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fecha = Utilidades::limpiarCadena($_POST["fecha"]);
    $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
    
    if($fechaObj) {
        $mes = (int)$fechaObj->format('m');
        $dia = (int)$fechaObj->format('d');
        $fechaIngresada = $fechaObj->format('d/m/Y');

        if (($mes == 12 && $dia >= 21) || $mes == 1 || $mes == 2 || ($mes == 3 && $dia <= 20)) {
            $estacion = "Verano";
        } elseif (($mes == 3 && $dia >= 21) || $mes == 4 || $mes == 5 || ($mes == 6 && $dia <= 21)) {
            $estacion = "Otoño";
        } elseif (($mes == 6 && $dia >= 22) || $mes == 7 || $mes == 8 || ($mes == 9 && $dia <= 22)) {
            $estacion = "Invierno";
        } elseif (($mes == 9 && $dia >= 23) || $mes == 10 || $mes == 11 || ($mes == 12 && $dia <= 20)) {
            $estacion = "Primavera";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 8</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 8: ¿Qué estación es?</h1>

<form method="POST">
    <input type='date' name='fecha' required>
    <br><br>
    <button type="submit">Mostrar</button>
</form>

<?php if($estacion != ""): ?>
    <div class='resultado'>
        <p>Fecha ingresada: <strong><?php echo $fechaIngresada; ?></strong></p>
        <h3>La estación es: <?php echo $estacion; ?></h3>
    </div>
<?php endif; 

echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php'; 
?>

</body>
</html>