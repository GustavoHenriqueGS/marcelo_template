<?php
$nomeCliente = "Marcelo";
$planoBase = 150.50;
$qtdRamExtra = 4;
$valorRamExtra = 12.00;
$taxaImposto = 0.15;
$descontoFidelidade = 25.00;

$totalRamExtra = $qtdRamExtra * $valorRamExtra;
$subtotal = $planoBase + $totalRamExtra;
$valorComDesconto = $subtotal;
$valorComDesconto -= $descontoFidelidade;
$valorImposto = ($valorComDesconto ) * $taxaImposto;
$total = $valorComDesconto + $valorImposto;
$totalInteiro = (int) $total;
$pontos = (int) ($totalInteiro / 50);
$reaisRestantes = $totalInteiro % 50;
?>
<h1>CloudHost</h1>
<p>Cliente: <?php echo $nomeCliente; ?></p>
<p>Plano base: R$ <?php echo $planoBase; ?></p>
<p>RAM extra: <?php echo $qtdRamExtra; ?> GB</p>
<p>Total da RAM extra: R$ <?php echo $totalRamExtra; ?></p>
<p>Subtotal: R$ <?php echo $subtotal; ?></p>
<p>Desconto: R$ <?php echo $descontoFidelidade; ?></p>
<p>Valor com desconto: R$ <?php echo $valorComDesconto; ?></p>
<p>Imposto: R$ <?php echo $valorImposto; ?></p>
<h2>Total final: R$ <?php echo $total; ?></h2>
<p>Pontos: <?php echo $pontos; ?></p>
<p>Reais restantes: R$ <?php echo $reaisRestantes; ?></p>
