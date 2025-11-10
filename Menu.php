<?php

?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Etec</title>
</head>
<body>
    <link rel="stylesheet" href="cssteste.css">
    <div style="teste;"> 
    <h1>Sistema de cadastro da Etec JK </h1>
    </div>
    <div style="etec;"> 
    <p>Seja bem vindo ao nosso sistema de cadastro, escolha uma das opções abaixo:</p>
    </div>
    <br>
    <form method="POST" action="Forms.php">
    <input type="submit" value="Cadastrar Alunos" 
    style="background-color:rgb(22, 21, 21) ; color:white; font-family: Arial, sans-serif;">
    </form>
    <br>
    <Form method="Post" action="Lista.php">
    <input type="submit" value="Listar Alunos"
    style="background-color: rgb(22, 21, 21); ; color:white; font-family: Arial, sans-serif;">
    </Form>  
</body>
</html>
