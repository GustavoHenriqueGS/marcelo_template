

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Formulário PHP no mesmo arquivo</title>
</head>
<body>
    <form method="post" action="">
        <label for="nome">Digite seu nome:</label>
        <input type="text" id="nome" name="nome" required>
        <br><br>
        <label for="idade">Digite sua idade:</label>
        <input type="number" id="idade" name="idade" min="0" required>
        <br><br>
        <label for="Email">Digite seu email:</label>
        <input type="text" id="Email" name="Email" required>
        <br><br>
        <button type="submit">Enviar</button>
    </form>

</body>
</html
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = ($_POST['nome'] ?? '');
    $Email = ($_POST['Email'] ?? '');
    $idade = ($_POST['idade'] ?? 0);

    if ($nome && $idade > 0) {
        echo "Olá, $nome! Você tem $idade anos e seu email é: $Email.";
    } else {
        echo "Por favor, preencha todos os campos corretamente.";
    }
}
?>

