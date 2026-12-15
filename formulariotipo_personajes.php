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
			$vestimenta = $_POST['txtVestimenta'];

			$query = "INSERT INTO tipo_personajes (Nombre, Vestimenta) VALUES ('$nombre', '$vestimenta')";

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

<h2>FORMULARIO TIPO_PERSONAJES</h2>

<form name="tipo_personajes" id="IDTipo_personajes" action="index.php?accion=formulariotipo_personajes" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Vestimenta*</label> 
	<input type="text" name="txtVestimenta" id="txtVestimenta" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
