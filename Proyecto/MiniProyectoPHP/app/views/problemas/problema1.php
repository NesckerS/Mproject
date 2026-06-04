<?php

require_once __DIR__ . '/../../utils/Utilidades.php';

$numeros = [];
$promedio = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    for($i = 1; $i <= 5; $i++)
    {
        $numero = Utilidades::limpiarCadena($_POST["numero$i"]);

        if(Utilidades::validarNumero($numero))
        {
            $numeros[] = $numero;
        }
    }

    $promedio = array_sum($numeros) / count($numeros);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Problema 1</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h1>Problema 1</h1>

<form method="POST">

<?php
for($i = 1; $i <= 5; $i++)
{
    echo "<input type='number' step='any' name='numero$i' placeholder='Número $i' required>";
}
?>

<br><br>

<button type="submit">Calcular</button>

</form>

<?php

if(!empty($numeros))
{
    echo "<div class='resultado'>";

    echo "<h3>Promedio: " . round($promedio,2) . "</h3>";
    echo "<h3>Mínimo: " . min($numeros) . "</h3>";
    echo "<h3>Máximo: " . max($numeros) . "</h3>";

    echo "</div>";
}
echo Utilidades::volverMenu();
require_once __DIR__ . '/../layouts/footer.php';

?>

</body>
</html>