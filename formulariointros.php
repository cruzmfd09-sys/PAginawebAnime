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
			$duracion = $_POST['txtDuracion'];
			$ending = $_POST['txtEnding'];
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO intros (Duracion, Ending, Anime) VALUES ('$duracion', '$ending', '$anime')";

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

<h2>FORMULARIO INTROS</h2>

<form name="intros" id="IDIntros" action="index.php?accion=formulariointros" method="POST">
	<label>Duracion*</label> 
	<input type="text" name="txtDuracion" id="txtDuracion" required />
	</br>
	<label>Ending*</label> 
	<input type="text" name="txtEnding" id="txtEnding" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
