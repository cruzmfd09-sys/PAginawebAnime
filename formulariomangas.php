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
			$cantidad = $_POST['txtCantidad'];
			$anime = $_POST['txtAnime'];

			$query = "INSERT INTO mangas (Nombre, Cantidad, Anime) VALUES ('$nombre', '$cantidad', '$anime')";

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

<h2>FORMULARIO MANGAS</h2>

<form name="mangas" id="IDMangas" action="index.php?accion=formulariomangas" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Cantidad*</label> 
	<input type="number" name="txtCantidad" id="txtCantidad" required />
	</br>
	<label>Anime*</label> 
	<input type="text" name="txtAnime" id="txtAnime" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
