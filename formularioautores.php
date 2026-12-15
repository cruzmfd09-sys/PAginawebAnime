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
			$genero = $_POST['txtGenero'];
			$edad = $_POST['txtEdad'];

			$query = "INSERT INTO autores (Nombre, Genero, Edad) VALUES ('$nombre', '$genero', '$edad')";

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

<h2>FORMULARIO AUTORES</h2>

<form name="autores" id="IDAutores" action="index.php?accion=formularioautores" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Genero*</label> 
	<input type="text" name="txtGenero" id="txtGenero" required />
	</br>
	<label>Edad*</label> 
	<input type="number" name="txtEdad" id="txtEdad" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
