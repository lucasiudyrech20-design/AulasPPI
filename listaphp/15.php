
<?php
$conexao = new mysqli("localhost", "root", "", "meubanco");
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}

if (isset($_POST["enviar"])) {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $sql = "INSERT INTO usuarios (nome, email, telefone) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $telefone);

    if ($stmt->execute()) {
        echo "Dados inseridos com sucesso!";
    } else {
        echo "Erro ao inserir os dados.";
    }
    $stmt->close();
}
$conexao->close();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuários</title>
</head>
<body>
    <h1>Cadastrar Usuário</h1>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required><br>
        <input type="email" name="email" placeholder="E-mail" required><br>
        <input type="text" name="telefone" placeholder="Telefone" required><br>
        <button type="submit" name="enviar">Cadastrar</button>
    </form>

    <H1>CÓDIGO SQL</H1>
    <P>CREATE DATABASE meubanco;
        USE meubanco;

        CREATE TABLE usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nome VARCHAR(100),
            email VARCHAR(100),
            telefone VARCHAR(20)
        );
</P>

</body>
</html>


