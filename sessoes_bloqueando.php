<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Bloqueando Páginas por Sessões</title>

	<?php 
		session_start();

		$_SESSION['nome'] = $_POST['nome'];
		$_SESSION['senha'] = $_POST['senha'];
	 ?>
</head>
<body>
	<h2>Bem vindo, <?php echo $_SESSION['nome']; ?> !</h2>

	<p>Data: </p> <?php echo date("d/m/Y"); ?>
	<p>Hora: </p> <?php echo date("H:i:s"); ?>

	<a href="sessoes_verifica_sessao.php">Área do Administrador</a>

</body>
</html>