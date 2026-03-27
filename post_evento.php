<?php
header("Content-Type: application/json; charset=utf-8");

$titulo = $_POST["titulo"] ?? "Sem título";
$data = $_POST["data"] ?? "Sem data";
$local = $_POST["local"] ?? "Sem local";
$id = $_POST["id"] ?? "Sem id";

$dados_exibidos = [
   "status"=> "sucesso",
   "metodo"=> "POST",
   "tema"=> "Agenda de Eventos da ETEC",
   "mensagem"=> "Evento cadastrado com sucesso.",
   "evento"=> [
      "id"=> 4,
      "titulo"=> $titulo,
      "data"=> $data,
      "local"=> $local
   ]
];

echo json_encode($dados_exibidos, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

  







