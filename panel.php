<?php
	session_start();

	if(!isset($_SESSION['id_usuario'])){
		header('Location: ./login.php');		
	}

	$dominio_existe = false;
	$id_usuario = $_SESSION['id_usuario'];
	$mensaje = "";

	$cnx = mysqli_connect("localhost", "adm_webgenerator", "webgenerator2024", "webgenerator");

	if (isset($_GET['boton'])) {
		$dominio = $id_usuario.$_GET['nombre'];

		$ssql = "SELECT * FROM `webs`";

		$res = mysqli_query($cnx, $ssql);

		if(mysqli_num_rows($res) > 0){
			while($linea = mysqli_fetch_assoc($res)){
				if($linea['dominio'] == $dominio){
					$dominio_existe = true;
					break;
				}
			}
		}

		if($dominio_existe){
			$mensaje = "El dominio ya existe";
		}else{
			$insert = "INSERT INTO `webs` (id_usuario,dominio) VALUES ('$id_usuario','$dominio')";

			if(mysqli_query($cnx, $insert)){
				shell_exec("../wix.sh $dominio");
			}else{
				$mensaje = "Error al crear web";
			}

		}
	}
?>

<?php

	if (isset($_GET['descargar'])) {
		$descargar = $_GET['descargar'];
		$ruta_zip = "$descargar.zip";
		$zip = shell_exec("zip -r $descargar.zip ./$descargar");
		shell_exec("chmod 757 $descargar.zip");

		if (file_exists($ruta_zip)) {

		    header('Content-Type: application/zip');
		    header('Content-Disposition: attachment; filename="' . basename($ruta_zip) . '"');
		    header('Content-Length: ' . filesize($ruta_zip));
		    header('Pragma: public');
		    header('Expires: 0');
		    header('Cache-Control: must-revalidate');
		    header('Content-Transfer-Encoding: binary');

		    readfile($ruta_zip);

		    unlink($ruta_zip);

		    exit;
		} else {
		    echo "Error: No se pudo crear el archivo ZIP.";
		}
	}

?>

<?php

	if (isset($_GET['eliminar'])) {
		$eliminar = $_GET['eliminar'];
		$delete = "DELETE FROM `webs` WHERE dominio = '$eliminar'";

		if(mysqli_query($cnx, $delete)){
			shell_exec("rm -r ./$eliminar");
		}else{
			$mensaje = "Error al eliminar web";
		}

	}

?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Panel</title>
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
		gap: 5px;
		input{
			padding: 0.5em;
		}
	}

	table{
		width: fit-content;
		text-align: center;
		td{
			padding: .5em;
		}
	}
</style>
<body>
	<h1>Bienvenido a tu panel</h1>
	<a href="./logout.php">Cerrar sesion de <?=$_SESSION['id_usuario']?> </a>

	<form action="" method="GET">
		<label for="nombre">Generar Web de:</label>
		<input type="text" name="nombre">
		<input type="submit" name="boton" value="Crear web">
		<?php echo $mensaje; ?>
	</form>

	<table border="1">	
	<?php

		if($_SESSION['email'] == "admin@server.com" && $_SESSION['contrasenia'] == "serveradmin"){
			$res = mysqli_query($cnx, "SELECT * FROM `webs`");
		}else{
			$res = mysqli_query($cnx, "SELECT * FROM `webs` WHERE id_usuario = '$id_usuario'");
		}

		if(mysqli_num_rows($res) > 0){
			while($linea = mysqli_fetch_assoc($res)){
				echo "<tr>";
				echo "<td><a href='./".$linea['dominio']."/index.php'>". $linea['dominio'] . "</a></td>";
				echo "<td><a href='./panel.php?descargar=". $linea['dominio'] . "'>Descargar web</a></td>";
				echo "<td><a href='./panel.php?eliminar=". $linea['dominio'] . "'>Eliminar</a></td>";
				echo "</tr>";
			}
		}

	?>
	</table>

</body>
</html>