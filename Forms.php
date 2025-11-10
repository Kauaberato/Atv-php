<?php  ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário Teste</title>
</head>
<body>
    <pre>
    <div class="input-group">
    <form action="inserir.php" method="post">
    <label>Nome</label>
    <input type="text" name="nome" required>
    <label>Email</label>
    <input type="text" name="email" required>
    <label>Idade</label>
    <input type="number" name="idade" required>
    
    <input class="btn btn-sucess" type="submit" value="Cadastrar" style="background-color:rgb(22, 21, 21); color:white;">
    </form>
</body>
</html>
