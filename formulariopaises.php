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
			$lenguajes = $_POST['txtLenguajes'];

			$query = "INSERT INTO paises (Lenguajes) VALUES ('$lenguajes')";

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

<h2>FORMULARIO PAISES</h2>

<form name="paises" id="IDPaises" action="index.php?accion=formulariopaises" method="POST">
	<label>Lenguajes*</label> 
	<input type="text" name="txtLenguajes" id="txtLenguajes" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
