<html>
<head>
  <title>Factura del Pedido</title>
  <link rel="stylesheet" href="fnaf3.css"> 
  <meta charset="UTF-8">
</head>

<body>

<section class="factura-wrapper">

<div class="factura-container">

<?php

// ---- PRECIOS ----
$precio_jq = 20000;
$precio_napo = 18000;
$precio_muzza = 15000;
$precio_hawaiana = 22000;

// ---- CAPTURA ----
$nombre = $_REQUEST['nombre'];
$direccion = $_REQUEST['direccion'];

$total = 0;
$factura = "";

echo '<h1 class="titulo-glitch">Factura de Pedido</h1>';

echo "<p class='dato'><strong>Cliente:</strong> $nombre</p>";
echo "<p class='dato'><strong>Dirección:</strong> $direccion</p>";

echo "<hr>";

$factura .= "Cliente: $nombre\n";
$factura .= "Dirección: $direccion\n\n";

// JAMÓN Y QUESO
if(isset($_REQUEST['jamonqueso'])){
    $cant = intval($_REQUEST['cantjamonqueso']);
    $subtotal = $cant * $precio_jq;
    $total += $subtotal;

    echo "<p class='item'>Jamón y Queso × $cant <span class='precio'>$$subtotal</span></p>";
    $factura .= "Jamón y Queso x $cant = $$subtotal\n";
}

// NAPOLITANA
if(isset($_REQUEST['napolitana'])){
    $cant = intval($_REQUEST['cantnapolitana']);
    $subtotal = $cant * $precio_napo;
    $total += $subtotal;

    echo "<p class='item'>Napolitana × $cant <span class='precio'>$$subtotal</span></p>";
    $factura .= "Napolitana x $cant = $$subtotal\n";
}

// MUZZARELLA
if(isset($_REQUEST['muzzarella'])){
    $cant = intval($_REQUEST['cantmuzzarella']);
    $subtotal = $cant * $precio_muzza;
    $total += $subtotal;

    echo "<p class='item'>Muzzarella × $cant <span class='precio'>$$subtotal</span></p>";
    $factura .= "Muzzarella x $cant = $$subtotal\n";
}

// HAWAIANA
if(isset($_REQUEST['hawaiana'])){
    $cant = intval($_REQUEST['canthawaiana']);
    $subtotal = $cant * $precio_hawaiana;
    $total += $subtotal;

    echo "<p class='item hawaiana'>Hawaiana × $cant <span class='precio'>$$subtotal</span></p>";
    $factura .= "Hawaiana x $cant = $$subtotal\n";
}

echo "<hr>";

echo "<h2 class='total-final'>Total a Pagar: $$total</h2>";

$factura .= "\n----------------------------------\n";
$factura .= "TOTAL A PAGAR: $$total\n";
$factura .= "----------------------------------\n\n";

// GUARDAR ARCHIVO
$ar = fopen("datos.txt", "a") or die("No se pudo abrir el archivo");
fputs($ar, $factura);
fclose($ar);

?>

</div>

</section>

</body>
</html>