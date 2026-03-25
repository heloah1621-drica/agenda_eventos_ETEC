<?php
header('Content-Type: application/json');

$evento = [
    "titulo" => "DEsenvolvimento de Sistemas",
    "data" => "02-08-2026",
    "local" => "Auditório da Fatec"
];

echo json_encode($evento);