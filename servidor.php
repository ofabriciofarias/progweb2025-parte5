<?php
// O Servidor atua de forma passiva, apenas respondendo a requisições

// Define que a resposta será no formato JSON
header('Content-Type: application/json');

// Simula um pequeno tempo de processamento no backend
sleep(1); 

// Regra de negócio: Monta os dados
$resposta = [
    "status" => "Operacional",
    "hora" => date("H:i:s"),
    "mensagem" => "Servidor rodando com sucesso."
];

// Devolve os dados para o Cliente que solicitou
echo json_encode($resposta);
?>