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
			$tipoBiomas = $_POST['txtTipoBiomas'];
			$temperatura = $_POST['txtTemperatura'];

			$query = "INSERT INTO biomas (Tipo_Biomas, Temperatura) VALUES ('$tipoBiomas', '$temperatura')";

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

<h2>FORMULARIO BIOMAS</h2>

<form name="biomas" id="IDBiomas" action="index.php?accion=formulariobiomas" method="POST">
	<label>Tipo biomas*</label> 
	<input type="text" name="txtTipoBiomas" id="txtTipoBiomas" required />
	</br>
	<label>Temperatura*</label> 
	<input type="text" name="txtTemperatura" id="txtTemperatura" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
