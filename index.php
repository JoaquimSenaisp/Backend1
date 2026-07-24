<?php
header("Content-Type: application/json;charset=utf-8");
header("Access-Control-Allow-Origin: *");

$resposta = [
    "mensagem" => "Back-end respondendo com sucesso!",
    "status" => "Pronto",
    "pais" => "Brasillllll",
    "comida" => "cigarro",
    "cor" => "black bro",
    "marca" => "asycs",
    "serie" => "prison break"
];

echo json_encode($resposta);