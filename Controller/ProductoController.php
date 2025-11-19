<?php
    include_once $_SERVER['DOCUMENT_ROOT'] . '/Proyecto-Ambiente-Web/Model/ProductoModel.php';

    function ConsultarProductos()
    {
        return ConsultarProductosModel();
    }

?>