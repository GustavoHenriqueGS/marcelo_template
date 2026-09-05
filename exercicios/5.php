<?php
$opcaoDigitada = 1;

$mensagemSetor = match ($opcaoDigitada) {
	1 => "Redirecionando para Suporte Técnico...",
	2 => "Redirecionando para Financeiro...",
	3 => "Redirecionando para Comercial...",
	default => "Opção inválida. Tente novamente.",
};

// Se a opção for o texto "1", o match não encontrará o case 1,
// pois compara o tipo e o valor de forma estrita, e retornará o default.
echo $mensagemSetor;
?>
