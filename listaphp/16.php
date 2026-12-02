
<?php
$conexao = new mysqli("localhost", "root", "", "meubanco");
if ($conexao->connect_error) {
    die("Erro na conexão: " . $conexao->connect_error);
}
$sql = "SELECT * FROM usuarios";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuários</title>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    <?php if ($resultado->num_rows > 0) { ?>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>E-mail</th>
                <th>Telefone</th>
            </tr>
            <?php while ($linha = $resultado->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $linha["id"]; ?></td>
                    <td><?php echo $linha["nome"]; ?></td>
                    <td><?php echo $linha["email"]; ?></td>
                    <td><?php echo $linha["telefone"]; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p>Nenhum usuário cadastrado. A tabela está vazia.</p>
    <?php } ?>
</body>
</html>
<?php
$conexao->close();
?>
