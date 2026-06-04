<?php

require_once __DIR__ . '/../../utils/Utilidades.php';

$resultados = [];

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $cantidad = Utilidades::limpiarCadena($_POST['cantidad']);

    if(Utilidades::validarNumero($cantidad))
    {
        for($i = 1; $i <= $cantidad; $i++)
        {
            $multiplo = 4 * $i;

            $resultados[] = "4 x $i = $multiplo";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Problema 3</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 3</h1>

<h2>Múltiplos de 4</h2>

<form method="POST">

    <label>
        Cantidad de múltiplos:
    </label>

    <input 
        type="number" 
        name="cantidad"
        min="1"
        required
    >

    <button type="submit">
        Generar
    </button>

</form>

<?php

if(!empty($resultados))
{
    echo "<div class='resultado'>";

    foreach($resultados as $dato)
    {
        echo "<h3>$dato</h3>";
    }

    echo "</div>";
}

echo Utilidades::volverMenu();

require_once __DIR__ . '/../layouts/footer.php';

?>

</body>
</html>