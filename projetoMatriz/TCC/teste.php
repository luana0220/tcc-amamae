<?php

try {
    $pdo = new PDO(
        "mysql:host=localhost;port=3306;dbname=sistema_doacoes;charset=utf8",
        "root",
        ""
    );

    echo "Conectado com sucesso!";

} catch (PDOException $e) {
    echo $e->getMessage();
}