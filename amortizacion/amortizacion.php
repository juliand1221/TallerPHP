<?php
// Función para calcular la cuota fija según el método francés
function calcularCuotaFija($monto, $tasa, $plazo) {
    $tasaDecimal = $tasa / 100;
    $factor = pow(1 + $tasaDecimal, $plazo);
    $cuota = $monto * ($tasaDecimal * $factor) / ($factor - 1);
    return $cuota;
}

// Función para generar la tabla de amortización
function generarTablaAmortizacion($monto, $tasa, $plazo, $cuotaFija) {
    $tasaDecimal = $tasa / 100;
    $saldo = $monto;
    $tabla = [];
    $totalIntereses = 0;
    $totalAbonoCapital = 0;

    for ($i = 1; $i <= $plazo; $i++) {
        $interes = $saldo * $tasaDecimal;
        $abonoCapital = $cuotaFija - $interes;
        $nuevoSaldo = $saldo - $abonoCapital;
        
        // Ajuste para el último pago (evitar saldo negativo por redondeo)
        if ($i == $plazo) {
            $abonoCapital = $saldo;
            $cuotaFija = $abonoCapital + $interes;
            $nuevoSaldo = 0;
        }

        $tabla[] = [
            'cuota' => $i,
            'saldo_anterior' => $saldo,
            'cuota_fija' => $cuotaFija,
            'abono_interes' => $interes,
            'abono_capital' => $abonoCapital,
            'nuevo_saldo' => $nuevoSaldo
        ];

        $totalIntereses += $interes;
        $totalAbonoCapital += $abonoCapital;
        $saldo = $nuevoSaldo;
    }

    return [
        'tabla' => $tabla,
        'total_intereses' => $totalIntereses,
        'total_pagado' => $monto + $totalIntereses
    ];
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = htmlspecialchars($_POST['cedula']);
    $nombre = htmlspecialchars($_POST['nombre']);
    $monto = floatval($_POST['monto']);
    $tasa = floatval($_POST['tasa']);
    $plazo = intval($_POST['plazo']);

    // Calcular cuota fija
    $cuotaFija = calcularCuotaFija($monto, $tasa, $plazo);

    // Generar tabla de amortización
    $resultados = generarTablaAmortizacion($monto, $tasa, $plazo, $cuotaFija);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Amortización</title>
    <link rel="stylesheet" href="estilosamortizacion.css">
</head>
<body>
    <div class="container">
        <h1>Tabla de Amortización</h1>
        
        <div class="client-info">
            <p><strong>Cédula:</strong> <?php echo $cedula; ?></p>
            <p><strong>Cliente:</strong> <?php echo $nombre; ?></p>
            <p><strong>Monto del crédito:</strong> $<?php echo number_format($monto, 2, ',', '.'); ?></p>
            <p><strong>Tasa de interés mensual:</strong> <?php echo number_format($tasa, 2, ',', '.'); ?>%</p>
            <p><strong>Plazo:</strong> <?php echo $plazo; ?> meses</p>
        </div>
        
        <div class="fixed-fee">
            <p><strong>Valor de la cuota fija:</strong> $<?php echo number_format($cuotaFija, 2, ',', '.'); ?></p>
        </div>
        
        <div class="result-container">
            <div class="table-container">
                <table class="amortization-table">
                    <thead>
                        <tr>
                            <th>No. Cuota</th>
                            <th>Saldo Anterior</th>
                            <th>Valor Cuota Fija</th>
                            <th>Abono Interés</th>
                            <th>Abono Capital</th>
                            <th>Nuevo Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados['tabla'] as $fila): ?>
                        <tr>
                            <td><?php echo $fila['cuota']; ?></td>
                            <td>$<?php echo number_format($fila['saldo_anterior'], 2, ',', '.'); ?></td>
                            <td>$<?php echo number_format($fila['cuota_fija'], 2, ',', '.'); ?></td>
                            <td>$<?php echo number_format($fila['abono_interes'], 2, ',', '.'); ?></td>
                            <td>$<?php echo number_format($fila['abono_capital'], 2, ',', '.'); ?></td>
                            <td>$<?php echo number_format($fila['nuevo_saldo'], 2, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="total-row">
                            <td colspan="2"><strong>TOTALES</strong></td>
                            <td><strong>$<?php echo number_format($resultados['total_pagado'], 2, ',', '.'); ?></strong></td>
                            <td><strong>$<?php echo number_format($resultados['total_intereses'], 2, ',', '.'); ?></strong></td>
                            <td><strong>$<?php echo number_format($monto, 2, ',', '.'); ?></strong></td>
                            <td>-</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        
        <a href="index.html" class="btn-calculate" style="margin-top: 20px; text-align: center; display: block;">
            Realizar nuevo cálculo
        </a>
    </div>
</body>
</html>