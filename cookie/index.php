<?php
setcookie("user", "chico", time() + 60);
if (isset($_COOKIE["user"])){
echo "Cookie setado com o nome: " .$_COOKIE["user"];} else {
    echo "Cookie ainda não está definido.<br>";
} // declarar user como chico e o tempo de exibição da mensagem, depois colocar a opção de cookie setado com o nome caso a pessoa tenha colocado o nome certo, se não, executar o outro
?>