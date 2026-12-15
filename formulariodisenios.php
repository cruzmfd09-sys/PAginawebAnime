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
			$textura = $_POST['txtTextura'];
			$tipoDisenio = $_POST['txtTipoDisenio'];

			$query = "INSERT INTO disenios (textura, tipo_disenio) VALUES ('$textura', '$tipoDisenio')";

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

<h2>FORMULARIO DISENIOS</h2>

<form name="disenios" id="IDDisenios" action="index.php?accion=formulariodisenios" method="POST">
	<label>Textura*</label> 
	<input type="text" name="txtTextura" id="txtTextura" required />
	</br>
	<label>Tipo disenio*</label> 
	<input type="text" name="txtTipoDisenio" id="txtTipoDisenio" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
