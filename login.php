<?php
	session_start();

	if(isset($_SESSION['id_usuario'])){
		header('Location: ./panel.php');		
	}

	$mensaje = "";
	if(isset($_GET['boton'])){
		$email = $_GET['email'];
		$contrasenia = $_GET['contrasenia'];

		$cnx = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

		$ssql = "SELECT * FROM `usuarios` WHERE email = '$email' and password = '$contrasenia'";

		$res = mysqli_query($cnx, $ssql);

		if(mysqli_num_rows($res) > 0){
			$info_usuario = mysqli_fetch_assoc($res);

			session_start();
			$_SESSION['id_usuario'] = $info_usuario['id_usuario'];
			$_SESSION['email'] = $email;
			$_SESSION['contrasenia'] = $contrasenia;
			header('Location: ./panel.php');
		}else{
			$mensaje = "Los datos son invalidos";
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Webgenerator</title>
</head>
<style>
	body{
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 1em;
	}

	form{
		width: 30%;
		display: flex;
		flex-direction: column;
	}
</style>
<body>
	<h1>Webgenerator Joaquin Paez</h1>
	<form action="" method="GET">
		<label for="email">Email</label>
		<input type="email" name="email">
		<label for="contrasenia">Contraseña</label>
		<input type="password" name="contrasenia">
		<?php
			echo "$mensaje";
		?>
		<a href="./register.php">Registrarse</a>
		<input type="submit" name="boton" value="Ingresar">
	</form>
</body>
</html>