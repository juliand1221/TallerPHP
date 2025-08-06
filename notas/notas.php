<?php
    $estudiante=$_POST['estudiante'];
    $parcial1 = $_POST['parcial1'];
    $parcial2 = $_POST['parcial2'];
    $parcial3 = $_POST['parcial3'];
    $examenFinal = $_POST['examenFinal'];
    $trabajoFinal = $_POST['trabajoFinal'];
    $promParciales = ($parcial1 + $parcial2 + $parcial3) / 3;
    $notaFinal = ($promParciales * 0.35) + ($examenFinal * 0.35) + ($trabajoFinal * 0.30);
    echo "Nota final: " . number_format($notaFinal, 2) . "<br>";
    if ($notaFinal >= 3) {
        echo "El estudiante ". $estudiante . " obtiene un resultado: Aprobado";
    } else {
        echo "El estudiante ". $estudiante . " obtiene un resultado: No Reprobado";
    }
?>