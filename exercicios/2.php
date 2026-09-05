<?php
$peso = 70.0;
$altura = 1.75;

$imc = $peso / ($altura * $altura);

if ($imc < 18.5) {
	$diagnostico = "Abaixo do peso";
} elseif ($imc <= 24.9) {
	$diagnostico = "Peso normal";
} elseif ($imc <= 29.9) {
	$diagnostico = "Sobrepeso";
} else {
	$diagnostico = "Obesidade";
}
?>
<p>IMC: <?php echo $imc; ?></p>
<p>Diagnóstico: <?php echo $diagnostico; ?></p>
