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
			$material = $_POST['txtMaterial'];
			$danio = $_POST['txtDanio'];

			$query = "INSERT INTO herramientas (Nombre, Material, Danio) VALUES ('$nombre', '$material', '$danio')";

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

<h2>FORMULARIO HERRAMIENTAS</h2>

<form name="herramientas" id="IDHerramientas" action="index.php?accion=formularioherramientas" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Material*</label> 
	<input type="text" name="txtMaterial" id="txtMaterial" required />
	</br>
	<label>Danio*</label> 
	<input type="number" name="txtDanio" id="txtDanio" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
