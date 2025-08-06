<?php
// Función para calcular IMC y clasificación
function calcularIMC($peso, $estatura) {
    $imc = $peso / ($estatura * $estatura);
    
    if ($imc < 18.5) {
        $clasificacion = "Bajo peso";
        $clase_css = "bajo-peso";
    } elseif ($imc >= 18.5 && $imc < 25) {
        $clasificacion = "Peso saludable";
        $clase_css = "saludable";
    } elseif ($imc >= 25 && $imc < 30) {
        $clasificacion = "Sobrepeso";
        $clase_css = "sobrepeso";
    } elseif ($imc >= 30 && $imc < 40) {
        $clasificacion = "Obesidad";
        $clase_css = "obeso";
    } else {
        $clasificacion = "Obesidad mórbida";
        $clase_css = "obesidad-morbida";
    }
    
    return [
        'valor' => round($imc, 2),
        'clasificacion' => $clasificacion,
        'clase_css' => $clase_css
    ];
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = floatval($_POST['peso']);
    $estatura = floatval($_POST['estatura']);
    
    $resultado = calcularIMC($peso, $estatura);
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado IMC</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <form>
        <h1>Resultado de IMC</h1>
        
        <div class="resultado">
            <h2>Tu Índice de Masa Corporal es:</h2>
            <div class="imc-valor"><?php echo $resultado['valor']; ?></div>
            <div class="clasificacion <?php echo $resultado['clase_css']; ?>">
                <?php echo $resultado['clasificacion']; ?>
            </div>
        </div>
    </form>
</body>
</html>