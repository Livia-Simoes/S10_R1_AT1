<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pagina inicial</title>
</head>
<body>
    <?php
   session_start();
   $_SESSION["user"] = "chico";
   echo "cliente armazenado na sessão <br>";
   ?>
<a href="pg2.php">pagina 2</a>

</body>
</html> <!-- armazenando a informação do nome do cliente e colocando link para outra página -->