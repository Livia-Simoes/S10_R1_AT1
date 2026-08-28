<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Happy Pets!</title>
</head>
<body>
    <?php 
    session_start();
    echo "seja bem vindo:" . $_SESSION["user" ]."<br>";
    ?>

 <a href="index.php">Voltar</a>

</body>
</html> <!--página 2 com o texto de seja bem vindo e o link de volta par a outra página. -->