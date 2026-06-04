<?php
require_once __DIR__ . '/../../utils/Utilidades.php';

$potencias = [];
$base = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $base = Utilidades::limpiarCadena($_POST["base"]);
    if(Utilidades::validarNumero($base) && $base >= 1 && $base <= 9) {
        for($i = 1; $i <= 15; $i++) {
            $potencias[] = pow($base, $i);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 9</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 9: 15 Primeras Potencias</h1>

<form method="POST">
    <input type='number' name='base' placeholder='Número del 1 al 9' min='1' max='9' required>
    <br><br>
    <button type="submit">Generar</button>
</form>

<?php if(!empty($potencias)): ?>
    <div class='resultado'>
        <h3>Potencias de <?php echo $base; ?>:</h3>
        <ul>
            <?php foreach($potencias as $exponente => $resultado): ?>
                <li><?php echo $base . "<sup>" . ($exponente + 1) . "</sup> = " . number_format($resultado, 0, '', ','); ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; 

echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php'; 
?>

</body>
</html>