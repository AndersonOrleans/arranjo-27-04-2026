<?php

$senha = "123456";
$hash = password_hash($senha, PASSWORD_DEFAULT);

echo "HASH GERADO: <br>";
echo $hash . "<br><br>";

if (password_verify($senha, $hash)) {
    echo "OK - hash gerado bate com a senha";
} else {
    echo "ERRO - hash não bate";
}