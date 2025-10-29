<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<?php 
	if ($_POST) {
		session_start();

		$_SESSION['nome'] = $_POST['nome'];
		$_SESSION['senha'] = $_POST['senha'];
	}

	?>
	<title>Sessão - Implementando Formulário</title>

</head>
<body>
	<h3>Entrar</h3>

	<form name="logar" method="post" action="sessao_implementando_form.php">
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