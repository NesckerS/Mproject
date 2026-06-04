<?php

require_once '../app/controllers/MenuController.php';

$controller = new MenuController();

if(isset($_GET['problema']))
{
    switch($_GET['problema'])
    {
        case 1:
            require_once '../app/views/problemas/problema1.php';
            break;

        case 2:
            require_once '../app/views/problemas/problema2.php';
            break;
        case 3:
            require_once '../app/views/problemas/problema3.php';
            break;    
        case 4:
            require_once '../app/views/problemas/problema4.php';
            break;
        case 5:
            require_once '../app/views/problemas/problema5.php';
            break;
        case 6:
            require_once '../app/views/problemas/problema6.php';
            break;
        case 7:
            require_once '../app/views/problemas/problema7.php';
            break;
        case 8:
            require_once '../app/views/problemas/problema8.php';
            break;
        case 9:
            require_once '../app/views/problemas/problema9.php';
            break;

        default:
            echo "Problema no válido";
    }
}
else
{
    $controller->mostrarMenu();
}

?>