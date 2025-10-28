<?php
	session_start();

	if(isset($_SESSION['id_usuario'])){
		header('Location: ./panel.php');		
	}

	$mensaje = "";
	$email_existe = false;
	if(isset($_GET['boton'])){
		$email = $_GET['email'];
		$contrasenia = $_GET['contrasenia'];
		$re_contrasenia = $_GET['re_contrasenia'];

		$cnx = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

		$ssql = "SELECT * FROM `usuarios`";

		$res = mysqli_query($cnx, $ssql);

		if(mysqli_num_rows($res) > 0){
			while($linea = mysqli_fetch_assoc($res)){
				if($linea['email'] == $email){
					$email_existe = true;
					break;
				}
			}
		}

		if($contrasenia != $re_contrasenia){
			$mensaje = "Las contraseñas son diferentes";
		}else if($email_existe){
			$mensaje = "El email ya existe";
		}else{

			$insert = "INSERT INTO `usuarios` (email,password) VALUES ('$email','$contrasenia')";

			if(mysqli_query($cnx, $insert)){
				$mensaje = "El usuario se registró correctamente";
				header('Location: ./login.php');
			}else{
				$mensaje = "Error al registrar";
			}

		}
		
	}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>register</title>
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
	<h1>Registrarte es simple</h1>
	<form action="" method="GET">
		<label for="email">Email</label>
		<input type="email" name="email">
		<label for="contrasenia">Contraseña</label>
		<input type="password" name="contrasenia">
		<label for="re_contrasenia">Repetir contraseña</label>
		<input type="password" name="re_contrasenia">
		<?php
			echo "$mensaje";
		?>
		<a href="./login.php">Loguearse</a>
		<input type="submit" name="boton" value="Registrarse">
	</form>
</body>
</html>