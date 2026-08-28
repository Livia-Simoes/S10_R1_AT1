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
    echo "agendamento feito: " . $_SESSION['user'] ;
    ?>

    <a href="index.php">Voltar</a>

</body>
</html> <!--colocando mensagem de agendamento para o cliente e colocando link para voltar a outra página-->