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
			$canEpisodios = $_POST['txtCanEpisodios'];

			$query = "INSERT INTO temporadas (Can_Episodios) VALUES ('$canEpisodios')";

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

<h2>FORMULARIO TEMPORADAS</h2>

<form name="temporadas" id="IDTemporadas" action="index.php?accion=formulariotemporadas" method="POST">
	<label>Can episodios*</label> 
	<input type="number" name="txtCanEpisodios" id="txtCanEpisodios" required />
	</br>
	<input type="submit" name="btnRegistrar" id="btnRegistrar" value="Guardar" />
</form>
