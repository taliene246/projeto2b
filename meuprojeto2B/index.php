<form method="post">
    Nome: <input type="text" name="nome"><br><br>
    Idade: <input type="number" name="idade"><br><br>
    Cidade: <input type="text" name="cidade"><br><br>
    <input type="submit" value="Enviar">
</form>

<?php
if ($_POST) {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];
    $cidade = $_POST['cidade'];

    echo "<br>Olá, $nome! Você tem $idade anos e mora em $cidade.";
}
?>
