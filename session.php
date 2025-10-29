<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php 
		session_start();

		$_SESSION['nome'] = 'Victor';

		//session_destroy();
	 ?>

	 <h3>Entrar</h3>

	 <form name="logar" method="post" action="sessoes_bloqueando.php">
	 	<span>Login</span>
	 	<input type="text" name="nome"><br>
	 	<br>

	 	<span>Senha</span>
	 	<input type="password" name="senha"><br>
	 	<br>

	 	<input type="submit" name="enviar" value="enviar">
	 </form>
</body>
</html>