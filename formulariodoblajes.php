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
			$idiomas = $_POST['txtIdiomas'];

			$query = "INSERT INTO doblajes (Idiomas) VALUES ('$idiomas')";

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

<h2>FORMULARIO DOBLAJES</h2>

<form name="doblajes" id="IDDoblajes" action="index.php?accion=formulariodoblajes" method="POST">
	<label>Idiomas*</label> 
	<input type="text" name="txtIdiomas" id="txtIdiomas" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
