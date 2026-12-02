
<?php
session_start();
$usuario = "admin";
$senha = "1234";

if (isset($_POST["entrar"])) {
    if ($_POST["usuario"] == $usuario && $_POST["senha"] == $senha) {
        $_SESSION["usuario"] = $usuario;
    } else {
        echo "Usuário ou senha incorretos!";
    }
}

if (isset($_POST["sair"])) {
    session_destroy();
    header("Location: 2.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<?php if (isset($_SESSION["usuario"])) { ?>
    <h1>Bem-vindo, <?php echo $_SESSION["usuario"]; ?>!</h1>
    <p>Você está logado.</p>

    <form method="POST">
        <button type="submit" name="sair">Sair</button>
    </form>

<?php } else { ?>
    <h1>Login</h1>
    <form method="POST">
        <input type="text" name="usuario" placeholder="Usuário" required><br>
        <input type="password" name="senha" placeholder="Senha" required><br>
        <button type="submit" name="entrar">Entrar</button>
    </form>
<?php } ?>

</body>
</html>
