<?php
$user = $_POST['user'] ?? "";
$pass = $_POST['pass'] ?? "";
$role = $_POST['role'] ?? "guest";

if ($user === "admin" && $pass === "1234") {
	$mensagem = match ($role) {
		"manager" => "Bem-vindo ao painel gerencial.",
		"guest" => "Bem-vindo ao portal público.",
		default => "Bem-vindo ao sistema.",
	};

	echo $mensagem;
} else {
	$tentativaRegistrada = true;
	$statusRegistro = $tentativaRegistrada
		? "Tentativa registrada."
		: "Tentativa não registrada.";

	echo "Alerta de segurança: credenciais inválidas. $statusRegistro";
}
?>
