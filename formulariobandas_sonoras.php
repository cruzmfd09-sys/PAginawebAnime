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
			$instrumentos = $_POST['txtInstrumentos'];
			$cancion = $_POST['txtCancion'];
			$premios = $_POST['txtPremios'];

			$query = "INSERT INTO bandas_sonoras (Instrumentos, Cancion, Premios) VALUES ('$instrumentos', '$cancion', '$premios')";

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

<h2>FORMULARIO BANDAS_SONORAS</h2>

<form name="bandas_sonoras" id="IDBandas_sonoras" action="index.php?accion=formulariobandas_sonoras" method="POST">
	<label>Instrumentos*</label> 
	<input type="text" name="txtInstrumentos" id="txtInstrumentos" required />
	</br>
	<label>Cancion*</label> 
	<input type="text" name="txtCancion" id="txtCancion" required />
	</br>
	<label>Premios*</label> 
	<input type="text" name="txtPremios" id="txtPremios" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
