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
			$marcas = $_POST['txtMarcas'];
			$disenio = $_POST['txtDisenio'];

			$query = "INSERT INTO colaboraciones (Marcas, Disenio) VALUES ('$marcas', '$disenio')";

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

<h2>FORMULARIO COLABORACIONES</h2>

<form name="colaboraciones" id="IDColaboraciones" action="index.php?accion=formulariocolaboraciones" method="POST">
	<label>Marcas*</label> 
	<input type="text" name="txtMarcas" id="txtMarcas" required />
	</br>
	<label>Disenio*</label> 
	<input type="text" name="txtDisenio" id="txtDisenio" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
