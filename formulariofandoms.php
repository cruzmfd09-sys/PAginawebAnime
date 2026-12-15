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
			$integrantes = $_POST['txtIntegrantes'];

			$query = "INSERT INTO fandoms (Nombre, Integrantes) VALUES ('$nombre', '$integrantes')";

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

<h2>FORMULARIO FANDOMS</h2>

<form name="fandoms" id="IDFandoms" action="index.php?accion=formulariofandoms" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Integrantes*</label> 
	<input type="number" name="txtIntegrantes" id="txtIntegrantes" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
