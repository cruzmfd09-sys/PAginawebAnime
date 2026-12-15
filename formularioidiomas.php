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
			$pais = $_POST['txtPais'];

			$query = "INSERT INTO idiomas (Pais) VALUES ('$pais')";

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

<h2>FORMULARIO IDIOMAS</h2>

<form name="idiomas" id="IDIdiomas" action="index.php?accion=formularioidiomas" method="POST">
	<label>Pais*</label> 
	<input type="text" name="txtPais" id="txtPais" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
