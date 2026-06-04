<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$sumaPares = 0;
$sumaImpares = 0;
$i = 1;

// Uso estricto de while y operador ternario según lineamientos
while ($i <= 200) {
    ($i % 2 === 0) ? $sumaPares += $i : $sumaImpares += $i;
    $i++;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 4</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 4: Suma del 1 al 200</h1>

<div class='resultado'>
    <h3>Suma de números Pares: <?php echo $sumaPares; ?></h3>
    <h3>Suma de números Impares: <?php echo $sumaImpares; ?></h3>
</div>

<?php 
echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php'; 
?>

</body>
</html>