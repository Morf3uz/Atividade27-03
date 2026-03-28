<?php
$lista_contatos = [];

$lista_contatos[0] = [
    'nome' => $_POST['nome1'],
    'telefone' => $_POST['telefone1'],
    'email' => $_POST['email1']
];

$lista_contatos[1] = [
    'nome' => $_POST['nome2'],
    'telefone' => $_POST['telefone2'],
    'email' => $_POST['email2']
];

echo "<h2>Lista de Contatos (Prática 2)</h2>";

// Percorrendo a lista
foreach ($lista_contatos as $indice => $contato) {
    echo "<h3>Contato " . ($indice + 1) . "</h3>";
    echo "Nome: " . $contato['nome'] . "<br>";
    echo "Telefone: " . $contato['telefone'] . "<br>";
    echo "E-mail: " . $contato['email'] . "<br>";

    echo "<br><a href='Pratica2.html'>Voltar</a>";
}
?>