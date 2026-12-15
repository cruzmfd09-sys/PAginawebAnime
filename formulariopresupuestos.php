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
			$cantidad = $_POST['txtCantidad'];
			$estudio = $_POST['txtEstudio'];
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO presupuestos (Cantidad, Estudio, Anime) VALUES ('$cantidad', '$estudio', '$anime')";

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

<h2>FORMULARIO PRESUPUESTOS</h2>

<form name="presupuestos" id="IDPresupuestos" action="index.php?accion=formulariopresupuestos" method="POST">
	<label>Cantidad*</label> 
	<input type="text" name="txtCantidad" id="txtCantidad" required />
	</br>
	<label>Estudio*</label> 
	<input type="text" name="txtEstudio" id="txtEstudio" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
