<?php
//Inicio la sesion 
session_start();
include ("../conexion.php");
include ("../funciones.php");

$mensaje='';

$ResP = mysqli_fetch_array(mysqli_query($conn, "SELECT p.NombreProyecto, c.Nombre AS NombreCliente, p.UbicacionMontaje, p.Montaje, p.Evento, p.Desmontaje
                                                FROM proyectos AS p 
                                                INNER JOIN clientes AS c ON p.IdCliente = c.Id
                                                WHERE p.Id='".$_POST["idproyecto"]."'"));

$cadena=$mensaje.'<div class="c100 card agc ber bff bfz">
            <h1>'.$ResP["NombreCliente"].'</h1>
            <h3><i class="fa-solid fa-diagram-project"></i> '.$ResP["NombreProyecto"].'</h3>
            <div class="c100" style="display: flex; flex-wrap: wrap; justify-content: left;">
                <div class="c10 card_2" style="padding: 0px;">
                    <h2>Sede</h2>
                    <p>'.$ResP["UbicacionMontaje"].'</p>
                </div>
                <div class="c10 card_2" style="padding: 0px;">
                    <h2>Montaje</h2>
                    <p>'.fechados(date("Y-m-d", $ResP["Montaje"])).'</p>
                </div>
                <div class="c10 card_2" style="padding: 0px;">
                    <h2>Evento</h2>
                    <p>'.fechados(date("Y-m-d", $ResP["Evento"])).'</p>
                </div>
                <div class="c10 card_2" style="padding: 0px;">
                    <h2>Desmontaje</h2>
                    <p>'.fechados(date("Y-m-d", $ResP["Desmontaje"])).'</p>
                </div>
            </div>

            <div class="c100">
                <nav class="tab-nav">
                    <div class="tab-button" data-tab="tab0"><i class="fa-solid fa-plus"></i></div>
                    <div class="tab-button active" data-tab="tab1"><i class="ri-article-fill"></i>Contentrado</div>
                    <div class="tab-button" data-tab="tab2"><i class="ri-article-fill"></i> Balance</div>
                    <div class="tab-button" data-tab="tab3"><i class="ri-article-fill"></i> Pestaña 3</div>
                </nav>

                <div class="tab-content" id="tab0">
                    <form name="faddpestaña" id="faddpestaña">
                        <div class="c60">
                            <label class="l_form">Nombre:</label>
                            <input type="text" name="nombre_modulo" id="nombre_modulo" value="">
                        </div>
                        <div class="c30">
                            <button class="boton" name="botaddmodulo" id="botaddmodulo" type="button" onclick="agregar_modulo('.$_POST["idproyecto"].')"> Agregar</button>
                        </div>
                    </form>
                </div>
                <div class="tab-content active" id="tab1">
                    Hola, este es el contenido de la Pestaña 1.
                </div>
                <div class="tab-content" id="tab2">
                    Hello, this is the content of Tab 2.
                </div>
                <div class="tab-content" id="tab3">
                    Este es el contenido de la Pestaña 3.
                </div>
            </div>
        </div>';

echo $cadena;

?>
<script>
$(document).ready( function () {
    $('.tab-button').on('click', function () {
        var tabId = $(this).data('tab');

        $('.tab-button').removeClass('active');
        $('.tab-content').removeClass('active');

        $(this).addClass('active');
        $('#' + tabId).addClass('active');

        // Forzar ajuste de columnas si la tabla está en esta pestaña
        if (tabId === 'tab2') {
            setTimeout(function () {
                table_2.columns.adjust().draw();
            }, 100);
        }
    });
});
</script>