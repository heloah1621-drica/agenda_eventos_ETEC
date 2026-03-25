<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PW3 - Api simples com PHP</title>
</head>
<body>
    <h3>PW3 - Api simples com PHP<h3>
        <p>Acesse o link <a href="evento.php"> para ver o JSON</a></p>

    <form action="evento.php" method="post">
        <input type="text" name="titulo" placeholder="Digite o nome do evento"/>
        <input type="date" name="data" placeholder="Digite a data"/>
        <input type="text" name="local" placeholder="Digite o local do evento"/>
        <button type="submit">Salvar</button>
</body>
</html>