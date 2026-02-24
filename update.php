<?php
require_once "database.php";

// Busca todos os usuários para popular o <select>
$stmt = $pdo->prepare("SELECT * FROM pessoas");
$stmt->execute();
$users = $stmt->fetchAll();


// Processa o POST (atualização no banco)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id    = $_POST['id'];
    $nome  = $_POST['nome'];
    $email = $_POST['email'];

    $sql  = "UPDATE pessoas SET nome = :nome, email = :email WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'  => $nome,
        ':email' => $email,
        ':id'    => $id,
    ]);

    header("Location: index.php");
    exit();
}

// Verifica se um usuário foi selecionado via GET
$selectedUser = null;
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])) {
    $id = $_GET['id'];
    foreach ($users as $user) {
        if ($user['id'] == $id) {
            $selectedUser = $user;
            break;
        }
    }
}
?>

<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update</title>
</head>
<body>

    <!-- Formulário 1: seleciona o usuário via GET -->
    <form action="update.php" method="get">
        <label for="id">Selecione o usuário:</label>
        <select name="id" id="id">
            <?php foreach ($users as $user) { ?>
                <option value="<?php echo $user['id']; ?>"
                    <?php if ($selectedUser && $selectedUser['id'] == $user['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($user['nome']); ?>
                </option>
            <?php } ?>
        </select>
        <input type="submit" value="Selecionar">
    </form>

    <!-- Formulário 2: exibe os dados e envia atualização via POST -->
    <?php if ($selectedUser): ?>
    <form action="update.php" method="post">
        <!-- Campo oculto com o id do usuário -->
        <input type="hidden" name="id" value="<?php echo $selectedUser['id']; ?>">

        <br>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($selectedUser['nome']); ?>">

        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($selectedUser['email']); ?>">

        <br><br>
        <input type="submit" value="Atualizar">
    </form>
    <?php endif; ?>

</body>
</html>