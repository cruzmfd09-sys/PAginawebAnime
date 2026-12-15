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
			$fechaLanzamiento = $_POST['txtFechaLanzamiento'];

			$query = "INSERT INTO titulos (nombre, fecha_de_lanzamiento) VALUES ('$nombre', '$fechaLanzamiento')";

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

<h2>FORMULARIO TITULOS</h2>

<form name="titulos" id="IDTitulos" action="index.php?accion=formulariotitulos" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Fecha de lanzamiento*</label> 
	<input type="date" name="txtFechaLanzamiento" id="txtFechaLanzamiento" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
