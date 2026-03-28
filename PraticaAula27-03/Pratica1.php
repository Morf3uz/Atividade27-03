<?php
// Recebendo os dados do formulário
$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];

$contato = [
    'nome' => $nome,
    'telefone' => $telefone,
    'email' => $email
];

echo "<h2>Dados do Contato (Prática 1)</h2>";

echo "Nome: " . $contato['nome'] . "<br>";
echo "Telefone: " . $contato['telefone'] . "<br>";
echo "E-mail: " . $contato['email'] . "<br>";

echo "<hr>";
echo "<strong>Estrutura do Array (print_r):</strong><br>";
echo "<br><a href='Pratica1.html'>Voltar</a><br>";
print_r($contato);
?>