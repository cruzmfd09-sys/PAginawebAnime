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
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO peliculas (Nombre, Anime) VALUES ('$nombre', '$anime')";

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

<h2>FORMULARIO PELICULAS</h2>

<form name="peliculas" id="IDPeliculas" action="index.php?accion=formulariopeliculas" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
