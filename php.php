<?php
$nome = $_POST["nome"];
$idade = $_POST["idade"];
$profissao = $_POST["profissao"];
$salario = $_POST["salario"];
$experiencia = $_POST["experiencia"];

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário</title>
    <link rel="stylesheet" href="w3.css">
</head>
<body class="w3-purple">
    <h1 style="font-family: Verdana, Geneva, Tahoma, sans-serif;" class="w3-text-yellow">Currículo</h1>
    <p style="font-family: Verdana, Geneva, Tahoma, sans-serif;" class="w3-text-white">
    <br>Nome: <?=$nome?>
    <br>Idade: <?=$idade?>
    <br>Profissão: <?=$profissao?>
    <br>Salário: R$<?=$salario?>
    <br>Experiência: <?=$experiencia?>
    <br>



</p>
<h2>Parabéns pela aplicação <?= $nome ?>! vimos que você é <?= $profissao ?> e deseja um salário de R$<?= $salario ?>. <br>Aguarde a entrevista!</h2>
<a href="index.html" class="w3-button w3-yellow">Voltar para o formulário</a>
    
</body>
</html>