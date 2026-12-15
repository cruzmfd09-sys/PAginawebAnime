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
			$estatura = $_POST['txtEstatura'];

			$query = "INSERT INTO personajes (Nombre, Genero, Edad, Estatura) VALUES ('$nombre', '$genero', '$edad', '$estatura')";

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

<h2>FORMULARIO PERSONAJES</h2>

<form name="personajes" id="IDPersonajes" action="index.php?accion=formulariopersonajes" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Genero*</label> 
	<input type="text" name="txtGenero" id="txtGenero" required />
	</br>
	<label>Edad*</label> 
	<input type="number" name="txtEdad" id="txtEdad" required />
	</br>
	<label>Estatura*</label> 
	<input type="number" name="txtEstatura" id="txtEstatura" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
