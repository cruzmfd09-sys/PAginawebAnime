<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'Anime');

	if ($conexionBaseDatos->connect_error)
		{
			die("Conexión fallida T-T");
		} 
		else 
		{
			echo "Conexión exitosa :D";
		}

	if (isset($_POST['btnRegistrar']))
		{
			$nombre = $_POST['txtNombre'];
			$localizacion = $_POST['txtLocalizacion'];

			$query = "INSERT INTO estudios (nombre, localizacion) VALUES ('$nombre', '$localizacion')";

			if (!mysqli_query($conexionBaseDatos, $query))
				{
					exit(mysqli_error($conexionBaseDatos));
				}
			else
				{
					echo "<p>Registro guardado exitosamente :D</p>";
				}
		}
?>

<h2>FORMULARIO ESTUDIOS</h2>

<form name="estudios" id="IDEstudios" action="index.php?accion=formularioestudios" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Localizacion*</label> 
	<input type="text" name="txtLocalizacion" id="txtLocalizacion" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
