<?php
$valorCompra = 450.00;
$clientePremium = true;

if (($clientePremium && $valorCompra >= 100.00) || $valorCompra > 500.00) {
	echo "Frete Grátis Liberado";
} else {
	echo "Frete Padrão Aplicado";
}
?>
