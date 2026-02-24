<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
    
<form action="create.php" method="post">
    <label for="nome">Nome:</label>
    <input type="text" id="nome" name="nome">
    <br>
    <label for="email">Email:</label>
    <input type="email" id="email" name="email">
    <br>
   
    <input type="submit" value="Salvar">
</form>
</body>
</html>

<?php
if($_SERVER['REQUEST_METHOD'] == 'POST') {
require_once "database.php";

$nome = $_POST['nome'];
$email = $_POST['email'];

$sql = "INSERT INTO pessoas (nome, email) VALUES (:nome, :email)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':nome' => $nome,
    ':email' => $email,
]);


header("Location: index.php");
exit();

}
?>
