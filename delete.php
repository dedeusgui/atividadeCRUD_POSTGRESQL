<?php
require_once "database.php";

// Busca todos os usuários para popular o <select>
$stmt = $pdo->prepare("SELECT * FROM pessoas");
$stmt->execute();
$users = $stmt->fetchAll();

// Processa o POST (atualização no banco)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $sql  = "DELETE FROM pessoas WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':id' => $id,
    ]);

    header("Location: index.php");
    exit();
}
    
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar</title>
</head>
<body>

    <!-- Formulário 1: seleciona o usuário via GET -->
    <form action="delete.php" method="post">
        <label for="id">Selecione o usuário:</label>
        <select name="id" id="id">
            <?php foreach ($users as $user) { ?>
                <option value="<?php echo $user['id']; ?>">
                    <?php echo htmlspecialchars($user['nome']); ?> <?php echo htmlspecialchars($user['email']); ?>
                </option>
            <?php } ?>
        </select>
        <input type="submit" value="Deletar">
    </form>
    