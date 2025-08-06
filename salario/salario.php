<?php
$salario_base = 737000;
$comision = $_POST['autos'] * 50000;
$porcentaje = $_POST['total_ventas'] * 0.05;
$salario_total = $salario_base + $comision + $porcentaje;
echo "Salario total: $" . number_format($salario_total, 2);
?>