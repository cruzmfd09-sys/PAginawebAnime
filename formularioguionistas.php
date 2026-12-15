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
			$edad = $_POST['txtEdad'];
			$genero = $_POST['txtGenero'];

			$query = "INSERT INTO guionistas (Nombre, Edad, Genero) VALUES ('$nombre', '$edad', '$genero')";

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

<h2>FORMULARIO GUIONISTAS</h2>

<form name="guionistas" id="IDGuionistas" action="index.php?accion=formularioguionistas" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Edad*</label> 
	<input type="number" name="txtEdad" id="txtEdad" required />
	</br>
	<label>Genero*</label> 
	<input type="text" name="txtGenero" id="txtGenero" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
