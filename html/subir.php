<?php

$carpetaDestino = "../uploads/";

/* SUBIR IMAGENES */

if(isset($_FILES['imagenes'])){

    $total = count($_FILES['imagenes']['name']);

    for($i=0; $i<$total; $i++){

        $nombreArchivo = $_FILES['imagenes']['name'][$i];
        $rutaTemporal = $_FILES['imagenes']['tmp_name'][$i];

        $rutaFinal = $carpetaDestino . time() . "_" . basename($nombreArchivo);

        move_uploaded_file($rutaTemporal, $rutaFinal);

    }

}

/* SUBIR VIDEOS */

if(isset($_FILES['videos'])){

    $total = count($_FILES['videos']['name']);

    for($i=0; $i<$total; $i++){

        $nombreArchivo = $_FILES['videos']['name'][$i];
        $rutaTemporal = $_FILES['videos']['tmp_name'][$i];

        $rutaFinal = $carpetaDestino . basename($nombreArchivo);

        move_uploaded_file($rutaTemporal, $rutaFinal);

    }

}

echo "<h2>Archivos subidos correctamente</h2>";
echo "<a href='../html/galeria.html'>Volver</a>";

?>