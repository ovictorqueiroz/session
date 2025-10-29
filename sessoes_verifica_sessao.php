<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Verificando Sessões</title>

	<?php 
		session_start();

		if ($_SESSION['nome'] != 'adminGeral') {
			session_destroy();

			header("location: session.php");
		}
	?>
</head>
<body>
	<h1>CONTROLE GERAL</h1>
	<h3>Bem vindo, <?php echo $_SESSION['nome'] ?></h3>
</body>
</html>