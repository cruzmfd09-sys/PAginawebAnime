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
			$color = $_POST['txtColor'];
			$disenio = $_POST['txtDisenio'];
			$precio = $_POST['txtPrecio'];

			$query = "INSERT INTO mercancias (Nombre, Color, Disenio, Precio) VALUES ('$nombre', '$color', '$disenio', '$precio')";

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

<h2>FORMULARIO MERCANCIAS</h2>

<form name="mercancias" id="IDMercancias" action="index.php?accion=formulariomercancias" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Color*</label> 
	<input type="text" name="txtColor" id="txtColor" required />
	</br>
	<label>Disenio*</label> 
	<input type="text" name="txtDisenio" id="txtDisenio" required />
	</br>
	<label>Precio*</label> 
	<input type="number" name="txtPrecio" id="txtPrecio" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
