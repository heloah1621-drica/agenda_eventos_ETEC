<?php
header("Content-Type: application/json; charset=utf-8");

$titulo = $_POST["titulo"] ?? "Visitante";

echo json_encode([
    "título:" => " $nome"

]);

$data = $_POST["data"] ?? "Visitante";

echo json_encode([
    "data:" => " $data"

]);

$local = $_POST["local"] ?? "Visitante";

echo json_encode([
    "local:" => " $local"

]);
echo json_encode($evento);


// {
//    "status": "sucesso",
//    "metodo": "POST",
//    "tema": "Agenda de Eventos da ETEC",
//    "mensagem": "Evento cadastrado com sucesso.",
//    "evento": {
//       "id": 4,
//       "titulo": "Nome do evento recebido",
//       "data": "data recebida",
//       "local": "Local recebido"
//    }
// }
  







