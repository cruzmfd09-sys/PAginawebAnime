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
			$edad = $_POST['txtEdad'];
			$genero = $_POST['txtGenero'];

			$query = "INSERT INTO demografias (Edad, Genero) VALUES ('$edad', '$genero')";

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

<h2>FORMULARIO DEMOGRAFIAS</h2>

<form name="demografias" id="IDDemografias" action="index.php?accion=formulariodemografias" method="POST">
	<label>Edad*</label> 
	<input type="text" name="txtEdad" id="txtEdad" required />
	</br>
	<label>Genero*</label> 
	<input type="text" name="txtGenero" id="txtGenero" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
