<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PW3 - Api simples com PHP</title>
</head>
<body>
    <h3> Agenda de Eventos da ETEC<h3>
        <p>Acesse o link <a href="evento_get.php"> para ver o JSON</a></p>

    <form action="post_evento.php" method="post">
        <input type="text" name="titulo" placeholder="Digite o nome do evento"/><br>

        <input type="date" name="data" placeholder="Digite a data"/><br>

        <input type="text" name="local" placeholder="Digite o local do evento"/><br>

        <button type="submit">Salvar</button>
</body>
</html>