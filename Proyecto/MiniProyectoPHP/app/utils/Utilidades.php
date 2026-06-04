<?php

class Utilidades
{
    public static function limpiarCadena($dato)
    {
        return htmlspecialchars(trim($dato));
    }

    public static function validarNumero($numero)
    {
        return filter_var($numero, FILTER_VALIDATE_FLOAT);
    }

    public static function volverMenu()
    {
        return "<a class='volver' href='/Proyecto/MiniProyectoPHP/public/'>Volver al menú</a>";
    }
}

?>