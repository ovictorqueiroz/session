<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php 
		session_start();
	 ?>
	<title>Sessão | Formulario</title>
</head>
<body>
	
	<h2>Bem vindo, <?php echo $_SESSION['nome']; ?> !</h2>

	<p>Data: </p> <?php echo date("d/m/Y"); ?>
	<p>Hora: </p> <?php echo date("H:i:s"); ?>

</body>
</html>