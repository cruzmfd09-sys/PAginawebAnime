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
			$habilidad = $_POST['txtHabilidad'];
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO poderes (Nombre, Habilidad, Anime) VALUES ('$nombre', '$habilidad', '$anime')";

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

<h2>FORMULARIO PODERES</h2>

<form name="poderes" id="IDPoderes" action="index.php?accion=formulariopoderes" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Habilidad*</label> 
	<input type="text" name="txtHabilidad" id="txtHabilidad" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
