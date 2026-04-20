<?php
$dbhost = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "aplicativo";

$conexao = new mysqli($dbhost, $dbusername, $dbpassword, $dbname);

/*if($conexao->connect_errno)
{
    echo"erro";
}
else{
    echo"Conexão efetuada com sucesso";
}*/

?>