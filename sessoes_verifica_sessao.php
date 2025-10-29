<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Verificando Sessões</title>

	<?php 
		session_start();

		if ($_SESSION['nome'] != 'master') {
			session_destroy();

			header("location: sessoes_bloqueando.php")
		}
	?>
</head>
<body>
	<b>Página Autorizada</b>
</body>
</html>