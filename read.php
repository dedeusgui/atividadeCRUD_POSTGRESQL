<?php

require_once "database.php";
$stmt = $pdo->prepare("SELECT * FROM pessoas;");
$stmt->execute();
$result = $stmt->fetchAll();

foreach ($result as $row) {
    echo $row['nome'] . " " . $row['email'] . " " . $row['data_cadastro'] . "<br>";
}
?>
