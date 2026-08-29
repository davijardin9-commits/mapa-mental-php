<?php

$tarefas = [
    "Estudar PHP",
    "Fazer atividade da ETEC",
    "Enviar atividade no GitHub",
    "Criar mapa mental"
];

function mostrarTarefas($tarefas)
{
    echo "<h2>Lista de Tarefas</h2>";

    foreach ($tarefas as $indice => $tarefa) {
        echo ($indice + 1) . " - " . $tarefa . "<br>";
    }
}

function contarTarefas($tarefas)
{
    $quantidade = 0;

    for ($i = 0; $i < count($tarefas); $i++) {
        $quantidade++;
    }

    return $quantidade;
}

mostrarTarefas($tarefas);

echo "<br>";
echo "Quantidade de tarefas: " . contarTarefas($tarefas);

?>