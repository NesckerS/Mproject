<?php

require_once __DIR__ . '/../../utils/Utilidades.php';

$suma = 0;

for($i = 1; $i <= 1000; $i++)
{
    $suma += $i;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Problema 2</title>

   <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 2</h1>

<div class="resultado">

    <h3>
        La suma de los números del 1 al 1000 es:
    </h3>

    <h2>
        <?php echo $suma; ?>
    </h2>

</div>

<?php

echo Utilidades::volverMenu();

require_once __DIR__ . '/../layouts/footer.php';

?>

</body>
</html>