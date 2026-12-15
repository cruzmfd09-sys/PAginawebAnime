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
			$genero = $_POST['txtGenero']; // <-- Recogemos el valor del género

			// Añadimos 'Genero' a la consulta SQL
			$query = "INSERT INTO animadores (Nombre, Edad, Genero) VALUES ('$nombre', '$edad', '$genero')";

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

<h2>FORMULARIO ANIMADORES</h2>

<form name="animadores" id="IDAnimadores" action="index.php?accion=formularioanimadores" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Edad*</label> 
	<input type="number" name="txtEdad" id="txtEdad" required />
	</br>
	<!-- Agregamos el campo de Género -->
	<label>Género*</label> 
	<select name="txtGenero" id="txtGenero" required>
		<option value="">Selecciona...</option>
		<option value="M">Masculino (M)</option>
		<option value="F">Femenino (F)</option>
	</select>
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>