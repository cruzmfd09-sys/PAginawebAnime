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
			$localizacion = $_POST['txtLocalizacion'];

			$query = "INSERT INTO empresas_de_licenciamientos (Nombre, Localizacion) VALUES ('$nombre', '$localizacion')";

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

<h2>FORMULARIO EMPRESAS_DE_LICENCIAMIENTOS</h2>

<form name="empresas_de_licenciamientos" id="IDEmpresas_de_licenciamientos" action="index.php?accion=formularioempresas_de_licenciamientos" method="POST">
	<label>Nombre*</label> 
	<input type="text" name="txtNombre" id="txtNombre" required />
	</br>
	<label>Localizacion*</label> 
	<input type="text" name="txtLocalizacion" id="txtLocalizacion" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
