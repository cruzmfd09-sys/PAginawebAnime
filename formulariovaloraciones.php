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
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO valoraciones (Cantidad, Anime) VALUES ('$cantidad', '$anime')";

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

<h2>FORMULARIO VALORACIONES</h2>

<form name="valoraciones" id="IDValoraciones" action="index.php?accion=formulariovaloraciones" method="POST">
	<label>Cantidad*</label> 
	<input type="text" name="txtCantidad" id="txtCantidad" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
