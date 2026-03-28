<?php
session_start();

// Armazenamento em variáveis $_SESSION
$_SESSION['nome_usuario'] = $_POST['nome'];
$_SESSION['telefone_usuario'] = $_POST['telefone'];

echo "<h2>Dados Armazenados na Sessão (Prática 3)</h2>";
echo "Nome: " . $_SESSION['nome_usuario'] . "<br>";
echo "Telefone: " . $_SESSION['telefone_usuario'] . "<br>";

echo "<br><a href='Pratica3.html'>Voltar</a>";
?>