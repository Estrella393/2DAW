<?php 

require "FuncionesGenerales/funciones.php";




if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$nombre = limpiar($_POST["nombre"]);
	$cod = limpiar($_POST["cod"]);
	


    
}